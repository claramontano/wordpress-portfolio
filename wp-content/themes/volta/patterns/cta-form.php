<?php
/**
 * Title: Formulario de prueba
 * Slug: volta/cta-form
 * Categories: volta, call-to-action
 * Description: Foto y formulario del plugin Volta Leads.
 */
?>
<!-- wp:group {"anchor":"prueba","align":"full","backgroundColor":"brand-soft","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<div id="prueba" class="wp-block-group alignfull has-brand-soft-background-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"45%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:45%"><!-- wp:html -->
<figure class="volta-photo volta-photo--offset"><?php echo volta_photo( 'cta', 'large', __( 'Mujer en bicicleta por la ciudad', 'volta' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></figure>
<!-- /wp:html --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"55%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:55%"><!-- wp:paragraph {"className":"volta-kicker"} -->
<p class="volta-kicker"><?php esc_html_e( 'Prueba gratuita', 'volta' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"fontSize":"x-large"} -->
<h2 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'Pruébala', 'volta' ); ?> <span class="volta-mark"><?php esc_html_e( '30 minutos', 'volta' ); ?></span> <?php esc_html_e( 'antes de decidir', 'volta' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"muted"} -->
<p class="has-muted-color has-text-color"><?php esc_html_e( 'Déjanos tus datos y te llamamos para elegir día y tienda. Sin compromiso.', 'volta' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:shortcode -->
[volta_lead_form]
<!-- /wp:shortcode --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
