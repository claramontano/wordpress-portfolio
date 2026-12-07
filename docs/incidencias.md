# Runbook de incidencias

Cómo abordo una incidencia en una web WordPress de cliente, de la llamada a la solución. Cada caso incluye el diagnóstico y el arreglo que aplico.

## Proceso general

1. **Reproducir y acotar.** ¿Toda la web o una página? ¿Front, admin o ambos? ¿Desde cuándo? ¿Qué cambió (actualización, plugin nuevo, hosting)?
2. **Copia antes de tocar nada.** `scripts/backup.sh`.
3. **Ver el error real.** En `wp-config.php`:
   ```php
   define( 'WP_DEBUG', true );
   define( 'WP_DEBUG_LOG', true );      // wp-content/debug.log
   define( 'WP_DEBUG_DISPLAY', false ); // nunca mostrar errores a visitantes
   ```
4. **Aislar.** Probar con los plugins desactivados (`wp plugin deactivate --all`) y el tema por defecto, en staging si existe, y reactivar uno a uno.
5. **Arreglar, verificar y documentar.** Explicar al cliente qué pasó y cómo se evita la próxima vez.

## Casos frecuentes

### "Ha habido un error crítico en esta web"
- **Diagnóstico:** `tail -n 50 wp-content/debug.log`. Suele ser un *Fatal error* con fichero y línea, a menudo un plugin incompatible con la versión de PHP tras actualizar.
- **Solución:** `wp plugin deactivate <plugin> --skip-plugins` para entrar de nuevo. Si es por una actualización, restaurar con `scripts/restore.sh` y fijar versión. Avisar al autor del plugin o sustituirlo.

### Pantalla blanca solo en el admin
- **Diagnóstico:** suele ser memoria agotada (`Allowed memory size exhausted` en el log).
- **Solución:** `define( 'WP_MEMORY_LIMIT', '256M' );` como parche y buscar qué consume: un plugin que carga miles de posts, o un `autoload` enorme en `wp_options` (lo detecta `scripts/health-check.sh`).

### Los formularios no envían emails
- **Diagnóstico:** muchos hostings bloquean `mail()`. Comprobar con `wp eval 'var_dump( wp_mail( "yo@ejemplo.com", "test", "test" ) );'`.
- **Solución:** enviar por SMTP autenticado (SMTP de Google Workspace o un servicio transaccional) y configurar SPF, DKIM y DMARC en el DNS para no caer en spam.

### Leads que no llegan a Google Sheets (plugin Volta Leads)
- **Diagnóstico:** la columna "Sheets" muestra ⏳ y `debug.log` tiene `[volta-leads] fallo en webhook`. Causas típicas: se ha redesplegado el Apps Script y ha cambiado la URL, o el secreto no coincide.
- **Solución:** corregir la URL o el secreto en los ajustes y lanzar `wp volta leads resync`. El script ignora los duplicados por ID, así que reenviar es seguro.

### La web va lenta
- **Diagnóstico:** `scripts/health-check.sh` (tiempo de portada, autoload, revisiones) y el plugin Query Monitor para ver consultas lentas y hooks costosos.
- **Solución:** caché de página y de objetos, limitar revisiones, imágenes en WebP con dimensiones correctas, cargar el CSS y JS de un plugin solo donde se usa (como hace `[volta_lead_form]`).

### Contenido mixto o bucle de redirecciones tras pasar a HTTPS
- **Diagnóstico:** el candado sale roto, o `ERR_TOO_MANY_REDIRECTS` detrás de Cloudflare o de un proxy.
- **Solución:** `wp search-replace http://dominio https://dominio --precise`; detrás de un proxy, añadir en `wp-config.php`:
  ```php
  if ( ( $_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '' ) === 'https' ) { $_SERVER['HTTPS'] = 'on'; }
  ```

### Web hackeada o con spam inyectado
- **Diagnóstico:** `wp core verify-checksums`, `wp plugin verify-checksums --all`, buscar PHP en uploads (`find wp-content/uploads -name '*.php'`) y usuarios administradores desconocidos.
- **Solución:** restaurar desde una copia limpia, cambiar todas las contraseñas y las *salts* (`wp config shuffle-salts`), actualizar todo, borrar plugins abandonados y activar `DISALLOW_FILE_EDIT`.
