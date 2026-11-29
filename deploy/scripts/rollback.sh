#!/usr/bin/env bash
#
# Regresa a la versión anterior (o a la indicada). Se ejecuta en el servidor como «deploy»:
#
#   bash /var/www/seibi/current/deploy/scripts/rollback.sh            # versión inmediata anterior
#   bash /var/www/seibi/current/deploy/scripts/rollback.sh v1.2.0-... # una versión concreta de releases/
#
# Importante: no revierte migraciones. Las migraciones de SEIBI solo agregan columnas o tablas, por lo que la versión
# anterior sigue funcionando con el esquema nuevo. Si una migración no es compatible hacia atrás, primero ejecuta
# «php artisan migrate:rollback --step=1» desde la versión nueva y después este script.
set -euo pipefail

APP_DIR=/var/www/seibi
PHP_FPM="$(cat "$APP_DIR/shared/php-fpm-service" 2>/dev/null || echo php8.5-fpm)"
CURRENT="$(readlink -f "$APP_DIR/current")"

if [[ $# -ge 1 ]]; then
    TARGET="$APP_DIR/releases/$1"
else
    TARGET="$(find "$APP_DIR/releases" -mindepth 1 -maxdepth 1 -type d ! -name placeholder -printf '%T@ %p\n' \
        | sort -rn | cut -d' ' -f2- | grep -vxF "$CURRENT" | head -n1)"
fi

[[ -n "${TARGET:-}" && -d "$TARGET" ]] || { echo "No hay una versión anterior disponible." >&2; exit 1; }

echo "Versión actual:  $(basename "$CURRENT")"
echo "Regresando a:    $(basename "$TARGET")"

ln -sfn "$TARGET" "$APP_DIR/current.tmp"
mv -Tf "$APP_DIR/current.tmp" "$APP_DIR/current"
cd "$APP_DIR/current"
php artisan optimize --no-interaction
sudo /usr/bin/systemctl reload "$PHP_FPM"

echo "Listo. Versión activa: $(basename "$TARGET")"
