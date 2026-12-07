<?php
/**
 * wp horno demo → crea la portada de demostración con la plantilla Landing.
 *
 * @package HornoRoca
 */

defined( 'ABSPATH' ) || exit;

/**
 * Monta la portada de demostración. Se puede llamar desde WP-CLI (`wp horno demo`)
 * o directamente, por ejemplo desde un paso runPHP de Playground.
 */
function horno_demo_setup(): string {
	$content = <<<'HTML'
<!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center">Del horno a tu mesa</h2>
<!-- /wp:heading -->

<!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column">{{img:pan}}

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Pan de masa madre</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Hogaza, centeno y espelta. Fermentación lenta de 24 horas para un pan que dura toda la semana.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column">{{img:especiales}}

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Panes especiales</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Semillas, nueces, pasas o aceitunas. Cada día sale del horno una hornada distinta.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column">{{img:obrador}}

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Hecho cada madrugada</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Amasamos a mano en el obrador de la tienda desde las cuatro de la mañana.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"anchor":"horario","layout":{"type":"constrained","contentSize":"420px"}} -->
<div id="horario" class="wp-block-group"><!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center">Horario</h2>
<!-- /wp:heading -->

<!-- wp:shortcode -->
[horno_horario]
<!-- /wp:shortcode --></div>
<!-- /wp:group -->

<!-- wp:group {"anchor":"encargos","layout":{"type":"constrained","contentSize":"640px"}} -->
<div id="encargos" class="wp-block-group"><!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center">Encargos</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">Llámanos o pásate por la tienda: C/ del Espíritu Santo, 18 · Madrid.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="tel:+34910000111">Llamar ahora</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
HTML;

	global $wp_rewrite;
	$wp_rewrite->set_permalink_structure( '/%postname%/' );

	// Fotos de Unsplash (licencia Unsplash: uso gratuito, también comercial).
	$photos = array(
		'hero'       => array( 'SEb14_nBjc4', 'Panadero espolvoreando harina sobre la mesa' ),
		'pan'        => array( '5T1qy7E28KQ', 'Hogaza de masa madre enfriándose sobre una rejilla' ),
		'especiales' => array( '6D9C0lEkYVk', 'Panes de distintos tamaños cortados sobre la mesa' ),
		'obrador'    => array( 'xqKI4qMITe0', 'Manos trabajando la masa sobre una mesa blanca' ),
	);
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	add_filter( 'big_image_size_threshold', '__return_false' );
	add_filter( 'intermediate_image_sizes_advanced', fn( $sizes ) => array_intersect_key( $sizes, array_flip( array( 'thumbnail', 'large' ) ) ) );
	$ids = array();
	foreach ( $photos as $key => [ $unsplash_id, $alt ] ) {
		$tmp = download_url( 'https://unsplash.com/photos/' . $unsplash_id . '/download?force=true&w=1200', 60 );
		if ( is_wp_error( $tmp ) ) {
			error_log( "[horno-demo] Foto $key: " . $tmp->get_error_message() ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions
			continue;
		}
		$id = media_handle_sideload( array( 'name' => "horno-$key.jpg", 'tmp_name' => $tmp ), 0, $alt );
		if ( is_wp_error( $id ) ) {
			wp_delete_file( $tmp );
			continue;
		}
		update_post_meta( $id, '_wp_attachment_image_alt', $alt );
		$ids[ $key ] = $id;
	}
	if ( ! empty( $ids['hero'] ) ) {
		set_theme_mod( 'horno_hero_image', $ids['hero'] );
	}

	// Sustituye {{img:clave}} por un bloque Imagen con la foto importada (o nada si falló).
	$content = preg_replace_callback( '/\{\{img:([a-z]+)\}\}/', function ( $m ) use ( $ids, $photos ) {
		if ( empty( $ids[ $m[1] ] ) ) {
			return '';
		}
		$id  = (int) $ids[ $m[1] ];
		$url = wp_get_attachment_image_url( $id, 'large' );
		return sprintf(
			'<!-- wp:image {"id":%1$d,"sizeSlug":"large"} -->' . "\n" . '<figure class="wp-block-image size-large"><img src="%2$s" alt="%3$s" class="wp-image-%1$d"/></figure>' . "\n" . '<!-- /wp:image -->',
			$id,
			esc_url( $url ),
			esc_attr( $photos[ $m[1] ][1] )
		);
	}, $content );

	$existing = get_page_by_path( 'inicio' );
	$id       = wp_insert_post( wp_slash( array(
		'ID'           => $existing ? $existing->ID : 0,
		'post_type'    => 'page',
		'post_name'    => 'inicio',
		'post_title'   => 'Inicio',
		'post_status'  => 'publish',
		'post_content' => $content,
		'meta_input'   => array( '_wp_page_template' => 'page-templates/landing.php' ),
	) ), true );
	if ( is_wp_error( $id ) ) {
		throw new RuntimeException( $id->get_error_message() );
	}

	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $id );
	update_option( 'blogname', 'Horno Roca' );
	update_option( 'blogdescription', 'Panadería artesana en Malasaña' );
	update_option( 'timezone_string', 'Europe/Madrid' );
	wp_delete_post( 1, true );

	// Menú clásico (GeneratePress usa menús de Apariencia > Menús).
	$menu = wp_get_nav_menu_object( 'Principal' ) ?: wp_get_nav_menu_object( wp_create_nav_menu( 'Principal' ) );
	if ( ! wp_get_nav_menu_items( $menu->term_id ) ) {
		foreach ( array( 'Inicio' => home_url( '/' ), 'Horario' => home_url( '/#horario' ), 'Encargos' => home_url( '/#encargos' ) ) as $label => $url ) {
			wp_update_nav_menu_item( $menu->term_id, 0, array( 'menu-item-title' => $label, 'menu-item-url' => $url, 'menu-item-status' => 'publish' ) );
		}
	}
	set_theme_mod( 'nav_menu_locations', array( 'primary' => $menu->term_id ) );

	flush_rewrite_rules( true );
	return 'Portada de Horno Roca lista: ' . home_url( '/' );
}

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command( 'horno demo', function () {
		WP_CLI::success( horno_demo_setup() );
	} );
}
