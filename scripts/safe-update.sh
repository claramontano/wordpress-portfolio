#!/usr/bin/env bash
# Actualización segura: copia → actualizar → comprobar salud → revertir si algo falla.
# Uso: ./safe-update.sh /ruta/a/wordpress [--skip-core]
set -euo pipefail

WP_PATH="${1:?Indica la ruta de WordPress}"
SKIP_CORE="${2:-}"
DIR="$(cd "$(dirname "$0")" && pwd)"
WP="wp --path=$WP_PATH"
URL="$($WP option get home)"

health() {
	# La portada responde 200 y no muestra el mensaje de error crítico de WordPress
	local code body
	code="$(curl -s -o /tmp/wp-health.html -w '%{http_code}' "$URL/")"
	body="$(cat /tmp/wp-health.html)"
	[[ "$code" == "200" ]] && ! grep -q "critical error\|error crítico" <<<"$body"
}

echo "→ Comprobación previa"
health || { echo "✗ La web ya falla antes de actualizar. Revisa primero." >&2; exit 1; }

echo "→ Copia de seguridad"
BACKUP="$("$DIR/backup.sh" "$WP_PATH" | tail -1)"

$WP maintenance-mode activate
trap '$WP maintenance-mode deactivate >/dev/null 2>&1 || true' EXIT

echo "→ Plugins con actualización pendiente:"
$WP plugin list --update=available --fields=name,version,update_version --format=table || true

if [[ "$SKIP_CORE" != "--skip-core" ]]; then
	$WP core update --minor
	$WP core update-db
fi
$WP plugin update --all
$WP theme update --all
$WP language core update || true
$WP cache flush || true

$WP maintenance-mode deactivate

echo "→ Comprobación posterior"
if health; then
	echo "✓ Actualización correcta. Copia en $BACKUP"
else
	echo "✗ La web falla tras actualizar. Restaurando $BACKUP" >&2
	"$DIR/restore.sh" "$WP_PATH" "$BACKUP"
	exit 1
fi
