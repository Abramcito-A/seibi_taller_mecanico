#!/usr/bin/env bash
#
# Aprovisionamiento inicial de SEIBI en un VPS Ubuntu 24.04 o 26.04 (Hetzner Cloud). Se ejecuta UNA vez, como root:
#
#   DOMAIN=seibi.sbs CERTBOT_EMAIL=admin@ejemplo.com DEPLOY_PUBLIC_KEY="ssh-ed25519 AAAA... github-actions" \
#     bash provision.sh
#
# Deja instalado y configurado: Nginx, PHP-FPM (8.5 en Ubuntu 26.04; 8.4 desde la PPA de Ondřej en 24.04), MySQL 8, HTTPS con Let's Encrypt, firewall, fail2ban, swap,
# actualizaciones de seguridad automáticas, el usuario «deploy» que recibe los despliegues y el cron del programador.
# El .env de producción se genera en /var/www/seibi/shared/.env con APP_KEY y contraseña de base de datos aleatorias;
# ningún secreto se imprime en pantalla.
set -euo pipefail

: "${DOMAIN:?Define DOMAIN (por ejemplo seibi.sbs); sus registros A de DOMAIN y www.DOMAIN deben apuntar a este servidor}"
: "${CERTBOT_EMAIL:?Define CERTBOT_EMAIL para los avisos de vencimiento del certificado}"
DEPLOY_PUBLIC_KEY="${DEPLOY_PUBLIC_KEY:-}"

APP_DIR=/var/www/seibi
APP_USER=deploy
# Ubuntu 26.04 trae PHP 8.5 en sus repositorios; en versiones anteriores se usa la PPA de Ondřej con PHP_VERSION=8.4.
PHP_VERSION="${PHP_VERSION:-8.5}"
SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
export DEBIAN_FRONTEND=noninteractive

log() { printf '\n\033[1;34m==> %s\033[0m\n' "$*"; }

[[ $EUID -eq 0 ]] || { echo "Ejecuta este script como root." >&2; exit 1; }

log "Paquetes del sistema y actualizaciones de seguridad"
apt-get update -q
apt-get upgrade -yq
apt-get install -yq software-properties-common curl unzip ufw fail2ban unattended-upgrades acl
dpkg-reconfigure -f noninteractive unattended-upgrades
timedatectl set-timezone UTC

log "Swap de 2 GB (evita quedarse sin memoria en planes pequeños)"
if ! swapon --show | grep -q '/swapfile'; then
    fallocate -l 2G /swapfile
    chmod 600 /swapfile
    mkswap /swapfile >/dev/null
    swapon /swapfile
    echo '/swapfile none swap sw 0 0' >> /etc/fstab
fi

log "PHP ${PHP_VERSION}, Nginx, MySQL y Certbot"
if ! apt-cache show "php${PHP_VERSION}-fpm" >/dev/null 2>&1; then
    add-apt-repository -y ppa:ondrej/php
    apt-get update -q
fi
PHP_PACKAGES=()
for extension in fpm cli mysql mbstring xml curl zip gd intl bcmath opcache; do
    # Desde PHP 8.5 OPcache viene integrado y ya no existe como paquete aparte.
    if apt-cache show "php${PHP_VERSION}-${extension}" >/dev/null 2>&1; then
        PHP_PACKAGES+=("php${PHP_VERSION}-${extension}")
    elif [[ "$extension" != opcache ]]; then
        echo "No existe el paquete php${PHP_VERSION}-${extension}." >&2
        exit 1
    fi
done
apt-get install -yq nginx mysql-server certbot python3-certbot-nginx "${PHP_PACKAGES[@]}"

log "Usuario «${APP_USER}» para los despliegues"
if ! id "$APP_USER" &>/dev/null; then
    adduser --disabled-password --gecos '' "$APP_USER"
fi
usermod -aG www-data "$APP_USER"
install -d -m 700 -o "$APP_USER" -g "$APP_USER" "/home/${APP_USER}/.ssh"
touch "/home/${APP_USER}/.ssh/authorized_keys"
if [[ -n "$DEPLOY_PUBLIC_KEY" ]] && ! grep -qF "$DEPLOY_PUBLIC_KEY" "/home/${APP_USER}/.ssh/authorized_keys"; then
    echo "$DEPLOY_PUBLIC_KEY" >> "/home/${APP_USER}/.ssh/authorized_keys"
fi
chown "$APP_USER:$APP_USER" "/home/${APP_USER}/.ssh/authorized_keys"
chmod 600 "/home/${APP_USER}/.ssh/authorized_keys"
# El despliegue solo puede recargar PHP-FPM (necesario para limpiar OPcache al cambiar de versión).
echo "${APP_USER} ALL=(root) NOPASSWD: /usr/bin/systemctl reload php${PHP_VERSION}-fpm" > /etc/sudoers.d/seibi-deploy
chmod 440 /etc/sudoers.d/seibi-deploy

