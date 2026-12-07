<?php
/**
 * Title: Hero Volta
 * Slug: volta/hero
 * Categories: volta, banner
 * Description: Cabecera principal sobre verde oscuro: titular grande, dos botones y foto con bloque amarillo desplazado.
 */

$volta_archive = post_type_exists( 'volta_model' ) ? get_post_type_archive_link( 'volta_model' ) : home_url( '/modelos/' );
?>
<!-- wp:group {"align":"full","backgroundColor":"brand-dark","textColor":"base","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-base-color has-brand-dark-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"52%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:52%"><!-- wp:paragraph {"className":"volta-kicker"} -->
<p class="volta-kicker"><?php esc_html_e( 'Bicicletas eléctricas · Hechas en Madrid', 'volta' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"fontSize":"huge"} -->
<h1 class="wp-block-heading has-huge-font-size"><?php esc_html_e( 'La ciudad se mueve mejor en', 'volta' ); ?> <span class="volta-mark"><?php esc_html_e( 'Volta', 'volta' ); ?></span></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"color":{"text":"#C9D8D1"}},"fontSize":"large"} -->
<p class="has-text-color has-large-font-size" style="color:#C9D8D1"><?php esc_html_e( 'Hasta 120 km de autonomía, revisiones a domicilio y dos años de garantía. Pruébala gratis antes de decidir.', 'volta' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--40)"><!-- wp:button {"className":"is-style-volta-accent"} -->
<div class="wp-block-button is-style-volta-accent"><a class="wp-block-button__link wp-element-button" href="#prueba"><?php esc_html_e( 'Reservar prueba gratis', 'volta' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-volta-outline"} -->
<div class="wp-block-button is-style-volta-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $volta_archive ); ?>"><?php esc_html_e( 'Ver modelos', 'volta' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:html -->
<p class="volta-proof"><span class="volta-stars" aria-hidden="true">★★★★★</span><span><?php esc_html_e( '4,8/5 en tienda · más de 4.000 ciclistas', 'volta' ); ?></span></p>
<!-- /wp:html --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"48%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:48%"><!-- wp:html -->
<figure class="volta-photo volta-photo--hero volta-photo--offset"><span class="volta-sticker"><span><?php esc_html_e( 'Prueba gratis', 'volta' ); ?><strong>30'</strong></span></span><?php echo volta_photo( 'hero', 'large', __( 'Persona cruzando la calle en bicicleta', 'volta' ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- generado por wp_get_attachment_image. ?></figure>
<!-- /wp:html --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
