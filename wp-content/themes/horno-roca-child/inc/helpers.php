<?php
/**
 * Utilidades del tema hijo.
 *
 * @package HornoRoca
 */

defined( 'ABSPATH' ) || exit;

/**
 * Icono SVG inline de assets/icons (Lucide, licencia ISC).
 */
function horno_icon( string $name ): string {
	$file = get_stylesheet_directory() . '/assets/icons/' . sanitize_file_name( $name ) . '.svg';
	return is_readable( $file ) ? trim( (string) file_get_contents( $file ) ) : ''; // phpcs:ignore WordPress.WP.AlternativeFunctions
}

/**
 * URL de la foto de portada elegida en el Customizer (o vacío).
 */
function horno_hero_image_url(): string {
	$id = absint( get_theme_mod( 'horno_hero_image', 0 ) );
	return $id ? (string) wp_get_attachment_image_url( $id, 'full' ) : '';
}
