#!/usr/bin/env bash
# Restaura una copia hecha con backup.sh.
# Uso: ./restore.sh /ruta/a/wordpress /ruta/a/backups/sitio/AAAAMMDD-HHMMSS
set -euo pipefail

WP_PATH="${1:?Indica la ruta de WordPress}"
SRC="${2:?Indica la carpeta de la copia}"
WP="wp --path=$WP_PATH"

[[ -s "$SRC/db.sql.gz" && -s "$SRC/wp-content.tar.gz" ]] || { echo "✗ Copia incompleta en $SRC" >&2; exit 1; }

$WP maintenance-mode activate || true

echo "→ Restaurando ficheros"
mv "$WP_PATH/wp-content" "$WP_PATH/wp-content.failed-$(date +%s)"
tar -xzf "$SRC/wp-content.tar.gz" -C "$WP_PATH"

echo "→ Restaurando base de datos"
gunzip -c "$SRC/db.sql.gz" | $WP db import -

$WP cache flush || true
$WP maintenance-mode deactivate || true
echo "✓ Restaurado desde $SRC (la versión que falló queda en wp-content.failed-*)"
