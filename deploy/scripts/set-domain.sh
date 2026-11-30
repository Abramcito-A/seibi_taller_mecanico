#!/usr/bin/env bash
#
# Configura (o cambia) el dominio de SEIBI. Se ejecuta como root; los registros A de DOMAIN y www.DOMAIN deben apuntar
# ya a este servidor:
#
#   DOMAIN=seibi.sbs CERTBOT_EMAIL=admin@ejemplo.com bash deploy/scripts/set-domain.sh
#
# Emite el certificado de Let's Encrypt para DOMAIN y www.DOMAIN (con recarga de Nginx en cada renovación), instala
# la configuración HTTPS de Nginx, actualiza APP_URL en el .env compartido y regenera la caché de configuración.
set -euo pipefail

: "${DOMAIN:?Define DOMAIN (por ejemplo seibi.sbs)}"
: "${CERTBOT_EMAIL:?Define CERTBOT_EMAIL para los avisos de vencimiento del certificado}"

APP_DIR=/var/www/seibi
APP_USER=deploy
DEPLOY_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
WEBROOT=/var/www/letsencrypt

log() { printf '\n\033[1;34m==> %s\033[0m\n' "$*"; }

[[ $EUID -eq 0 ]] || { echo "Ejecuta este script como root." >&2; exit 1; }

log "Reto HTTP de Let's Encrypt para ${DOMAIN} y www.${DOMAIN}"
install -d -m 755 "$WEBROOT"
sed "s|__DOMAIN__|${DOMAIN}|g" "$DEPLOY_DIR/nginx/seibi-acme.conf" > /etc/nginx/sites-available/seibi-acme.conf
ln -sfn /etc/nginx/sites-available/seibi-acme.conf /etc/nginx/sites-enabled/seibi-acme.conf
nginx -t
systemctl reload nginx

log "Certificado HTTPS (renovación automática con recarga de Nginx)"
certbot certonly --webroot -w "$WEBROOT" -d "$DOMAIN" -d "www.${DOMAIN}" \
    --non-interactive --agree-tos -m "$CERTBOT_EMAIL" --keep-until-expiring \
    --deploy-hook 'systemctl reload nginx'

log "Configuración HTTPS de Nginx"
rm -f /etc/nginx/sites-enabled/seibi-acme.conf /etc/nginx/sites-available/seibi-acme.conf
sed "s|__DOMAIN__|${DOMAIN}|g" "$DEPLOY_DIR/nginx/seibi.conf" > /etc/nginx/sites-available/seibi.conf
ln -sfn /etc/nginx/sites-available/seibi.conf /etc/nginx/sites-enabled/seibi.conf
rm -f /etc/nginx/sites-enabled/default
nginx -t
systemctl reload nginx

log "APP_URL=https://${DOMAIN}"
if [[ -f "$APP_DIR/shared/.env" ]]; then
    sed -i "s|^APP_URL=.*|APP_URL=https://${DOMAIN}|" "$APP_DIR/shared/.env"
fi
if [[ -f "$APP_DIR/current/artisan" ]]; then
    su "$APP_USER" -s /bin/bash -c "cd '$APP_DIR/current' && php artisan optimize --no-interaction >/dev/null"
    systemctl reload "$(cat "$APP_DIR/shared/php-fpm-service" 2>/dev/null || echo php8.5-fpm)"
fi

log "Listo: https://${DOMAIN}"
