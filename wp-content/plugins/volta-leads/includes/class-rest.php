<?php
/**
 * Endpoint REST: POST /wp-json/volta/v1/leads
 *
 * @package VoltaLeads
 */

namespace VoltaLeads;

defined( 'ABSPATH' ) || exit;

final class Rest {

	public static function init(): void {
		add_action( 'rest_api_init', array( __CLASS__, 'routes' ) );
	}

	public static function routes(): void {
		register_rest_route( 'volta/v1', '/leads', array(
			'methods'             => \WP_REST_Server::CREATABLE,
			'callback'            => array( __CLASS__, 'create' ),
			// Público a propósito (formulario de visitantes); se protege con nonce, honeypot y límite por IP.
			'permission_callback' => '__return_true',
			'args'                => array(
				'name'    => array( 'type' => 'string', 'required' => true ),
				'email'   => array( 'type' => 'string', 'required' => true ),
				'phone'   => array( 'type' => 'string', 'required' => true ),
				'model'   => array( 'type' => 'string', 'required' => true, 'enum' => array_keys( Lead_CPT::MODELS ) ),
				'website' => array( 'type' => 'string' ),
			),
		) );
	}

	public static function create( \WP_REST_Request $request ) {
		$nonce = $request->get_header( 'X-WP-Nonce' );
		if ( ! $nonce || ! wp_verify_nonce( $nonce, 'wp_rest' ) ) {
			return new \WP_Error( 'volta_bad_nonce', __( 'Sesión caducada. Recarga la página.', 'volta-leads' ), array( 'status' => 403 ) );
		}

		$result = Lead_Service::create( $request->get_params(), Lead_Service::client_ip() );
		if ( is_wp_error( $result ) ) {
			return $result;
		}
		return new \WP_REST_Response( array( 'id' => $result, 'ok' => true ), 201 );
	}
}
