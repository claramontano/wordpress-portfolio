#!/usr/bin/env bash
# Informe rápido del estado de una web: versiones, actualizaciones pendientes, seguridad básica, rendimiento.
# Uso: ./health-check.sh /ruta/a/wordpress
set -uo pipefail

WP_PATH="${1:?Indica la ruta de WordPress}"
WP="wp --path=$WP_PATH"
URL="$($WP option get home)"
ok()   { echo "  ✓ $*"; }
warn() { echo "  ⚠ $*"; }

echo "== $URL =="

echo "Núcleo y extensiones"
$WP core check-update --quiet --format=count | grep -q '^0$' && ok "WordPress $($WP core version) al día" || warn "Hay actualización de WordPress"
$WP core verify-checksums --quiet && ok "Ficheros del núcleo íntegros" || warn "Ficheros del núcleo modificados"
P="$($WP plugin list --update=available --format=count)"; [[ "$P" == 0 ]] && ok "Plugins al día" || warn "$P plugins por actualizar"
I="$($WP plugin list --status=inactive --format=count)"; [[ "$I" == 0 ]] && ok "Sin plugins inactivos" || warn "$I plugins inactivos (bórralos si no se usan)"

echo "Seguridad"
[[ "$($WP config get WP_DEBUG 2>/dev/null)" == "1" ]] && warn "WP_DEBUG activo en producción" || ok "WP_DEBUG desactivado"
[[ "$($WP config get DISALLOW_FILE_EDIT 2>/dev/null)" == "1" ]] && ok "Editor de ficheros desactivado" || warn "Activa DISALLOW_FILE_EDIT"
$WP user get admin >/dev/null 2>&1 && warn "Existe el usuario 'admin'" || ok "Sin usuario 'admin'"
[[ "$URL" == https://* ]] && ok "HTTPS" || warn "La web no usa HTTPS"

echo "Rendimiento"
T="$(curl -s -o /dev/null -w '%{time_total}' "$URL/")"; ok "Portada en ${T}s"
A="$($WP db query "SELECT ROUND(SUM(LENGTH(option_value))/1024) FROM $($WP db prefix)options WHERE autoload IN ('yes','on')" --skip-column-names)"
[[ "${A:-0}" -lt 800 ]] && ok "Autoload: ${A} KB" || warn "Autoload alto: ${A} KB (revisa wp_options)"
R="$($WP post list --post_type=revision --format=count)"; [[ "$R" -lt 500 ]] && ok "$R revisiones" || warn "$R revisiones (limita WP_POST_REVISIONS)"
C="$($WP cron event list --format=count 2>/dev/null)"; ok "$C eventos de cron programados"
