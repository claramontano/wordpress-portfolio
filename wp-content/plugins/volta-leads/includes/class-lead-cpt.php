<?php
/**
 * Tipo de contenido "Lead" con metadatos, estados y columnas de administración.
 *
 * @package VoltaLeads
 */

namespace VoltaLeads;

defined( 'ABSPATH' ) || exit;

final class Lead_CPT {

	const POST_TYPE = 'volta_lead';

	/** Modelos válidos (clave => etiqueta). */
	const MODELS = array(
		'urban' => 'Volta Urban',
		'pro'   => 'Volta Pro',
		'cargo' => 'Volta Cargo',
	);

	/** Estados de seguimiento comercial (clave => etiqueta). */
	const STATUSES = array(
		'new'       => 'Nuevo',
		'contacted' => 'Contactado',
		'booked'    => 'Prueba reservada',
		'won'       => 'Venta',
		'lost'      => 'Descartado',
	);

	public static function init(): void {
		add_action( 'init', array( __CLASS__, 'register' ) );
		add_filter( 'manage_' . self::POST_TYPE . '_posts_columns', array( __CLASS__, 'columns' ) );
		add_action( 'manage_' . self::POST_TYPE . '_posts_custom_column', array( __CLASS__, 'column_content' ), 10, 2 );
		add_filter( 'manage_edit-' . self::POST_TYPE . '_sortable_columns', array( __CLASS__, 'sortable' ) );
		add_action( 'restrict_manage_posts', array( __CLASS__, 'status_filter' ) );
		add_action( 'pre_get_posts', array( __CLASS__, 'apply_filters_to_query' ) );
		add_action( 'add_meta_boxes', array( __CLASS__, 'meta_box' ) );
		add_action( 'save_post_' . self::POST_TYPE, array( __CLASS__, 'save_meta_box' ), 10, 2 );
	}

