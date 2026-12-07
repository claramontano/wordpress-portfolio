<?php
/**
 * Ajustes > Volta Leads (Settings API).
 *
 * @package VoltaLeads
 */

namespace VoltaLeads;

defined( 'ABSPATH' ) || exit;

final class Settings {

	const OPTION = 'volta_leads_settings';

	public static function defaults(): array {
		return array(
			'webhook_url'    => '',
			'webhook_secret' => wp_generate_password( 24, false ),
			'notify_email'   => get_option( 'admin_email' ),
		);
	}

	public static function get(): array {
		return wp_parse_args( (array) get_option( self::OPTION, array() ), self::defaults() );
	}

	public static function init(): void {
		add_action( 'admin_menu', array( __CLASS__, 'menu' ) );
		add_action( 'admin_init', array( __CLASS__, 'register' ) );
	}

	public static function menu(): void {
		add_submenu_page(
			'edit.php?post_type=' . Lead_CPT::POST_TYPE,
			__( 'Ajustes de Volta Leads', 'volta-leads' ),
			__( 'Ajustes', 'volta-leads' ),
			'manage_options',
			'volta-leads-settings',
			array( __CLASS__, 'render' )
		);
	}

	public static function register(): void {
		register_setting( 'volta_leads', self::OPTION, array( 'sanitize_callback' => array( __CLASS__, 'sanitize' ) ) );

		add_settings_section( 'volta_sheets', __( 'Google Sheets', 'volta-leads' ), function () {
			echo '<p>' . esc_html__( 'Pega la URL de la aplicación web de Apps Script (docs/apps-script.gs) y usa el mismo secreto en el script.', 'volta-leads' ) . '</p>';
		}, 'volta-leads-settings' );

		self::field( 'webhook_url', __( 'URL del webhook', 'volta-leads' ), 'url', 'volta_sheets' );
		self::field( 'webhook_secret', __( 'Secreto compartido', 'volta-leads' ), 'text', 'volta_sheets' );

		add_settings_section( 'volta_notify', __( 'Avisos', 'volta-leads' ), '__return_null', 'volta-leads-settings' );
		self::field( 'notify_email', __( 'Email de aviso', 'volta-leads' ), 'email', 'volta_notify' );
	}

	private static function field( string $key, string $label, string $type, string $section ): void {
		add_settings_field( $key, $label, function () use ( $key, $type ) {
			printf(
				'<input type="%1$s" class="regular-text" name="%2$s[%3$s]" value="%4$s">',
				esc_attr( $type ),
				esc_attr( self::OPTION ),
				esc_attr( $key ),
				esc_attr( self::get()[ $key ] )
			);
		}, 'volta-leads-settings', $section );
	}

	public static function sanitize( $input ): array {
		$input = (array) $input;
		$url   = esc_url_raw( $input['webhook_url'] ?? '' );
		if ( $url && ! str_starts_with( $url, 'https://' ) ) {
			add_settings_error( self::OPTION, 'https', __( 'El webhook debe usar HTTPS.', 'volta-leads' ) );
			$url = '';
		}
		return array(
			'webhook_url'    => $url,
			'webhook_secret' => sanitize_text_field( $input['webhook_secret'] ?? '' ),
			'notify_email'   => sanitize_email( $input['notify_email'] ?? '' ),
		);
	}

	public static function render(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		?>
		<div class="wrap">
			<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
			<form action="options.php" method="post">
				<?php
				settings_fields( 'volta_leads' );
				do_settings_sections( 'volta-leads-settings' );
				submit_button();
				?>
			</form>
		</div>
		<?php
	}
}
