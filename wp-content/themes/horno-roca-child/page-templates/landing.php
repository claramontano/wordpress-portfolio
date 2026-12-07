<?php
/**
 * Template Name: Landing Horno Roca
 * Template Post Type: page
 *
 * Plantilla de página propia: héroe a ancho completo con el estado de apertura
 * y, debajo, el contenido que el cliente edita con el editor de bloques.
 *
 * @package HornoRoca
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<div <?php generate_do_attr( 'content' ); ?>>
	<main <?php generate_do_attr( 'main' ); ?>>
		<?php do_action( 'generate_before_main_content' ); ?>

		<?php $horno_hero = horno_hero_image_url(); ?>
		<section class="horno-hero<?php echo $horno_hero ? ' has-photo' : ''; ?>"<?php echo $horno_hero ? ' style="--horno-hero-img:url(' . esc_url( $horno_hero ) . ')"' : ''; ?>>
			<div class="horno-hero__inner">
				<?php echo do_shortcode( '[horno_abierto]' ); ?>
				<h1 class="horno-hero__title"><?php esc_html_e( 'Pan de verdad, cada mañana desde 1962', 'horno-roca' ); ?></h1>
				<p class="horno-hero__lead"><?php esc_html_e( 'Masa madre, harinas ecológicas y 24 horas de fermentación. En el corazón de Malasaña.', 'horno-roca' ); ?></p>
				<p class="horno-hero__actions">
					<a class="button" href="#encargos"><?php esc_html_e( 'Hacer un encargo', 'horno-roca' ); ?></a>
					<a class="horno-link" href="#horario"><?php esc_html_e( 'Ver horario', 'horno-roca' ); ?></a>
				</p>
			</div>
		</section>

		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'horno-landing' ); ?>>
				<div class="inside-article">
					<div class="entry-content">
						<?php the_content(); ?>
					</div>
				</div>
			</article>
			<?php
		endwhile;

		do_action( 'generate_after_main_content' );
		?>
	</main>
</div>
<?php
do_action( 'generate_after_primary_content_area' );
get_footer();
