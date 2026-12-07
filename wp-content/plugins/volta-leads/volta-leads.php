<?php
/**
 * Plugin Name:       Volta Leads
 * Description:       Captación de leads para Volta: formulario (shortcode), endpoint REST, CPT con columnas y estados, envío a Google Sheets vía webhook de Apps Script con reintentos, widget de escritorio y comandos WP-CLI.
 * Version:           1.0.0
 * Requires at least: 6.4
 * Requires PHP:      8.0
 * Author:            Clara
 * License:           GPLv2 or later
 * Text Domain:       volta-leads
 *
 * @package VoltaLeads
 */

namespace VoltaLeads;

defined( 'ABSPATH' ) || exit;

const VERSION = '1.0.0';
const FILE    = __FILE__;

require_once __DIR__ . '/includes/class-lead-cpt.php';
require_once __DIR__ . '/includes/class-lead-service.php';
require_once __DIR__ . '/includes/class-form.php';
require_once __DIR__ . '/includes/class-rest.php';
require_once __DIR__ . '/includes/class-webhook.php';
require_once __DIR__ . '/includes/class-settings.php';
require_once __DIR__ . '/includes/class-dashboard.php';

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	require_once __DIR__ . '/includes/class-cli.php';
	\WP_CLI::add_command( 'volta leads', CLI::class );
}

add_action( 'plugins_loaded', function () {
	Lead_CPT::init();
	Form::init();
	Rest::init();
	Webhook::init();
	Settings::init();
	Dashboard::init();
} );

register_activation_hook( __FILE__, function () {
	Lead_CPT::register();
	flush_rewrite_rules();
	add_option( Settings::OPTION, Settings::defaults() );
} );

register_deactivation_hook( __FILE__, function () {
	wp_clear_scheduled_hook( Webhook::RETRY_HOOK );
} );
