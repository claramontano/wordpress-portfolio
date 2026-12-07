<?php
/**
 * Title: Acciones de la ficha de modelo
 * Slug: volta/model-actions
 * Categories: volta
 * Inserter: no
 * Description: Botones de la ficha de modelo, con URLs generadas en PHP.
 */

$volta_archive = post_type_exists( 'volta_model' ) ? get_post_type_archive_link( 'volta_model' ) : home_url( '/modelos/' );
?>
<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--40)"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contacto/' ) ); ?>"><?php esc_html_e( 'Reservar prueba', 'volta' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-volta-outline"} -->
<div class="wp-block-button is-style-volta-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $volta_archive ); ?>"><?php esc_html_e( '← Todos los modelos', 'volta' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
