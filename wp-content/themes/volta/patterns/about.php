<?php
/**
 * Title: Sobre nosotros
 * Slug: volta/about
 * Categories: volta, about
 * Description: Página de empresa: historia con foto, valores con icono y equipo.
 */

$volta_values = array(
	array( 'bike', __( 'Diseño propio', 'volta' ), __( 'Cada cuadro se diseña y se prueba en Madrid antes de fabricarse.', 'volta' ) ),
	array( 'recycle', __( 'Baterías con segunda vida', 'volta' ), __( 'Recogemos tus baterías viejas y les damos un segundo uso como almacenamiento solar.', 'volta' ) ),
	array( 'users', __( 'Servicio cercano', 'volta' ), __( 'Mecánicos de verdad al teléfono y revisiones a domicilio.', 'volta' ) ),
);
$volta_team = array(
	array( 'MR', 'Marta Rojas', __( 'Fundadora y diseño', 'volta' ) ),
	array( 'DA', 'David Alonso', __( 'Ingeniería y baterías', 'volta' ) ),
	array( 'SC', 'Sara Cano', __( 'Taller y atención', 'volta' ) ),
);
?>
<!-- wp:group {"align":"full","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull"><!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:paragraph {"fontSize":"large"} -->
<p class="has-large-font-size"><?php esc_html_e( 'Volta nació en 2019 en un pequeño taller de Arganzuela con una idea sencilla: que moverse por la ciudad sin coche fuera la opción más cómoda.', 'volta' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"muted"} -->
<p class="has-muted-color has-text-color"><?php esc_html_e( 'Hoy somos doce personas entre diseño, taller y atención al cliente. Seguimos montando y revisando cada bici en Madrid.', 'volta' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:html -->
<figure class="volta-photo"><?php echo volta_photo( 'about', 'large', __( 'Bicicleta aparcada junto a un banco', 'volta' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></figure>
<!-- /wp:html --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:columns {"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide" style="margin-top:var(--wp--preset--spacing--60);margin-bottom:var(--wp--preset--spacing--60)">
<?php foreach ( $volta_values as $volta_value ) : ?>
<!-- wp:column -->
<div class="wp-block-column"><!-- wp:html -->
<span class="volta-icon-box"><?php echo volta_icon( $volta_value[0] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
<!-- /wp:html -->

<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html( $volta_value[1] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"muted"} -->
<p class="has-muted-color has-text-color"><?php echo esc_html( $volta_value[2] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->
<?php endforeach; ?>
</div>
<!-- /wp:columns -->

<!-- wp:heading {"textAlign":"center","fontSize":"x-large"} -->
<h2 class="wp-block-heading has-text-align-center has-x-large-font-size"><?php esc_html_e( 'El equipo', 'volta' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:columns {"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide" style="margin-top:var(--wp--preset--spacing--40);margin-bottom:var(--wp--preset--spacing--60)">
<?php foreach ( $volta_team as $volta_person ) : ?>
<!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"align":"center","className":"volta-avatar"} -->
<p class="has-text-align-center volta-avatar"><?php echo esc_html( $volta_person[0] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center","level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-text-align-center has-large-font-size"><?php echo esc_html( $volta_person[1] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","textColor":"muted"} -->
<p class="has-text-align-center has-muted-color has-text-color"><?php echo esc_html( $volta_person[2] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->
<?php endforeach; ?>
</div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
