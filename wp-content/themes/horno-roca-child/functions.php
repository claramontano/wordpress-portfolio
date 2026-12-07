<?php
/**
 * Horno Roca: tema hijo de GeneratePress.
 *
 * Regla de oro del tema hijo: no tocar nunca el padre. Todo se hace con hooks, filtros
 * y plantillas propias, así el padre se puede actualizar sin perder cambios.
 *
 * @package HornoRoca
 */

defined( 'ABSPATH' ) || exit;

define( 'HORNO_VERSION', wp_get_theme()->get( 'Version' ) );
define( 'HORNO_DIR', get_stylesheet_directory() );
define( 'HORNO_URI', get_stylesheet_directory_uri() );

require_once HORNO_DIR . '/inc/customizer.php';
require_once HORNO_DIR . '/inc/helpers.php';
require_once HORNO_DIR . '/inc/shortcodes.php';

/**
 * CSS de componentes. Va con dependencia del CSS principal de GeneratePress
 * para que se cargue después y no haga falta subir especificidad.
 */
add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'horno-roca', HORNO_URI . '/assets/horno.css', array( 'generate-style' ), HORNO_VERSION );
}, 20 );

/**
 * Hook del padre: aviso configurable bajo la cabecera (texto y activación desde el Customizer).
 */
add_action( 'generate_after_header', function () {
	if ( ! get_theme_mod( 'horno_notice_enabled', true ) ) {
		return;
	}
	$text = get_theme_mod( 'horno_notice_text', __( 'Encargos para Navidad abiertos hasta el 20 de diciembre', 'horno-roca' ) );
	$link = get_theme_mod( 'horno_notice_link', '' );
	?>
	<div class="horno-notice" role="region" aria-label="<?php esc_attr_e( 'Aviso', 'horno-roca' ); ?>">
		<div class="grid-container">
			<?php if ( $link ) : ?>
				<a href="<?php echo esc_url( $link ); ?>"><?php echo esc_html( $text ); ?> →</a>
			<?php else : ?>
				<?php echo esc_html( $text ); ?>
			<?php endif; ?>
		</div>
	</div>
	<?php
} );

/**
 * Hook del padre: botón de llamada en la cabecera, junto al menú.
 */
add_action( 'generate_menu_bar_items', function () {
	$phone = get_theme_mod( 'horno_phone', '+34 910 000 111' );
	printf(
		'<a class="horno-call" href="tel:%s">%s<span>%s</span></a>',
		esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ),
		horno_icon( 'phone' ), // phpcs:ignore WordPress.Security.EscapeOutput
		esc_html__( 'Llámanos', 'horno-roca' )
	);
} );

/**
 * Filtro del padre: texto de copyright del pie.
 */
add_filter( 'generate_copyright', function () {
	return sprintf(
		'© %1$s Horno Roca · %2$s · <a href="%3$s">%4$s</a>',
		esc_html( wp_date( 'Y' ) ),
		esc_html__( 'Pan de masa madre desde 1962', 'horno-roca' ),
		esc_url( get_privacy_policy_url() ?: home_url( '/' ) ),
		esc_html__( 'Privacidad', 'horno-roca' )
	);
} );

/**
 * Filtro del padre: sin barra lateral en páginas y en la plantilla "Landing".
 */
add_filter( 'generate_sidebar_layout', function ( $layout ) {
	if ( is_page() || is_page_template( 'page-templates/landing.php' ) ) {
		return 'no-sidebar';
	}
	return $layout;
} );

/**
 * Filtro del padre: quitar el título de página en la plantilla Landing (el héroe ya lo lleva).
 */
add_filter( 'generate_show_title', function ( $show ) {
	return is_page_template( 'page-templates/landing.php' ) ? false : $show;
} );

/**
 * Datos estructurados de negocio local (SEO local, típico en webs de agencia).
 */
add_action( 'wp_head', function () {
	if ( ! is_front_page() ) {
		return;
	}
	$schema = array(
		'@context'                  => 'https://schema.org',
		'@type'                     => 'Bakery',
		'name'                      => 'Horno Roca',
		'url'                       => home_url( '/' ),
		'telephone'                 => get_theme_mod( 'horno_phone', '+34 910 000 111' ),
		'address'                   => array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => 'C/ del Espíritu Santo, 18',
			'addressLocality' => 'Madrid',
			'postalCode'      => '28004',
			'addressCountry'  => 'ES',
		),
		'openingHoursSpecification' => horno_opening_hours_schema(),
	);
	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
} );

require_once HORNO_DIR . '/inc/demo-cli.php';
