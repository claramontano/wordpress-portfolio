<?php
/**
 * Limpieza al borrar el plugin: ajustes, leads y transients.
 *
 * @package VoltaLeads
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

delete_option( 'volta_leads_settings' );
delete_transient( 'volta_leads_dashboard' );

$volta_ids = get_posts( array( 'post_type' => 'volta_lead', 'posts_per_page' => -1, 'fields' => 'ids', 'post_status' => 'any' ) );
foreach ( $volta_ids as $volta_id ) {
	wp_delete_post( $volta_id, true );
}
