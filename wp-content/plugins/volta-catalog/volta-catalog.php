<?php
/**
 * Plugin Name:       Volta Catalog
 * Description:       Catálogo de modelos de Volta: tipo de contenido con taxonomía y campos, filtro por categoría sin recargar (API REST + historial del navegador), fuente de Block Bindings para mostrar los campos en plantillas de bloques, y comando WP-CLI que monta el contenido de demostración.
 * Version:           1.0.1
 * Requires at least: 6.5
 * Requires PHP:      8.0
 * Author:            Clara
 * License:           GPLv2 or later
 * Text Domain:       volta-catalog
 *
 * @package VoltaCatalog
 */

namespace VoltaCatalog;

defined( 'ABSPATH' ) || exit;

const VERSION = '1.0.1';
const FILE    = __FILE__;

require_once __DIR__ . '/includes/class-model-cpt.php';
require_once __DIR__ . '/includes/class-catalog.php';
require_once __DIR__ . '/includes/class-bindings.php';

require_once __DIR__ . '/includes/class-demo-cli.php';
if ( defined( 'WP_CLI' ) && WP_CLI ) {
	\WP_CLI::add_command( 'volta demo', Demo_CLI::class );
}

add_action( 'plugins_loaded', function () {
	Model_CPT::init();
	Catalog::init();
	Bindings::init();
} );

register_activation_hook( __FILE__, function () {
	Model_CPT::register();
	flush_rewrite_rules();
} );

register_deactivation_hook( __FILE__, 'flush_rewrite_rules' );
