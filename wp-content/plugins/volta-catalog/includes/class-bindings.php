<?php
/**
 * Fuente de Block Bindings "volta/spec" (WordPress 6.5+).
 *
 * Permite conectar un bloque Párrafo o Encabezado de una plantilla a un campo del modelo,
 * ya formateado, sin escribir shortcodes ni plantillas PHP:
 *
 *   <!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"volta/spec","args":{"key":"volta_price"}}}}} -->
 *   <p></p>
 *   <!-- /wp:paragraph -->
 *
 * @package VoltaCatalog
 */

namespace VoltaCatalog;

defined( 'ABSPATH' ) || exit;

final class Bindings {

	public static function init(): void {
		add_action( 'init', array( __CLASS__, 'register' ) );
	}

	public static function register(): void {
		if ( ! function_exists( 'register_block_bindings_source' ) ) {
			return; // WordPress < 6.5
		}
		register_block_bindings_source( 'volta/spec', array(
			'label'              => __( 'Ficha del modelo Volta', 'volta-catalog' ),
			'get_value_callback' => array( __CLASS__, 'value' ),
			'uses_context'       => array( 'postId', 'postType' ),
		) );
	}

	/**
	 * @param array     $args     Argumentos del binding (key, prefix).
	 * @param \WP_Block $block    Bloque que se está pintando.
	 */
	public static function value( array $args, $block ): ?string {
		$post_id = $block->context['postId'] ?? get_the_ID();
		$key     = $args['key'] ?? '';
		if ( ! $post_id || Model_CPT::POST_TYPE !== get_post_type( $post_id ) ) {
			return null;
		}
		if ( 'volta_type' === $key ) {
			$terms = get_the_terms( $post_id, Model_CPT::TAXONOMY );
			return $terms && ! is_wp_error( $terms ) ? esc_html( $terms[0]->name ) : '';
		}
		if ( ! isset( Model_CPT::FIELDS[ $key ] ) ) {
			return null;
		}
		$value = Model_CPT::formatted( (int) $post_id, $key );
		return esc_html( ( $args['prefix'] ?? '' ) . $value );
	}
}
