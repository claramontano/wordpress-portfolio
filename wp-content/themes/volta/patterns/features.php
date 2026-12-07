<?php
/**
 * Title: Ventajas
 * Slug: volta/features
 * Categories: volta, featured
 * Description: Foto a un lado y tres ventajas con icono al otro.
 */

$volta_features = array(
	array( 'battery-charging', __( 'Batería extraíble', 'volta' ), __( 'Súbela a casa o a la oficina y cárgala en cualquier enchufe en unas 3 horas.', 'volta' ) ),
	array( 'locate', __( 'Localizador GPS', 'volta' ), __( 'Consulta dónde está tu bici desde el móvil y recibe un aviso si alguien la mueve.', 'volta' ) ),
	array( 'wrench', __( 'Taller que viene a ti', 'volta' ), __( 'Revisiones gratuitas el primer año. Vamos a tu casa o a tu trabajo.', 'volta' ) ),
);
?>
<!-- wp:group {"anchor":"ventajas","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div id="ventajas" class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:html -->
<figure class="volta-photo volta-photo--offset"><?php echo volta_photo( 'features', 'large', __( 'Manillar de una bicicleta eléctrica', 'volta' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></figure>
<!-- /wp:html --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:paragraph {"className":"volta-kicker"} -->
<p class="volta-kicker"><?php esc_html_e( 'Por qué Volta', 'volta' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"fontSize":"x-large"} -->
<h2 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'Pensada para el', 'volta' ); ?> <span class="volta-mark"><?php esc_html_e( 'día a día', 'volta' ); ?></span><?php esc_html_e( ', no para el fin de semana', 'volta' ); ?></h2>
<!-- /wp:heading -->

<?php foreach ( $volta_features as $volta_feature ) : ?>
<!-- wp:group {"style":{"spacing":{"blockGap":"1rem","margin":{"top":"var:preset|spacing|40"}}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--40)"><!-- wp:html -->
<span class="volta-icon-box"><?php echo volta_icon( $volta_feature[0] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
<!-- /wp:html -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.25rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html( $volta_feature[1] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"muted"} -->
<p class="has-muted-color has-text-color"><?php echo esc_html( $volta_feature[2] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<?php endforeach; ?></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
