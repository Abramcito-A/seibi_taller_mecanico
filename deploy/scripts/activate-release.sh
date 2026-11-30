#!/usr/bin/env bash
#
# Activa una versión ya extraída en /var/www/seibi/releases/<versión>. Lo ejecuta GitHub Actions por SSH como
# el usuario «deploy»:
#
#   bash /var/www/seibi/releases/<versión>/deploy/scripts/activate-release.sh /var/www/seibi/releases/<versión>
#
# Pasos: enlaza .env y storage compartidos, aplica migraciones, genera las cachés, cambia «current» de forma atómica,
# recarga PHP-FPM y comprueba /up. Si la comprobación falla, vuelve automáticamente a la versión anterior.
set -euo pipefail

APP_DIR=/var/www/seibi
RELEASE="${1:?Indica la carpeta de la versión a activar}"
KEEP_RELEASES=5
PHP_FPM="$(cat "$APP_DIR/shared/php-fpm-service" 2>/dev/null || echo php8.5-fpm)"

log() { printf '==> %s\n' "$*"; }

[[ -d "$RELEASE" ]] || { echo "No existe la versión $RELEASE" >&2; exit 1; }
PREVIOUS="$(readlink -f "$APP_DIR/current" || true)"

log "Enlazando .env y storage compartidos"
ln -sfn "$APP_DIR/shared/.env" "$RELEASE/.env"
rm -rf "$RELEASE/storage"
ln -sfn "$APP_DIR/shared/storage" "$RELEASE/storage"
mkdir -p "$RELEASE/bootstrap/cache"

cd "$RELEASE"

log "Migraciones"
php artisan migrate --force --no-interaction

log "Cachés de configuración, rutas, vistas y eventos"
php artisan optimize --no-interaction

log "Activando la versión"
ln -sfn "$RELEASE" "$APP_DIR/current.tmp"
mv -Tf "$APP_DIR/current.tmp" "$APP_DIR/current"
sudo /usr/bin/systemctl reload "$PHP_FPM"

log "Comprobando /up"
APP_HOST="$(grep -E '^APP_URL=' "$APP_DIR/shared/.env" | head -n1 | cut -d= -f2- | tr -d '"' | sed -E 's#^https?://##; s#[/:].*$##')"
healthy=false
for attempt in 1 2 3 4 5; do
    if curl -fsS --max-time 10 --resolve "${APP_HOST}:443:127.0.0.1" "https://${APP_HOST}/up" >/dev/null; then
        healthy=true
        break
    fi
    sleep 3
done

if [[ "$healthy" != true ]]; then
    echo "La versión nueva no respondió en /up." >&2
    if [[ -n "$PREVIOUS" && -d "$PREVIOUS" && "$PREVIOUS" != "$RELEASE" ]]; then
        echo "Regresando a $PREVIOUS" >&2
        ln -sfn "$PREVIOUS" "$APP_DIR/current.tmp"
        mv -Tf "$APP_DIR/current.tmp" "$APP_DIR/current"
        sudo /usr/bin/systemctl reload "$PHP_FPM"
    fi
    exit 1
fi

log "Limpiando versiones antiguas (se conservan ${KEEP_RELEASES})"
find "$APP_DIR/releases" -mindepth 1 -maxdepth 1 -type d ! -name placeholder -printf '%T@ %p\n' \
    | sort -rn | tail -n +$((KEEP_RELEASES + 1)) | cut -d' ' -f2- \
    | while read -r old; do
        [[ "$old" == "$(readlink -f "$APP_DIR/current")" ]] || rm -rf "$old"
    done
rm -rf "$APP_DIR/releases/placeholder" 2>/dev/null || echo "Aviso: no se pudo borrar la página temporal (releases/placeholder)." >&2

log "Versión activa: $(basename "$RELEASE")"
