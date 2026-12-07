#!/usr/bin/env bash
# Copia de seguridad completa: base de datos + wp-content, con rotación.
# Uso: ./backup.sh /ruta/a/wordpress [/ruta/a/backups] [dias_a_conservar]
set -euo pipefail

WP_PATH="${1:?Indica la ruta de WordPress}"
BACKUP_DIR="${2:-$HOME/backups}"
KEEP_DAYS="${3:-14}"
STAMP="$(date +%Y%m%d-%H%M%S)"
SITE="$(wp --path="$WP_PATH" option get siteurl | sed -E 's#https?://##; s#/.*##')"
DEST="$BACKUP_DIR/$SITE/$STAMP"

mkdir -p "$DEST"
echo "→ Copia de $SITE en $DEST"

# 1. Base de datos (transaccional, sin bloquear tablas)
wp --path="$WP_PATH" db export "$DEST/db.sql" --single-transaction --quick --quiet
gzip "$DEST/db.sql"

# 2. Ficheros (sin cachés ni copias anteriores)
tar -czf "$DEST/wp-content.tar.gz" -C "$WP_PATH" \
	--exclude='wp-content/cache' --exclude='wp-content/upgrade' --exclude='wp-content/*backup*' \
	wp-content

# 3. Versiones, para saber a qué volver si algo falla
{
	echo "core: $(wp --path="$WP_PATH" core version)"
	wp --path="$WP_PATH" plugin list --fields=name,status,version --format=csv
	wp --path="$WP_PATH" theme list --fields=name,status,version --format=csv
} > "$DEST/versions.txt"

# 4. Verificación: los ficheros existen y no están vacíos
for f in db.sql.gz wp-content.tar.gz; do
	[[ -s "$DEST/$f" ]] || { echo "✗ $f vacío o inexistente" >&2; exit 1; }
done
gzip -t "$DEST/db.sql.gz"

# 5. Rotación
find "$BACKUP_DIR/$SITE" -mindepth 1 -maxdepth 1 -type d -mtime +"$KEEP_DAYS" -exec rm -rf {} +

echo "✓ Copia completada ($(du -sh "$DEST" | cut -f1))"
echo "$DEST"
