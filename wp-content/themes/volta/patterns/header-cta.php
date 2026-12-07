<?php
/**
 * Title: Botón de la cabecera
 * Slug: volta/header-cta
 * Categories: volta
 * Inserter: no
 * Description: Botón "Prueba gratis" de la cabecera. Es un patrón PHP para que la URL salga de home_url() y funcione en cualquier dominio.
 */
?>
<!-- wp:buttons {"className":"volta-header-cta"} -->
<div class="wp-block-buttons volta-header-cta"><!-- wp:button {"style":{"spacing":{"padding":{"top":"0.55rem","bottom":"0.55rem","left":"1.2rem","right":"1.2rem"}}},"fontSize":"small"} -->
<div class="wp-block-button has-custom-font-size has-small-font-size"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/#prueba' ) ); ?>" style="padding-top:0.55rem;padding-right:1.2rem;padding-bottom:0.55rem;padding-left:1.2rem"><?php esc_html_e( 'Prueba gratis', 'volta' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
