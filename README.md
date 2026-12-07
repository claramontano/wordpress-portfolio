# Portfolio WordPress · Clara

Dos webs para dos clientes ficticios distintos, como en el día a día de una agencia de marketing digital. Cada una está hecha de una forma diferente:

- **Volta** (tienda de bicis eléctricas): web construida **desde cero**, con tema de bloques y plugins propios.
- **Horno Roca** (panadería de barrio): web construida **sobre un tema base**, GeneratePress, con un tema hijo.

Las dos comparten las herramientas de mantenimiento, incidencias y migraciones de la carpeta `scripts/`.

| Cliente | Qué es | Demo en vivo |
|---|---|---|
| ⚡ **Volta**: bicis eléctricas | Web corporativa completa con tema a medida, catálogo filtrable y captación de clientes potenciales | [Abrir demo](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/claramontano/wordpress-portfolio/main/blueprint.json) |
| 🥐 **Horno Roca**: panadería | Tema hijo de GeneratePress, el flujo más habitual en agencia | [Abrir demo](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/claramontano/wordpress-portfolio/main/blueprint-horno-roca.json) |

Las demos abren un WordPress real en el navegador (WordPress Playground) con todo instalado y el contenido cargado. La sesión de administrador ya está iniciada, así que también se puede ver el panel.

---

## ⚡ Volta: web completa

**Páginas:** Inicio · Modelos (catálogo) · Ficha de cada modelo · Sobre nosotros · Blog · Contacto · 404 · Privacidad.

### Tema `volta` (tema de bloques)
- `theme.json` v3: paleta, degradados, tipografía fluida y fuentes alojadas en local (sin Google Fonts, por el RGPD).
- Plantillas: portada, blog, entrada, página, archivo y ficha de modelo, y 404.
- Patrones PHP traducibles y escapados. Las URLs se generan con `home_url()`, así funcionan en cualquier dominio.
- Diseño comercial con identidad propia: verde y amarillo de marca, fotos reales con bloque de color desplazado, cifras grandes e iconos de línea (Lucide, en SVG inline y sin peticiones extra).
- Estilos de bloque propios (botón "Contorno", "Tarjeta").
- La ficha de modelo usa **Block Bindings** (WP 6.5+): los párrafos de la plantilla se conectan a los campos del modelo sin shortcodes.

### Plugin `volta-catalog`
- Tipo de contenido **Modelo** con taxonomía **Tipo**, campos (precio, autonomía, peso, etiqueta) y columnas en el panel.
- `[volta_catalog]`: **filtro por tipo y orden por precio o autonomía sin recargar** la página.
  - Lo pinta el servidor, así que funciona sin JS y es bueno para SEO. Con JS, pide las tarjetas a la API REST (`/wp-json/volta/v1/catalog`).
  - La URL se actualiza (`?tipo=carga`), así un filtro se puede compartir y el botón Atrás funciona.
  - Si se hace clic rápido, cancela la petición anterior. Las consultas quedan en caché con invalidación al editar.
- `wp volta demo setup`: monta la web entera: importa las fotos de Unsplash a la biblioteca de medios y crea tipos, modelos con su foto destacada, páginas, blog, menú y portada. Se puede lanzar varias veces sin duplicar nada.

### Plugin `volta-leads`
- Formulario de prueba gratuita (`[volta_lead_form]`) que funciona con y sin JS.
- Seguridad: nonces, saneado y escapado, honeypot y límite de envíos por IP (guardada con hash).
- Los clientes potenciales quedan en el panel con estados de seguimiento, filtros y un widget de escritorio.
- **Integración con Google Sheets** mediante un webhook de Apps Script (`docs/apps-script.gs`), con reintentos automáticos y sin duplicados.
- WP-CLI: `wp volta leads stats | export | resync | seed`.

## 🥐 Horno Roca: tema hijo de GeneratePress

- **Hooks del padre:** aviso bajo la cabecera (`generate_after_header`) y botón de llamada en el menú (`generate_menu_bar_items`).
- **Filtros del padre:** copyright del pie, diseño sin barra lateral y título oculto en la landing.
- **Customizer:** el cliente cambia la foto de portada, el texto del aviso, el enlace y el teléfono sin tocar código.
- **Plantilla de página propia** (`page-templates/landing.php`) con un héroe a ancho completo.
- **Shortcodes:** `[horno_abierto]` dice si está abierto ahora y, si no, cuándo abre, con la zona horaria de la web. `[horno_horario]` muestra la tabla de horario con el día de hoy resaltado.
- **SEO local:** datos estructurados `Bakery` de schema.org, con el horario generado automáticamente.

## 🛠 Mantenimiento, incidencias y migraciones

| Script | Qué hace |
|---|---|
| `scripts/backup.sh` | Copia de la base de datos y de `wp-content`, con verificación y rotación |
| `scripts/safe-update.sh` | Copia → actualiza core, plugins y temas → comprueba la web → **vuelve atrás sola** si cae |
| `scripts/restore.sh` | Restaura una copia |
| `scripts/health-check.sh` | Versiones, actualizaciones pendientes, seguridad básica y rendimiento |
| `scripts/migrate.sh` | De staging a producción o de un servidor a otro: rsync, `search-replace` seguro con datos serializados y JSON, y verificación |
| `docs/incidencias.md` | Cómo diagnostico y resuelvo los casos más comunes (error crítico, emails, lentitud, HTTPS, hackeos…) |

## Estructura

```
├── blueprint.json, blueprint-horno-roca.json    # demos en Playground
├── wp-content/
│   ├── themes/volta/             # tema de bloques
│   ├── themes/horno-roca-child/   # tema hijo de GeneratePress
│   ├── plugins/volta-catalog/    # catálogo filtrable
│   └── plugins/volta-leads/      # captación y Google Sheets
├── scripts/                      # mantenimiento y migración
└── docs/                         # Apps Script e incidencias
```

## Ver las webs en tu ordenador

Necesitas Node.js. Desde la carpeta del proyecto:

```bash
npm run volta   # http://127.0.0.1:9400
npm run horno    # http://127.0.0.1:9401
```

Se abre un WordPress en local que usa directamente las carpetas del tema y de los plugins: si cambias un archivo, recargas la página y ves el cambio.

## Instalación en un WordPress propio

```bash
cp -r wp-content/themes/volta /ruta/wp/wp-content/themes/
cp -r wp-content/plugins/volta-catalog wp-content/plugins/volta-leads /ruta/wp/wp-content/plugins/
wp theme activate volta
wp plugin activate volta-catalog volta-leads
wp volta demo setup
```

## Créditos

- Fotos: [Unsplash](https://unsplash.com) (licencia Unsplash). Se descargan al montar la demo y cada foto guarda su enlace de origen en la biblioteca de medios.
- Iconos: [Lucide](https://lucide.dev) (licencia ISC).
