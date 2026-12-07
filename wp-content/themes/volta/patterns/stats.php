<?php
/**
 * Title: Cifras
 * Slug: volta/stats
 * Categories: volta
 * Description: Cuatro cifras grandes sobre verde oscuro.
 */

$volta_stats = array(
	array( '120 km', __( 'de autonomía máxima', 'volta' ) ),
	array( '3 h', __( 'para cargar la batería', 'volta' ) ),
	array( '+4.000', __( 'ciclistas en Madrid', 'volta' ) ),
	array( '4,8/5', __( 'valoración media en tienda', 'volta' ) ),
);
?>
<!-- wp:group {"align":"full","backgroundColor":"brand-dark","textColor":"base","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-base-color has-brand-dark-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:columns {"align":"wide"} -->
<div class="wp-block-columns alignwide">
<?php foreach ( $volta_stats as $volta_stat ) : ?>
<!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"volta-stat"} -->
<p class="volta-stat"><?php echo esc_html( $volta_stat[0] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"color":{"text":"#C9D8D1"}}} -->
<p class="has-text-color" style="color:#C9D8D1"><?php echo esc_html( $volta_stat[1] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->
<?php endforeach; ?>
</div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
