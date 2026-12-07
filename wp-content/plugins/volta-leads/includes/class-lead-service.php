<?php
/**
 * Lógica de negocio: validar y guardar un lead. La usan el formulario sin JS, la API REST y WP-CLI.
 *
 * @package VoltaLeads
 */

namespace VoltaLeads;

defined( 'ABSPATH' ) || exit;

final class Lead_Service {

	/** Máximo de envíos por IP y hora (anti-spam básico). */
	const RATE_LIMIT = 5;

	/**
	 * Valida, sanea y crea el lead.
	 *
	 * @param array  $raw Datos sin sanear (name, email, phone, model, website = honeypot).
	 * @param string $ip  IP del cliente, para el límite de envíos.
	 * @return int|\WP_Error ID del lead o error.
	 */
	public static function create( array $raw, string $ip = '' ) {
		// Honeypot: los bots rellenan el campo oculto "website".
		if ( ! empty( $raw['website'] ) ) {
			return new \WP_Error( 'volta_spam', __( 'Envío rechazado.', 'volta-leads' ), array( 'status' => 400 ) );
		}

		if ( $ip && ! self::within_rate_limit( $ip ) ) {
			return new \WP_Error( 'volta_rate_limited', __( 'Demasiados envíos. Inténtalo en un rato.', 'volta-leads' ), array( 'status' => 429 ) );
		}

		$data = array(
			'name'  => sanitize_text_field( $raw['name'] ?? '' ),
			'email' => sanitize_email( $raw['email'] ?? '' ),
			'phone' => preg_replace( '/[^0-9+ ]/', '', (string) ( $raw['phone'] ?? '' ) ),
			'model' => sanitize_key( $raw['model'] ?? '' ),
		);

		$errors = new \WP_Error();
		if ( mb_strlen( $data['name'] ) < 2 ) {
			$errors->add( 'name', __( 'Escribe tu nombre.', 'volta-leads' ) );
		}
		if ( ! is_email( $data['email'] ) ) {
			$errors->add( 'email', __( 'El email no parece válido.', 'volta-leads' ) );
		}
		if ( strlen( preg_replace( '/\D/', '', $data['phone'] ) ) < 9 ) {
			$errors->add( 'phone', __( 'El teléfono debe tener al menos 9 cifras.', 'volta-leads' ) );
		}
		if ( ! isset( Lead_CPT::MODELS[ $data['model'] ] ) ) {
			$errors->add( 'model', __( 'Elige un modelo.', 'volta-leads' ) );
		}
		if ( $errors->has_errors() ) {
			$errors->add_data( array( 'status' => 422 ) );
			return $errors;
		}

		/**
		 * Permite modificar los datos antes de guardar (p. ej. añadir UTM desde otro plugin).
		 *
		 * @param array $data Datos saneados.
		 */
		$data = apply_filters( 'volta_lead_data', $data );

		$post_id = wp_insert_post( array(
			'post_type'   => Lead_CPT::POST_TYPE,
			'post_status' => 'publish',
			'post_title'  => $data['name'],
			'meta_input'  => array(
				'_volta_email'  => $data['email'],
				'_volta_phone'  => $data['phone'],
				'_volta_model'  => $data['model'],
				'_volta_status' => 'new',
				'_volta_synced' => false,
			),
		), true );

		if ( is_wp_error( $post_id ) ) {
			return $post_id;
		}

		/**
		 * Se dispara tras guardar un lead. Webhook y avisos por email se enganchan aquí.
		 *
		 * @param int   $post_id ID del lead.
		 * @param array $data    Datos guardados.
		 */
		do_action( 'volta_lead_created', $post_id, $data );

		return $post_id;
	}

	private static function within_rate_limit( string $ip ): bool {
		$key   = 'volta_rl_' . md5( $ip . wp_salt() ); // No se guarda la IP en claro.
		$count = (int) get_transient( $key );
		if ( $count >= self::RATE_LIMIT ) {
			return false;
		}
		set_transient( $key, $count + 1, HOUR_IN_SECONDS );
		return true;
	}

	public static function client_ip(): string {
		$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
		return filter_var( $ip, FILTER_VALIDATE_IP ) ? $ip : '';
	}
}
