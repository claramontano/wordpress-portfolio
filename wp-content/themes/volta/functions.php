<?php
/**
 * Volta: funciones del tema.
 *
 * @package Volta
 */

defined( 'ABSPATH' ) || exit;

define( 'VOLTA_VERSION', wp_get_theme()->get( 'Version' ) );

add_action( 'after_setup_theme', function () {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'post-thumbnails' );
	add_editor_style( 'style.css' );
	load_theme_textdomain( 'volta', get_template_directory() . '/languages' );
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'volta-style', get_stylesheet_uri(), array(), VOLTA_VERSION );
} );

add_action( 'init', function () {
	register_block_pattern_category( 'volta', array( 'label' => __( 'Volta', 'volta' ) ) );

	register_block_style( 'core/button', array(
		'name'  => 'volta-outline',
		'label' => __( 'Contorno', 'volta' ),
	) );
	register_block_style( 'core/button', array(
		'name'  => 'volta-accent',
		'label' => __( 'Amarillo', 'volta' ),
	) );
	register_block_style( 'core/group', array(
		'name'  => 'volta-card',
		'label' => __( 'Tarjeta', 'volta' ),
	) );
} );

/** Sin emojis ni oEmbed discovery en el front. */
add_action( 'init', function () {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
} );

/**
 * Icono SVG inline de assets/icons (Lucide, licencia ISC).
 * Inline en vez de fuente de iconos: sin peticiones extra y hereda el color del texto.
 */
function volta_icon( string $name ): string {
	static $cache = array();
	if ( ! isset( $cache[ $name ] ) ) {
		$file           = get_template_directory() . '/assets/icons/' . sanitize_file_name( $name ) . '.svg';
		$cache[ $name ] = is_readable( $file ) ? trim( (string) file_get_contents( $file ) ) : ''; // phpcs:ignore WordPress.WP.AlternativeFunctions
	}
	return $cache[ $name ];
}

/**
 * Foto de la web por clave (hero, about…). El comando `wp volta demo setup` importa las fotos
 * a la biblioteca de medios y guarda sus IDs en la opción volta_images. Si no hay foto,
 * se muestra un hueco neutro para que el diseño no se rompa.
 *
 * @param string $key  Clave de la foto.
 * @param string $size Tamaño registrado.
 * @param string $alt  Texto alternativo por defecto.
 */
function volta_photo( string $key, string $size = 'large', string $alt = '' ): string {
	$ids = (array) get_option( 'volta_images', array() );
	if ( ! empty( $ids[ $key ] ) && wp_attachment_is_image( $ids[ $key ] ) ) {
		$alt = get_post_meta( $ids[ $key ], '_wp_attachment_image_alt', true ) ?: $alt;
		return wp_get_attachment_image( $ids[ $key ], $size, false, array( 'alt' => $alt, 'loading' => 'hero' === $key ? 'eager' : 'lazy' ) );
	}
	return '<div class="volta-photo-placeholder" role="img" aria-label="' . esc_attr( $alt ) . '">' . volta_icon( 'bike' ) . '</div>';
}

/** Precarga de la fuente de titulares para mejorar el LCP. */
add_action( 'wp_head', function () {
	printf(
		'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
		esc_url( get_template_directory_uri() . '/assets/fonts/space-grotesk-latin-700-normal.woff2' )
	);
}, 1 );
