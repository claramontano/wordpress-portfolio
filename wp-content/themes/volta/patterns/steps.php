<?php
/**
 * Title: Cómo funciona
 * Slug: volta/steps
 * Categories: volta
 * Description: Tres pasos numerados para reservar la prueba.
 */

$volta_steps = array(
	array( '01', __( 'Reserva tu prueba', 'volta' ), __( 'Elige modelo y déjanos tu teléfono. Te llamamos el mismo día.', 'volta' ) ),
	array( '02', __( 'Pruébala 30 minutos', 'volta' ), __( 'Por tu barrio, con tu ruta de siempre. Sin prisa y sin compromiso.', 'volta' ) ),
	array( '03', __( 'Llévatela a casa', 'volta' ), __( 'Con financiación sin intereses y la primera revisión incluida.', 'volta' ) ),
);
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:heading {"align":"wide","fontSize":"x-large"} -->
<h2 class="wp-block-heading alignwide has-x-large-font-size"><?php esc_html_e( 'Así de', 'volta' ); ?> <span class="volta-mark"><?php esc_html_e( 'fácil', 'volta' ); ?></span></h2>
<!-- /wp:heading -->

<!-- wp:columns {"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|40"},"blockGap":{"left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns alignwide" style="margin-top:var(--wp--preset--spacing--40)">
<?php foreach ( $volta_steps as $volta_step ) : ?>
<!-- wp:column {"className":"volta-step"} -->
<div class="wp-block-column volta-step"><!-- wp:paragraph {"className":"volta-step-n"} -->
<p class="volta-step-n"><?php echo esc_html( $volta_step[0] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html( $volta_step[1] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"muted"} -->
<p class="has-muted-color has-text-color"><?php echo esc_html( $volta_step[2] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->
<?php endforeach; ?>
</div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
