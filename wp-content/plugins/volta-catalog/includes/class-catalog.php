<?php
/**
 * Shortcode [volta_catalog] con filtro por tipo y orden por precio sin recargar la página.
 *
 * Cómo funciona:
 * - El servidor pinta el catálogo completo (sirve sin JS y es bueno para SEO), respetando ?tipo= y ?orden=.
 * - Con JS, cada clic pide las tarjetas a /wp-json/volta/v1/catalog y actualiza la URL con history.pushState,
 *   así el filtro se puede compartir y el botón "atrás" funciona.
 * - El HTML de las tarjetas sale siempre de render_cards(): no hay plantillas duplicadas en JS.
 *
 * @package VoltaCatalog
 */

namespace VoltaCatalog;

defined( 'ABSPATH' ) || exit;

final class Catalog {

	const SORTS = array(
		'destacados'  => 'Destacados',
		'precio-asc'  => 'Precio: de menor a mayor',
		'precio-desc' => 'Precio: de mayor a menor',
		'autonomia'   => 'Más autonomía',
	);

	public static function init(): void {
		add_shortcode( 'volta_catalog', array( __CLASS__, 'shortcode' ) );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'assets' ) );
		add_action( 'rest_api_init', array( __CLASS__, 'routes' ) );
		// Invalida la caché del catálogo cuando cambia un modelo o un tipo.
		add_action( 'save_post_' . Model_CPT::POST_TYPE, array( __CLASS__, 'flush_cache' ) );
		add_action( 'edited_' . Model_CPT::TAXONOMY, array( __CLASS__, 'flush_cache' ) );
	}

	public static function assets(): void {
		$url = plugin_dir_url( FILE ) . 'assets/';
		wp_register_style( 'volta-catalog', $url . 'catalog.css', array(), VERSION );
		wp_register_script( 'volta-catalog', $url . 'catalog.js', array(), VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );
		wp_localize_script( 'volta-catalog', 'VoltaCatalog', array(
			'endpoint' => esc_url_raw( rest_url( 'volta/v1/catalog' ) ),
			'error'    => __( 'No se ha podido cargar el catálogo. Recarga la página.', 'volta-catalog' ),
		) );
	}

	public static function routes(): void {
		register_rest_route( 'volta/v1', '/catalog', array(
			'methods'             => \WP_REST_Server::READABLE,
			'callback'            => array( __CLASS__, 'rest' ),
			'permission_callback' => '__return_true', // Contenido público.
			'args'                => array(
				// Ojo: la API REST pasa 3 argumentos al sanitize_callback y sanitize_title() usaría el 2.º
				// (la petición) como valor por defecto cuando el tipo llega vacío ("Todas"). Por eso va envuelto.
				'tipo'  => array( 'type' => 'string', 'default' => '', 'sanitize_callback' => fn( $value ) => sanitize_title( (string) $value ) ),
				'orden' => array( 'type' => 'string', 'default' => 'destacados', 'enum' => array_keys( self::SORTS ) ),
			),
		) );
	}

	public static function rest( \WP_REST_Request $request ): \WP_REST_Response {
		$ids = self::query( (string) $request['tipo'], (string) $request['orden'] );
		return new \WP_REST_Response( array(
			'count' => count( $ids ),
			'html'  => self::render_cards( $ids ),
		) );
	}

	/**
	 * IDs de modelos filtrados y ordenados, cacheados en un transient por combinación.
	 */
	public static function query( string $type = '', string $sort = 'destacados' ): array {
		$sort      = isset( self::SORTS[ $sort ] ) ? $sort : 'destacados';
		$cache_key = 'volta_cat_' . md5( $type . '|' . $sort . '|' . get_option( 'volta_catalog_cache_v', 1 ) );
		$cached    = get_transient( $cache_key );
		if ( is_array( $cached ) ) {
			return $cached;
		}

		$args = array(
			'post_type'      => Model_CPT::POST_TYPE,
			'post_status'    => 'publish',
			'posts_per_page' => 50,
			'fields'         => 'ids',
			'no_found_rows'  => true,
		);
		if ( $type ) {
			$args['tax_query'] = array( array( 'taxonomy' => Model_CPT::TAXONOMY, 'field' => 'slug', 'terms' => $type ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
		}
		switch ( $sort ) {
			case 'precio-asc':
			case 'precio-desc':
				$args['meta_key'] = 'volta_price'; // phpcs:ignore WordPress.DB.SlowDBQuery
				$args['orderby']  = 'meta_value_num';
				$args['order']    = 'precio-asc' === $sort ? 'ASC' : 'DESC';
				break;
			case 'autonomia':
				$args['meta_key'] = 'volta_range'; // phpcs:ignore WordPress.DB.SlowDBQuery
				$args['orderby']  = 'meta_value_num';
				$args['order']    = 'DESC';
				break;
			default:
				$args['orderby'] = array( 'menu_order' => 'ASC', 'title' => 'ASC' );
		}

		$ids = get_posts( $args );
		set_transient( $cache_key, $ids, HOUR_IN_SECONDS );
		return $ids;
	}

	/** Cambiar la versión invalida todas las combinaciones cacheadas de golpe. */
	public static function flush_cache(): void {
		update_option( 'volta_catalog_cache_v', time(), false );
	}

	public static function render_cards( array $ids ): string {
		if ( ! $ids ) {
			return '<p class="volta-catalog__empty">' . esc_html__( 'No hay modelos de este tipo por ahora.', 'volta-catalog' ) . '</p>';
		}
		ob_start();
		foreach ( $ids as $id ) {
			$terms = get_the_terms( $id, Model_CPT::TAXONOMY );
			$type  = $terms && ! is_wp_error( $terms ) ? $terms[0] : null;
			$badge = get_post_meta( $id, 'volta_badge', true );
			?>
			<article class="volta-model-card">
				<a class="volta-model-card__link" href="<?php echo esc_url( get_permalink( $id ) ); ?>">
					<div class="volta-model-card__media" aria-hidden="true">
						<?php if ( has_post_thumbnail( $id ) ) : ?>
							<?php echo get_the_post_thumbnail( $id, 'medium_large', array( 'loading' => 'lazy' ) ); ?>
						<?php else : ?>
							<?php echo self::bike_svg(); // phpcs:ignore WordPress.Security.EscapeOutput -- SVG estático. ?>
						<?php endif; ?>
						<?php if ( $badge ) : ?>
							<span class="volta-model-card__badge"><?php echo esc_html( $badge ); ?></span>
						<?php endif; ?>
					</div>
					<div class="volta-model-card__body">
						<?php if ( $type ) : ?>
							<p class="volta-model-card__type"><?php echo esc_html( $type->name ); ?></p>
						<?php endif; ?>
						<h3 class="volta-model-card__title"><?php echo esc_html( get_the_title( $id ) ); ?></h3>
						<ul class="volta-model-card__specs">
							<li><?php echo esc_html( Model_CPT::formatted( $id, 'volta_range' ) ); ?> <?php esc_html_e( 'de autonomía', 'volta-catalog' ); ?></li>
							<li><?php echo esc_html( Model_CPT::formatted( $id, 'volta_weight' ) ); ?></li>
						</ul>
						<p class="volta-model-card__price"><?php echo esc_html( Model_CPT::formatted( $id, 'volta_price' ) ); ?></p>
					</div>
				</a>
			</article>
			<?php
		}
		return (string) ob_get_clean();
	}

	public static function shortcode( $atts ): string {
		wp_enqueue_style( 'volta-catalog' );
		wp_enqueue_script( 'volta-catalog' );

		$atts = shortcode_atts( array( 'filtros' => 'si' ), $atts, 'volta_catalog' );

		// phpcs:disable WordPress.Security.NonceVerification -- parámetros públicos de filtro, solo lectura.
		$current = isset( $_GET['tipo'] ) ? sanitize_title( wp_unslash( $_GET['tipo'] ) ) : '';
		$sort    = isset( $_GET['orden'] ) ? sanitize_key( wp_unslash( $_GET['orden'] ) ) : 'destacados';
		// phpcs:enable
		$ids   = self::query( $current, $sort );
		$terms = get_terms( array( 'taxonomy' => Model_CPT::TAXONOMY, 'hide_empty' => true ) );

		ob_start();
		?>
		<div class="volta-catalog" data-type="<?php echo esc_attr( $current ); ?>" data-sort="<?php echo esc_attr( $sort ); ?>">
			<?php if ( 'si' === $atts['filtros'] ) : ?>
			<form class="volta-catalog__toolbar" method="get" role="search" aria-label="<?php esc_attr_e( 'Filtrar modelos', 'volta-catalog' ); ?>">
				<div class="volta-catalog__filters" role="group" aria-label="<?php esc_attr_e( 'Tipo de bici', 'volta-catalog' ); ?>">
					<button type="submit" name="tipo" value="" class="volta-catalog__filter" aria-pressed="<?php echo '' === $current ? 'true' : 'false'; ?>"><?php esc_html_e( 'Todas', 'volta-catalog' ); ?></button>
					<?php foreach ( (array) $terms as $term ) : ?>
						<button type="submit" name="tipo" value="<?php echo esc_attr( $term->slug ); ?>" class="volta-catalog__filter" aria-pressed="<?php echo $current === $term->slug ? 'true' : 'false'; ?>"><?php echo esc_html( $term->name ); ?><span class="volta-catalog__n"><?php echo (int) $term->count; ?></span></button>
					<?php endforeach; ?>
				</div>
				<label class="volta-catalog__sort">
					<span class="screen-reader-text"><?php esc_html_e( 'Ordenar', 'volta-catalog' ); ?></span>
					<select name="orden">
						<?php foreach ( self::SORTS as $key => $label ) : ?>
							<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $sort, $key ); ?>><?php echo esc_html( $label ); ?></option>
						<?php endforeach; ?>
					</select>
				</label>
				<noscript><button type="submit"><?php esc_html_e( 'Aplicar', 'volta-catalog' ); ?></button></noscript>
			</form>
			<?php endif; ?>
			<p class="volta-catalog__status" aria-live="polite">
				<?php
				/* translators: %d: número de modelos */
				printf( esc_html( _n( '%d modelo', '%d modelos', count( $ids ), 'volta-catalog' ) ), count( $ids ) );
				?>
			</p>
			<div class="volta-catalog__grid"><?php echo self::render_cards( $ids ); // phpcs:ignore WordPress.Security.EscapeOutput -- escapado dentro. ?></div>
		</div>
		<?php
		return (string) ob_get_clean();
	}

	public static function bike_svg(): string {
		// Hueco neutro cuando el modelo aún no tiene foto destacada (icono "bike" de Lucide, ISC).
		return '<svg viewBox="0 0 24 24" width="56" height="56" fill="none" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round" role="presentation"><circle cx="18.5" cy="17.5" r="3.5"/><circle cx="5.5" cy="17.5" r="3.5"/><circle cx="15" cy="5" r="1"/><path d="M12 17.5V14l-3-3 4-3 2 3h2"/></svg>';
	}
}
