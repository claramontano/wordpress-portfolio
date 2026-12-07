<?php
/**
 * Title: Casos de clientes
 * Slug: volta/cases
 * Categories: volta, featured
 * Description: Tres casos de empresas que usan Volta, con ciudad, resultado y foto.
 */

$volta_cases = array(
	array( 'about', 'Madrid', __( 'Mensajería Rápida', 'volta' ), '-38 %', __( 'en costes de reparto tras cambiar 12 furgonetas por Volta Cargo.', 'volta' ) ),
	array( 'features', 'Valencia', __( 'Coworking La Fábrica', 'volta' ), '20 bicis', __( 'compartidas para sus 150 socios, con reserva desde el móvil.', 'volta' ) ),
	array( 'cta', 'Sevilla', __( 'Estudio Norte Arquitectos', 'volta' ), '3.200 km', __( 'al mes recorridos por la plantilla en sus desplazamientos de trabajo.', 'volta' ) ),
);
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:paragraph {"align":"wide","className":"volta-kicker"} -->
<p class="alignwide volta-kicker"><?php esc_html_e( 'Proyectos reales', 'volta' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"align":"wide","fontSize":"x-large"} -->
<h2 class="wp-block-heading alignwide has-x-large-font-size"><?php esc_html_e( 'Empresas que ya se mueven en', 'volta' ); ?> <span class="volta-mark">Volta</span></h2>
<!-- /wp:heading -->

<!-- wp:columns {"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns alignwide" style="margin-top:var(--wp--preset--spacing--40)">
<?php foreach ( $volta_cases as $volta_case ) : ?>
<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"volta-card volta-case","style":{"spacing":{"padding":{"top":"1rem","bottom":"1.5rem","left":"1rem","right":"1rem"},"blockGap":"0.6rem"},"dimensions":{"minHeight":"100%"}},"layout":{"type":"default"}} -->
<div class="wp-block-group volta-card volta-case" style="min-height:100%;padding-top:1rem;padding-right:1rem;padding-bottom:1.5rem;padding-left:1rem"><!-- wp:html -->
<figure class="volta-photo"><?php echo volta_photo( $volta_case[0], 'medium_large', $volta_case[2] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></figure>
<!-- /wp:html -->

<!-- wp:group {"style":{"spacing":{"padding":{"left":"0.5rem","right":"0.5rem"},"blockGap":"0.4rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group" style="padding-right:0.5rem;padding-left:0.5rem"><!-- wp:html -->
<p class="volta-case__city"><?php echo volta_icon( 'map-pin' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php echo esc_html( $volta_case[1] ); ?></p>
<!-- /wp:html -->

<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html( $volta_case[2] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"volta-case__result"} -->
<p class="volta-case__result"><?php echo esc_html( $volta_case[3] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"muted"} -->
<p class="has-muted-color has-text-color"><?php echo esc_html( $volta_case[4] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->
<?php endforeach; ?>
</div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
