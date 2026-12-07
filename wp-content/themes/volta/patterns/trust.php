<?php
/**
 * Title: Franja de ventajas
 * Slug: volta/trust
 * Categories: volta
 * Description: Cuatro ventajas de compra con icono.
 */

$volta_items = array(
	array( 'truck', __( 'Envío gratis en España', 'volta' ) ),
	array( 'shield-check', __( '2 años de garantía', 'volta' ) ),
	array( 'credit-card', __( 'Financiación sin intereses', 'volta' ) ),
	array( 'wrench', __( 'Revisiones a domicilio', 'volta' ) ),
);
?>
<!-- wp:group {"align":"full","className":"volta-trust","style":{"spacing":{"padding":{"top":"1.25rem","bottom":"1.25rem"}}},"backgroundColor":"accent","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull volta-trust has-accent-background-color has-background" style="padding-top:1.25rem;padding-bottom:1.25rem"><!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide">
<?php foreach ( $volta_items as $volta_item ) : ?>
<!-- wp:html -->
<p><?php echo volta_icon( $volta_item[0] ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php echo esc_html( $volta_item[1] ); ?></p>
<!-- /wp:html -->
<?php endforeach; ?>
</div>
<!-- /wp:group --></div>
<!-- /wp:group -->
