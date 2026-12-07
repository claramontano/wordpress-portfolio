<?php
/**
 * Tipo de contenido "Modelo", taxonomía "Tipo" y campos personalizados con caja en el editor.
 *
 * @package VoltaCatalog
 */

namespace VoltaCatalog;

defined( 'ABSPATH' ) || exit;

final class Model_CPT {

	const POST_TYPE = 'volta_model';
	const TAXONOMY  = 'volta_type';

	/** Campos: clave => [etiqueta, tipo, unidad]. */
	const FIELDS = array(
		'volta_price'  => array( 'Precio', 'number', '€' ),
		'volta_range'  => array( 'Autonomía', 'integer', 'km' ),
		'volta_weight' => array( 'Peso', 'number', 'kg' ),
		'volta_badge'  => array( 'Etiqueta destacada', 'string', '' ),
	);

	public static function init(): void {
		add_action( 'init', array( __CLASS__, 'register' ) );
		add_action( 'add_meta_boxes', array( __CLASS__, 'meta_box' ) );
		add_action( 'save_post_' . self::POST_TYPE, array( __CLASS__, 'save' ) );
		add_filter( 'manage_' . self::POST_TYPE . '_posts_columns', array( __CLASS__, 'columns' ) );
		add_action( 'manage_' . self::POST_TYPE . '_posts_custom_column', array( __CLASS__, 'column_content' ), 10, 2 );
		add_action( 'pre_get_posts', array( __CLASS__, 'archive_query' ) );
	}

	public static function register(): void {
		register_post_type( self::POST_TYPE, array(
			'labels'        => array(
				'name'          => __( 'Modelos', 'volta-catalog' ),
				'singular_name' => __( 'Modelo', 'volta-catalog' ),
				'add_new_item'  => __( 'Añadir modelo', 'volta-catalog' ),
				'edit_item'     => __( 'Editar modelo', 'volta-catalog' ),
				'all_items'     => __( 'Todos los modelos', 'volta-catalog' ),
			),
			'public'        => true,
			'has_archive'   => 'modelos',
			'rewrite'       => array( 'slug' => 'modelos', 'with_front' => false ),
			'show_in_rest'  => true,
			'menu_icon'     => 'dashicons-performance',
			'menu_position' => 20,
			'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'custom-fields', 'page-attributes' ),
		) );

		register_taxonomy( self::TAXONOMY, self::POST_TYPE, array(
			'labels'            => array(
				'name'          => __( 'Tipos', 'volta-catalog' ),
				'singular_name' => __( 'Tipo', 'volta-catalog' ),
			),
			'hierarchical'      => true,
			'show_in_rest'      => true,
			'show_admin_column' => true,
			'rewrite'           => array( 'slug' => 'tipo' ),
		) );

		foreach ( self::FIELDS as $key => $field ) {
			register_post_meta( self::POST_TYPE, $key, array(
				'type'              => $field[1],
				'single'            => true,
				'show_in_rest'      => true, // Editable desde el editor de bloques y la API.
				'sanitize_callback' => 'string' === $field[1] ? 'sanitize_text_field' : null,
				'auth_callback'     => fn() => current_user_can( 'edit_posts' ),
			) );
		}
	}

	/** Valor formateado de un campo, listo para mostrar (1.490 €, 80 km…). */
	public static function formatted( int $post_id, string $key ): string {
		$value = get_post_meta( $post_id, $key, true );
		if ( '' === $value || null === $value ) {
			return '';
		}
		$unit = self::FIELDS[ $key ][2];
		if ( 'volta_price' === $key ) {
			return number_format_i18n( (float) $value ) . ' ' . $unit;
		}
		if ( is_numeric( $value ) ) {
			return number_format_i18n( (float) $value, floor( (float) $value ) == $value ? 0 : 1 ) . ' ' . $unit;
		}
		return (string) $value;
	}

	public static function meta_box(): void {
		add_meta_box( 'volta_model_specs', __( 'Ficha técnica', 'volta-catalog' ), array( __CLASS__, 'render_meta_box' ), self::POST_TYPE, 'side' );
	}

	public static function render_meta_box( \WP_Post $post ): void {
		wp_nonce_field( 'volta_model_save', 'volta_model_nonce' );
		foreach ( self::FIELDS as $key => $field ) {
			printf(
				'<p><label for="%1$s"><strong>%2$s</strong>%3$s</label><br><input class="widefat" id="%1$s" name="%1$s" type="%4$s" step="any" value="%5$s"></p>',
				esc_attr( $key ),
				esc_html( $field[0] ),
				$field[2] ? ' (' . esc_html( $field[2] ) . ')' : '',
				'string' === $field[1] ? 'text' : 'number',
				esc_attr( get_post_meta( $post->ID, $key, true ) )
			);
		}
	}

	public static function save( int $post_id ): void {
		if ( ! isset( $_POST['volta_model_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['volta_model_nonce'] ), 'volta_model_save' ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		foreach ( self::FIELDS as $key => $field ) {
			if ( ! isset( $_POST[ $key ] ) ) {
				continue;
			}
			$raw   = sanitize_text_field( wp_unslash( $_POST[ $key ] ) );
			$value = match ( $field[1] ) {
				'integer' => absint( $raw ),
				'number'  => (float) str_replace( ',', '.', $raw ),
				default   => $raw,
			};
			'' === $raw ? delete_post_meta( $post_id, $key ) : update_post_meta( $post_id, $key, $value );
		}
	}

	public static function columns( array $columns ): array {
		$date = $columns['date'];
		unset( $columns['date'] );
		$columns['volta_price'] = __( 'Precio', 'volta-catalog' );
		$columns['volta_range'] = __( 'Autonomía', 'volta-catalog' );
		$columns['date']        = $date;
		return $columns;
	}

	public static function column_content( string $column, int $post_id ): void {
		if ( isset( self::FIELDS[ $column ] ) ) {
			echo esc_html( self::formatted( $post_id, $column ) ?: '—' );
		}
	}

	/** En el archivo /modelos/ se muestran todos, en el orden del menú. */
	public static function archive_query( \WP_Query $query ): void {
		if ( ! is_admin() && $query->is_main_query() && $query->is_post_type_archive( self::POST_TYPE ) ) {
			$query->set( 'posts_per_page', -1 );
			$query->set( 'orderby', array( 'menu_order' => 'ASC', 'title' => 'ASC' ) );
		}
	}
}