log "Estructura de versiones en ${APP_DIR}"
install -d -o "$APP_USER" -g www-data -m 755 "$APP_DIR" "$APP_DIR/releases" "$APP_DIR/shared"
for dir in storage/app/private storage/app/public storage/app/order-evidences storage/framework/cache/data \
           storage/framework/sessions storage/framework/views storage/logs; do
    install -d -o "$APP_USER" -g www-data -m 2775 "$APP_DIR/shared/$dir"
done

log "Base de datos MySQL"
if [[ ! -f "$APP_DIR/shared/.env" ]]; then
    DB_PASSWORD="$(openssl rand -base64 36 | tr -dc 'A-Za-z0-9' | head -c 32)"
    mysql --protocol=socket <<SQL
CREATE DATABASE IF NOT EXISTS seibi CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS 'seibi'@'localhost' IDENTIFIED BY '${DB_PASSWORD}';
ALTER USER 'seibi'@'localhost' IDENTIFIED BY '${DB_PASSWORD}';
GRANT ALL PRIVILEGES ON seibi.* TO 'seibi'@'localhost';
FLUSH PRIVILEGES;
SQL

    log "Archivo .env de producción (secretos aleatorios, no se muestran)"
    APP_KEY="base64:$(openssl rand -base64 32)"
    sed -e "s|__DOMAIN__|${DOMAIN}|g" \
        -e "s|__APP_KEY__|${APP_KEY}|g" \
        -e "s|__DB_PASSWORD__|${DB_PASSWORD}|g" \
        "$SCRIPT_DIR/env.production.example" > "$APP_DIR/shared/.env"
    chown "$APP_USER:www-data" "$APP_DIR/shared/.env"
    chmod 640 "$APP_DIR/shared/.env"
    unset DB_PASSWORD APP_KEY
else
    echo "Ya existe ${APP_DIR}/shared/.env; no se modifica."
fi

log "PHP-FPM: pool propio que corre como «${APP_USER}»"
install -m 644 "$SCRIPT_DIR/php/99-seibi.ini" "/etc/php/${PHP_VERSION}/fpm/conf.d/99-seibi.ini"
install -m 644 "$SCRIPT_DIR/php/99-seibi.ini" "/etc/php/${PHP_VERSION}/cli/conf.d/99-seibi.ini"
install -m 644 "$SCRIPT_DIR/php/seibi-pool.conf" "/etc/php/${PHP_VERSION}/fpm/pool.d/seibi.conf"
systemctl restart "php${PHP_VERSION}-fpm"
# Los scripts de despliegue leen aquí qué servicio de PHP-FPM recargar.
echo "php${PHP_VERSION}-fpm" > "$APP_DIR/shared/php-fpm-service"
chown "$APP_USER:www-data" "$APP_DIR/shared/php-fpm-service"

# Página temporal hasta el primer despliegue.
if [[ ! -e "$APP_DIR/current" ]]; then
    install -d -o "$APP_USER" -g www-data "$APP_DIR/releases/placeholder/public"
    echo '<!doctype html><title>SEIBI</title><p>Servidor listo; esperando el primer despliegue.</p>' \
        > "$APP_DIR/releases/placeholder/public/index.html"
    chown -R "$APP_USER:www-data" "$APP_DIR/releases/placeholder"
    ln -sfn "$APP_DIR/releases/placeholder" "$APP_DIR/current"
fi

log "Firewall: solo SSH, HTTP y HTTPS"
ufw allow OpenSSH
ufw allow 'Nginx Full'
ufw --force enable
systemctl enable --now fail2ban

# Nginx con HTTPS para DOMAIN y www.DOMAIN (Let's Encrypt con renovación automática) y APP_URL.
DOMAIN="$DOMAIN" CERTBOT_EMAIL="$CERTBOT_EMAIL" bash "$SCRIPT_DIR/scripts/set-domain.sh"

log "SSH: solo con llave"
cat > /etc/ssh/sshd_config.d/99-seibi.conf <<'SSHD'
PasswordAuthentication no
KbdInteractiveAuthentication no
PermitRootLogin prohibit-password
SSHD
systemctl reload ssh

log "Programador de Laravel (cada minuto)"
cat > /etc/cron.d/seibi <<CRON
* * * * * ${APP_USER} cd ${APP_DIR}/current && php artisan schedule:run >> /dev/null 2>&1
CRON
chmod 644 /etc/cron.d/seibi

log "Respaldo diario de la base de datos (03:15 UTC, 14 días en /var/backups/seibi)"
install -m 750 "$SCRIPT_DIR/scripts/backup-db.sh" /usr/local/sbin/seibi-backup-db
cat > /etc/cron.d/seibi-backup <<'CRON'
15 3 * * * root /usr/local/sbin/seibi-backup-db >> /var/log/seibi-backup.log 2>&1
CRON
chmod 644 /etc/cron.d/seibi-backup

log "Listo. Siguiente paso: completar los datos de correo y proveedores en ${APP_DIR}/shared/.env y desplegar."
