#!/usr/bin/env bash
#
# Respaldo diario de la base de datos de SEIBI. Lo ejecuta el cron de root (/etc/cron.d/seibi-backup):
#
#   bash /var/www/seibi/current/deploy/scripts/backup-db.sh
#
# Genera /var/backups/seibi/seibi-AAAAMMDD-HHMM.sql.gz con un volcado consistente (sin bloquear las tablas), solo
# legible por root, y conserva los últimos RETENTION_DAYS días. Para restaurar:
#
#   gunzip -c /var/backups/seibi/seibi-AAAAMMDD-HHMM.sql.gz | mysql seibi
set -euo pipefail

BACKUP_DIR=/var/backups/seibi
DATABASE=seibi
RETENTION_DAYS="${RETENTION_DAYS:-14}"
FILE="${BACKUP_DIR}/${DATABASE}-$(date -u +%Y%m%d-%H%M).sql.gz"

install -d -m 700 "$BACKUP_DIR"
umask 077

# root entra a MySQL por el socket local (auth_socket); la contraseña de la aplicación no se usa aquí.
mysqldump --single-transaction --quick --routines --triggers --no-tablespaces "$DATABASE" | gzip -9 > "${FILE}.tmp"
mv "${FILE}.tmp" "$FILE"

find "$BACKUP_DIR" -name "${DATABASE}-*.sql.gz" -type f -mtime +"$RETENTION_DAYS" -delete

echo "Respaldo creado: $FILE ($(du -h "$FILE" | cut -f1))"
