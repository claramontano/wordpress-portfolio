<?php
/**
 * Title: Columnas del pie
 * Slug: volta/footer-links
 * Categories: volta, footer
 * Inserter: no
 */

$volta_archive = post_type_exists( 'volta_model' ) ? get_post_type_archive_link( 'volta_model' ) : home_url( '/modelos/' );
$volta_cols    = array(
	__( 'Tienda', 'volta' )   => array( __( 'Modelos', 'volta' ) => $volta_archive, __( 'Prueba gratis', 'volta' ) => home_url( '/#prueba' ) ),
	__( 'Volta', 'volta' )    => array( __( 'Sobre nosotros', 'volta' ) => home_url( '/sobre-nosotros/' ), __( 'Blog', 'volta' ) => home_url( '/blog/' ) ),
	__( 'Ayuda', 'volta' )    => array( __( 'Contacto', 'volta' ) => home_url( '/contacto/' ), __( 'Privacidad', 'volta' ) => get_privacy_policy_url() ?: home_url( '/privacidad/' ) ),
);
?>
<!-- wp:columns {"align":"wide"} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"40%"} -->
<div class="wp-block-column" style="flex-basis:40%"><!-- wp:paragraph {"fontSize":"large"} -->
<p class="has-large-font-size"><?php esc_html_e( 'Tienda y taller en C/ de Méndez Álvaro, 56, Madrid. De lunes a sábado, de 10 a 20 h.', 'volta' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->
<?php foreach ( $volta_cols as $volta_title => $volta_links ) : ?>
<!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"volta-kicker"} -->
<p class="volta-kicker"><?php echo esc_html( $volta_title ); ?></p>
<!-- /wp:paragraph -->
<?php foreach ( $volta_links as $volta_label => $volta_url ) : ?>
<!-- wp:paragraph -->
<p><a href="<?php echo esc_url( $volta_url ); ?>"><?php echo esc_html( $volta_label ); ?></a></p>
<!-- /wp:paragraph -->
<?php endforeach; ?></div>
<!-- /wp:column -->
<?php endforeach; ?></div>
<!-- /wp:columns -->
