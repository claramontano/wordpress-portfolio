<?php
/**
 * Title: Modelos destacados
 * Slug: volta/models
 * Categories: volta, featured
 * Description: Tres tarjetas de producto con foto, precio y especificaciones.
 */

$volta_models = array(
	// [clave foto, nombre, precio, para quién, [km, kg]]
	array( 'model-urban', 'Volta Urban', '1.490 €', __( 'Para el trayecto diario', 'volta' ), array( '80 km', '17 kg' ) ),
	array( 'model-pro', 'Volta Pro', '2.190 €', __( 'La más vendida', 'volta' ), array( '120 km', '18 kg' ) ),
	array( 'model-cargo', 'Volta Cargo', '2.890 €', __( 'Para la compra o los peques', 'volta' ), array( '100 km', '28 kg' ) ),
);
$volta_archive = post_type_exists( 'volta_model' ) ? get_post_type_archive_link( 'volta_model' ) : home_url( '/modelos/' );

/** URL de la ficha del modelo (o del catálogo si todavía no existe). */
$volta_model_url = function ( string $name ) use ( $volta_archive ): string {
	$post = post_type_exists( 'volta_model' ) ? get_page_by_path( sanitize_title( $name ), OBJECT, 'volta_model' ) : null;
	return $post ? (string) get_permalink( $post ) : (string) $volta_archive;
};
?>
<!-- wp:group {"anchor":"modelos","align":"full","backgroundColor":"surface","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div id="modelos" class="wp-block-group alignfull has-surface-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:group {"align":"wide","layout":{"type":"flex","justifyContent":"space-between","verticalAlignment":"bottom","flexWrap":"wrap"}} -->
<div class="wp-block-group alignwide"><!-- wp:heading {"fontSize":"x-large"} -->
<h2 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'Nuestros', 'volta' ); ?> <span class="volta-mark"><?php esc_html_e( 'modelos', 'volta' ); ?></span></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><a href="<?php echo esc_url( $volta_archive ); ?>"><?php esc_html_e( 'Ver los 7 modelos →', 'volta' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:columns {"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns alignwide" style="margin-top:var(--wp--preset--spacing--40)">
<?php foreach ( $volta_models as $volta_model ) : ?>
<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"volta-card","style":{"spacing":{"padding":{"top":"1rem","bottom":"1.5rem","left":"1rem","right":"1rem"},"blockGap":"0.75rem"},"dimensions":{"minHeight":"100%"}},"layout":{"type":"default"}} -->
<div class="wp-block-group volta-card" style="min-height:100%;padding-top:1rem;padding-right:1rem;padding-bottom:1.5rem;padding-left:1rem"><!-- wp:html -->
<figure class="volta-photo"><?php echo volta_photo( $volta_model[0], 'medium_large', $volta_model[1] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></figure>
<!-- /wp:html -->

<!-- wp:group {"style":{"spacing":{"padding":{"left":"0.5rem","right":"0.5rem"},"blockGap":"0.5rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group" style="padding-right:0.5rem;padding-left:0.5rem"><?php if ( 'Volta Pro' === $volta_model[1] ) : ?>
<!-- wp:paragraph {"className":"volta-tag"} -->
<p class="volta-tag"><?php echo esc_html( $volta_model[3] ); ?></p>
<!-- /wp:paragraph -->
<?php else : ?>
<!-- wp:paragraph {"className":"volta-kicker"} -->
<p class="volta-kicker"><?php echo esc_html( $volta_model[3] ); ?></p>
<!-- /wp:paragraph -->
<?php endif; ?>

<!-- wp:heading {"level":3,"className":"volta-card__title","fontSize":"large"} -->
<h3 class="wp-block-heading volta-card__title has-large-font-size"><a href="<?php echo esc_url( $volta_model_url( $volta_model[1] ) ); ?>"><?php echo esc_html( $volta_model[1] ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:html -->
<ul class="volta-specs-list"><li><?php echo volta_icon( 'battery-charging' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php echo esc_html( $volta_model[4][0] . ' ' . __( 'de autonomía', 'volta' ) ); ?></li><li><?php echo volta_icon( 'weight' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php echo esc_html( $volta_model[4][1] ); ?></li></ul>
<!-- /wp:html -->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"1.35rem","fontWeight":"700"}},"textColor":"brand","fontFamily":"display"} -->
<p class="has-display-font-family has-brand-color has-text-color" style="font-size:1.35rem;font-weight:700"><?php echo esc_html( $volta_model[2] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->
<?php endforeach; ?>
</div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
