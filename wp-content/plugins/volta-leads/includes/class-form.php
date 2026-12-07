<?php
/**
 * Shortcode [volta_lead_form]. Funciona sin JS (admin-post) y con JS (REST, sin recargar).
 *
 * @package VoltaLeads
 */

namespace VoltaLeads;

defined( 'ABSPATH' ) || exit;

final class Form {

	public static function init(): void {
		add_shortcode( 'volta_lead_form', array( __CLASS__, 'render' ) );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'register_assets' ) );
		add_action( 'admin_post_nopriv_volta_lead', array( __CLASS__, 'handle_post' ) );
		add_action( 'admin_post_volta_lead', array( __CLASS__, 'handle_post' ) );
	}

	public static function register_assets(): void {
		$url = plugin_dir_url( FILE ) . 'assets/';
		wp_register_style( 'volta-leads', $url . 'form.css', array(), VERSION );
		wp_register_script( 'volta-leads', $url . 'form.js', array(), VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );
		wp_localize_script( 'volta-leads', 'VoltaLeads', array(
			'endpoint' => esc_url_raw( rest_url( 'volta/v1/leads' ) ),
			'nonce'    => wp_create_nonce( 'wp_rest' ),
			'success'  => __( '¡Listo! Te llamamos en menos de 24 h.', 'volta-leads' ),
			'error'    => __( 'Algo ha fallado. Revisa los datos e inténtalo de nuevo.', 'volta-leads' ),
		) );
	}

	public static function render(): string {
		// Solo se cargan CSS y JS en las páginas que usan el formulario.
		wp_enqueue_style( 'volta-leads' );
		wp_enqueue_script( 'volta-leads' );

		$notice = '';
		// phpcs:ignore WordPress.Security.NonceVerification -- solo lectura de un flag de estado tras redirección.
		$state = isset( $_GET['volta_lead'] ) ? sanitize_key( $_GET['volta_lead'] ) : '';
		if ( 'ok' === $state ) {
			$notice = '<p class="volta-form__notice is-success" role="status">' . esc_html__( '¡Listo! Te llamamos en menos de 24 h.', 'volta-leads' ) . '</p>';
		} elseif ( 'error' === $state ) {
			$notice = '<p class="volta-form__notice is-error" role="alert">' . esc_html__( 'Algo ha fallado. Revisa los datos e inténtalo de nuevo.', 'volta-leads' ) . '</p>';
		}

		ob_start();
		?>
		<form class="volta-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" novalidate>
			<?php echo $notice; // phpcs:ignore WordPress.Security.EscapeOutput -- ya escapado arriba. ?>
			<input type="hidden" name="action" value="volta_lead">
			<?php wp_nonce_field( 'volta_lead_form', 'volta_nonce' ); ?>
			<div class="volta-form__hp" aria-hidden="true">
				<label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
			</div>
			<div class="volta-form__row">
				<label class="volta-form__field">
					<span><?php esc_html_e( 'Nombre', 'volta-leads' ); ?></span>
					<input type="text" name="name" required minlength="2" autocomplete="name">
				</label>
				<label class="volta-form__field">
					<span><?php esc_html_e( 'Teléfono', 'volta-leads' ); ?></span>
					<input type="tel" name="phone" required autocomplete="tel" inputmode="tel">
				</label>
			</div>
			<label class="volta-form__field">
				<span><?php esc_html_e( 'Email', 'volta-leads' ); ?></span>
				<input type="email" name="email" required autocomplete="email">
			</label>
			<fieldset class="volta-form__models">
				<legend><?php esc_html_e( '¿Qué modelo quieres probar?', 'volta-leads' ); ?></legend>
				<?php foreach ( Lead_CPT::MODELS as $key => $label ) : ?>
					<label class="volta-form__chip">
						<input type="radio" name="model" value="<?php echo esc_attr( $key ); ?>" required <?php checked( 'pro', $key ); ?>>
						<span><?php echo esc_html( $label ); ?></span>
					</label>
				<?php endforeach; ?>
			</fieldset>
			<button type="submit" class="volta-form__submit wp-element-button"><?php esc_html_e( 'Quiero probarla', 'volta-leads' ); ?></button>
			<p class="volta-form__live" aria-live="polite"></p>
			<p class="volta-form__legal"><?php esc_html_e( 'Usaremos tus datos solo para gestionar la prueba. Sin spam.', 'volta-leads' ); ?></p>
		</form>
		<?php
		return (string) ob_get_clean();
	}

	/** Envío clásico sin JavaScript. */
	public static function handle_post(): void {
		$back = wp_get_referer() ?: home_url( '/' );
		$back = remove_query_arg( 'volta_lead', $back );

		if ( ! isset( $_POST['volta_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['volta_nonce'] ), 'volta_lead_form' ) ) {
			wp_safe_redirect( add_query_arg( 'volta_lead', 'error', $back ) . '#prueba' );
			exit;
		}

		$result = Lead_Service::create( wp_unslash( $_POST ), Lead_Service::client_ip() );
		$state  = is_wp_error( $result ) ? 'error' : 'ok';
		wp_safe_redirect( add_query_arg( 'volta_lead', $state, $back ) . '#prueba' );
		exit;
	}
}
