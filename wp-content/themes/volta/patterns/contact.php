<?php
/**
 * Title: Contacto
 * Slug: volta/contact
 * Categories: volta, call-to-action
 * Description: Datos de la tienda con iconos y formulario de prueba.
 */

$volta_info = array(
	array( 'map-pin', __( 'Tienda y taller', 'volta' ), 'C/ de Méndez Álvaro, 56 · 28045 Madrid' ),
	array( 'clock', __( 'Horario', 'volta' ), __( 'Lunes a sábado, de 10:00 a 20:00', 'volta' ) ),
	array( 'phone', __( 'Teléfono', 'volta' ), '+34 910 000 000' ),
	array( 'mail', __( 'Email', 'volta' ), 'hola@volta.example' ),
);
?>
<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"40%"} -->
<div class="wp-block-column" style="flex-basis:40%"><!-- wp:paragraph {"textColor":"muted","fontSize":"large"} -->
<p class="has-muted-color has-text-color has-large-font-size"><?php esc_html_e( 'Te respondemos en menos de 24 horas laborables.', 'volta' ); ?></p>
<!-- /wp:paragraph -->

<?php foreach ( $volta_info as $volta_item ) : ?>
<!-- wp:html -->
<div class="volta-contact-item"><span class="volta-icon-box"><?php echo volta_icon( $volta_item[0] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span><div><p><strong><?php echo esc_html( $volta_item[1] ); ?></strong></p><p><?php echo esc_html( $volta_item[2] ); ?></p></div></div>
<!-- /wp:html -->
<?php endforeach; ?></div>
<!-- /wp:column -->

<!-- wp:column {"width":"60%"} -->
<div class="wp-block-column" style="flex-basis:60%"><!-- wp:heading {"level":2,"fontSize":"x-large"} -->
<h2 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'Reserva tu prueba gratuita', 'volta' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:shortcode -->
[volta_lead_form]
<!-- /wp:shortcode --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