	public static function register(): void {
		register_post_type( self::POST_TYPE, array(
			'labels'          => array(
				'name'          => __( 'Leads', 'volta-leads' ),
				'singular_name' => __( 'Lead', 'volta-leads' ),
				'menu_name'     => __( 'Leads Volta', 'volta-leads' ),
				'all_items'     => __( 'Todos los leads', 'volta-leads' ),
				'edit_item'     => __( 'Editar lead', 'volta-leads' ),
				'search_items'  => __( 'Buscar leads', 'volta-leads' ),
				'not_found'     => __( 'Aún no hay leads.', 'volta-leads' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_rest'    => false, // Datos personales: no se exponen en la API pública.
			'menu_icon'       => 'dashicons-superhero',
			'menu_position'   => 25,
			'supports'        => array( 'title' ),
			'capability_type' => 'post',
			'map_meta_cap'    => true,
			'capabilities'    => array( 'create_posts' => 'do_not_allow' ), // Solo entran por el formulario.
		) );

		$meta = array(
			'_volta_email'  => 'string',
			'_volta_phone'  => 'string',
			'_volta_model'  => 'string',
			'_volta_status' => 'string',
			'_volta_synced' => 'boolean',
		);
		foreach ( $meta as $key => $type ) {
			register_post_meta( self::POST_TYPE, $key, array(
				'type'          => $type,
				'single'        => true,
				'show_in_rest'  => false,
				'auth_callback' => fn() => current_user_can( 'edit_posts' ),
			) );
		}
	}

	public static function columns( array $columns ): array {
		return array(
			'cb'           => $columns['cb'],
			'title'        => __( 'Nombre', 'volta-leads' ),
			'volta_email'  => __( 'Email', 'volta-leads' ),
			'volta_phone'  => __( 'Teléfono', 'volta-leads' ),
			'volta_model'  => __( 'Modelo', 'volta-leads' ),
			'volta_status' => __( 'Estado', 'volta-leads' ),
			'volta_synced' => __( 'Sheets', 'volta-leads' ),
			'date'         => __( 'Fecha', 'volta-leads' ),
		);
	}

	public static function column_content( string $column, int $post_id ): void {
		switch ( $column ) {
			case 'volta_email':
				$email = get_post_meta( $post_id, '_volta_email', true );
				printf( '<a href="mailto:%1$s">%1$s</a>', esc_attr( $email ) );
				break;
			case 'volta_phone':
				echo esc_html( get_post_meta( $post_id, '_volta_phone', true ) );
				break;
			case 'volta_model':
				$model = get_post_meta( $post_id, '_volta_model', true );
				echo esc_html( self::MODELS[ $model ] ?? '—' );
				break;
			case 'volta_status':
				$status = get_post_meta( $post_id, '_volta_status', true ) ?: 'new';
				$colors = array( 'new' => '#7B5CFF', 'contacted' => '#2271b1', 'booked' => '#dba617', 'won' => '#00a32a', 'lost' => '#8c8f94' );
				printf(
					'<span style="display:inline-block;padding:2px 10px;border-radius:999px;color:#fff;background:%s">%s</span>',
					esc_attr( $colors[ $status ] ?? '#8c8f94' ),
					esc_html( self::STATUSES[ $status ] ?? $status )
				);
				break;
			case 'volta_synced':
				echo get_post_meta( $post_id, '_volta_synced', true ) ? '✅' : '⏳';
				break;
		}
	}

	public static function sortable( array $columns ): array {
		$columns['volta_model']  = 'volta_model';
		$columns['volta_status'] = 'volta_status';
		return $columns;
	}

	/** Desplegable de filtro por estado en el listado. */
	public static function status_filter( string $post_type ): void {
		if ( self::POST_TYPE !== $post_type ) {
			return;
		}
		$current = isset( $_GET['volta_status'] ) ? sanitize_key( wp_unslash( $_GET['volta_status'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		echo '<select name="volta_status"><option value="">' . esc_html__( 'Todos los estados', 'volta-leads' ) . '</option>';
		foreach ( self::STATUSES as $key => $label ) {
			printf( '<option value="%s"%s>%s</option>', esc_attr( $key ), selected( $current, $key, false ), esc_html( $label ) );
		}
		echo '</select>';
	}

	public static function apply_filters_to_query( \WP_Query $query ): void {
		if ( ! is_admin() || ! $query->is_main_query() || self::POST_TYPE !== $query->get( 'post_type' ) ) {
			return;
		}
		// phpcs:disable WordPress.Security.NonceVerification
		if ( ! empty( $_GET['volta_status'] ) ) {
			$query->set( 'meta_query', array( array( 'key' => '_volta_status', 'value' => sanitize_key( wp_unslash( $_GET['volta_status'] ) ) ) ) );
		}
		// phpcs:enable
		$orderby = $query->get( 'orderby' );
		if ( in_array( $orderby, array( 'volta_model', 'volta_status' ), true ) ) {
			$query->set( 'meta_key', '_' . $orderby );
			$query->set( 'orderby', 'meta_value' );
		}
	}

	public static function meta_box(): void {
		add_meta_box( 'volta_lead_details', __( 'Datos del lead', 'volta-leads' ), array( __CLASS__, 'render_meta_box' ), self::POST_TYPE, 'normal', 'high' );
	}

	public static function render_meta_box( \WP_Post $post ): void {
		wp_nonce_field( 'volta_lead_save', 'volta_lead_nonce' );
		$status = get_post_meta( $post->ID, '_volta_status', true ) ?: 'new';
		?>
		<table class="form-table">
			<tr><th><?php esc_html_e( 'Email', 'volta-leads' ); ?></th><td><?php echo esc_html( get_post_meta( $post->ID, '_volta_email', true ) ); ?></td></tr>
			<tr><th><?php esc_html_e( 'Teléfono', 'volta-leads' ); ?></th><td><?php echo esc_html( get_post_meta( $post->ID, '_volta_phone', true ) ); ?></td></tr>
			<tr><th><?php esc_html_e( 'Modelo', 'volta-leads' ); ?></th><td><?php echo esc_html( self::MODELS[ get_post_meta( $post->ID, '_volta_model', true ) ] ?? '—' ); ?></td></tr>
			<tr><th><label for="volta_status"><?php esc_html_e( 'Estado', 'volta-leads' ); ?></label></th><td>
				<select name="volta_status" id="volta_status">
					<?php foreach ( self::STATUSES as $key => $label ) : ?>
						<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $status, $key ); ?>><?php echo esc_html( $label ); ?></option>
					<?php endforeach; ?>
				</select>
			</td></tr>
		</table>
		<?php
	}

	public static function save_meta_box( int $post_id, \WP_Post $post ): void {
		if ( ! isset( $_POST['volta_lead_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['volta_lead_nonce'] ), 'volta_lead_save' ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		$status = isset( $_POST['volta_status'] ) ? sanitize_key( wp_unslash( $_POST['volta_status'] ) ) : '';
		if ( isset( self::STATUSES[ $status ] ) ) {
			update_post_meta( $post_id, '_volta_status', $status );
		}
	}
}
