<?php
/**
 * Envía cada lead a Google Sheets (webhook de Apps Script) y avisa por email.
 * Si el webhook falla, reintenta con WP-Cron (backoff: 5, 15 y 60 min).
 *
 * @package VoltaLeads
 */

namespace VoltaLeads;

defined( 'ABSPATH' ) || exit;

final class Webhook {

	const RETRY_HOOK  = 'volta_leads_retry_webhook';
	const MAX_RETRIES = 3;
	const BACKOFF     = array( 5, 15, 60 ); // minutos

	public static function init(): void {
		add_action( 'volta_lead_created', array( __CLASS__, 'on_lead_created' ), 10, 2 );
		add_action( 'volta_lead_created', array( __CLASS__, 'notify_email' ), 20, 2 );
		add_action( self::RETRY_HOOK, array( __CLASS__, 'send' ), 10, 2 );
	}

	public static function on_lead_created( int $post_id, array $data ): void {
		self::send( $post_id, 0 );
	}

	/**
	 * Envía un lead al webhook. Público para poder relanzarlo desde WP-CLI.
	 */
	public static function send( int $post_id, int $attempt = 0 ): bool {
		$settings = Settings::get();
		if ( empty( $settings['webhook_url'] ) ) {
			return false;
		}

		$payload = array(
			'secret'  => $settings['webhook_secret'],
			'id'      => $post_id,
			'date'    => get_post_time( 'c', true, $post_id ),
			'name'    => get_the_title( $post_id ),
			'email'   => get_post_meta( $post_id, '_volta_email', true ),
			'phone'   => get_post_meta( $post_id, '_volta_phone', true ),
			'model'   => get_post_meta( $post_id, '_volta_model', true ),
			'site'    => home_url(),
		);

		$response = wp_remote_post( $settings['webhook_url'], array(
			'timeout' => 8,
			'headers' => array( 'Content-Type' => 'application/json' ),
			'body'    => wp_json_encode( $payload ),
		) );

		$code = is_wp_error( $response ) ? 0 : (int) wp_remote_retrieve_response_code( $response );
		// Apps Script responde 302 → 200 en el redirect; WordPress lo sigue por defecto.
		if ( $code >= 200 && $code < 300 ) {
			update_post_meta( $post_id, '_volta_synced', true );
			return true;
		}

		$reason = is_wp_error( $response ) ? $response->get_error_message() : 'HTTP ' . $code;
		self::log( sprintf( 'Lead %d: fallo en webhook (%s), intento %d', $post_id, $reason, $attempt + 1 ) );

		if ( $attempt < self::MAX_RETRIES ) {
			wp_schedule_single_event(
				time() + self::BACKOFF[ $attempt ] * MINUTE_IN_SECONDS,
				self::RETRY_HOOK,
				array( $post_id, $attempt + 1 )
			);
		}
		return false;
	}

	public static function notify_email( int $post_id, array $data ): void {
		$to = Settings::get()['notify_email'];
		if ( ! is_email( $to ) ) {
			return;
		}
		$models = Lead_CPT::MODELS;
		wp_mail(
			$to,
			sprintf( '[Volta] Nuevo lead: %s (%s)', $data['name'], $models[ $data['model'] ] ?? $data['model'] ),
			sprintf(
				"Nombre: %s\nEmail: %s\nTeléfono: %s\nModelo: %s\n\nVer en el panel: %s",
				$data['name'],
				$data['email'],
				$data['phone'],
				$models[ $data['model'] ] ?? $data['model'],
				admin_url( 'post.php?post=' . $post_id . '&action=edit' )
			)
		);
	}

	private static function log( string $message ): void {
		if ( defined( 'WP_DEBUG_LOG' ) && WP_DEBUG_LOG ) {
			error_log( '[volta-leads] ' . $message ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions
		}
	}
}
