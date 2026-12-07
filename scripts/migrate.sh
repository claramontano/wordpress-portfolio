#!/usr/bin/env bash
# Migración de un WordPress a otro servidor o dominio (p. ej. staging → producción).
# Uso: ./migrate.sh <usuario@origen:/ruta/wp> </ruta/local/wp_destino> <url_antigua> <url_nueva>
#
# Ejemplo:
#   ./migrate.sh deploy@staging.volta.test:/var/www/html /var/www/volta \
#                https://staging.volta.test https://volta.es
set -euo pipefail

SRC="${1:?Origen usuario@host:/ruta}"
DEST="${2:?Ruta destino}"
OLD_URL="${3:?URL antigua}"
NEW_URL="${4:?URL nueva}"
HOST="${SRC%%:*}"
SRC_PATH="${SRC#*:}"
WP="wp --path=$DEST"
TMP="$(mktemp -d)"

echo "→ 1/6 Exportando base de datos en origen"
ssh "$HOST" "wp --path=$SRC_PATH db export - --single-transaction --quick" | gzip > "$TMP/db.sql.gz"

echo "→ 2/6 Sincronizando wp-content (rsync incremental)"
rsync -az --delete --info=progress2 \
	--exclude 'cache/' --exclude 'upgrade/' \
	"$SRC/wp-content/" "$DEST/wp-content/"

echo "→ 3/6 Copia de la base de datos del destino por si hay que volver atrás"
$WP db export "$TMP/destino-antes.sql" --quiet || true

echo "→ 4/6 Importando base de datos"
gunzip -c "$TMP/db.sql.gz" | $WP db import -

echo "→ 5/6 Sustituyendo URLs (respeta datos serializados)"
$WP search-replace "$OLD_URL" "$NEW_URL" --all-tables-with-prefix --precise --skip-columns=guid --report-changed-only
# También la versión con barras escapadas que guardan algunos constructores en JSON
$WP search-replace "${OLD_URL//\//\\/}" "${NEW_URL//\//\\/}" --all-tables-with-prefix --precise --skip-columns=guid --report-changed-only

echo "→ 6/6 Limpieza y comprobaciones"
$WP rewrite flush --hard
$WP cache flush || true
$WP transient delete --all
# En producción, la web debe ser indexable
[[ "$NEW_URL" != *staging* ]] && $WP option update blog_public 1

CODE="$(curl -s -o /dev/null -w '%{http_code}' "$NEW_URL/")"
LEFT="$($WP db search "$OLD_URL" --all-tables --format=count 2>/dev/null || echo '?')"
echo "✓ Migración terminada · portada HTTP $CODE · referencias a la URL antigua: $LEFT"
echo "  Copia previa del destino en $TMP/destino-antes.sql"
