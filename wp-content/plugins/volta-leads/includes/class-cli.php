<?php
/**
 * Comandos WP-CLI: wp volta leads <stats|export|resync|seed>
 *
 * @package VoltaLeads
 */

namespace VoltaLeads;

defined( 'ABSPATH' ) || exit;

final class CLI {

	/**
	 * Muestra estadísticas de los últimos 7 días.
	 *
	 * ## EXAMPLES
	 *     wp volta leads stats
	 */
	public function stats(): void {
		delete_transient( Dashboard::CACHE_KEY );
		$s    = Dashboard::stats();
		$rows = array();
		foreach ( $s['by_model'] as $key => $count ) {
			$rows[] = array( 'modelo' => Lead_CPT::MODELS[ $key ], 'leads' => $count );
		}
		\WP_CLI\Utils\format_items( 'table', $rows, array( 'modelo', 'leads' ) );
		\WP_CLI::log( sprintf( 'Total: %d · Pendientes de Sheets: %d', $s['total'], $s['pending'] ) );
	}

	/**
	 * Exporta todos los leads.
	 *
	 * ## OPTIONS
	 * [--format=<format>]
	 * : csv, json o table.
	 * ---
	 * default: csv
	 * ---
	 *
	 * ## EXAMPLES
	 *     wp volta leads export > leads.csv
	 */
	public function export( array $args, array $assoc ): void {
		$ids  = get_posts( array( 'post_type' => Lead_CPT::POST_TYPE, 'posts_per_page' => -1, 'fields' => 'ids' ) );
		$rows = array_map( fn( $id ) => array(
			'id'     => $id,
			'fecha'  => get_the_date( 'Y-m-d H:i', $id ),
			'nombre' => get_the_title( $id ),
			'email'  => get_post_meta( $id, '_volta_email', true ),
			'tel'    => get_post_meta( $id, '_volta_phone', true ),
			'modelo' => get_post_meta( $id, '_volta_model', true ),
			'estado' => get_post_meta( $id, '_volta_status', true ),
		), $ids );
		\WP_CLI\Utils\format_items( $assoc['format'] ?? 'csv', $rows, array( 'id', 'fecha', 'nombre', 'email', 'tel', 'modelo', 'estado' ) );
	}

	/**
	 * Reenvía a Google Sheets los leads que no se sincronizaron (p. ej. tras una caída del webhook).
	 *
	 * ## EXAMPLES
	 *     wp volta leads resync
	 */
	public function resync(): void {
		$ids = get_posts( array(
			'post_type'      => Lead_CPT::POST_TYPE,
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery
				'relation' => 'OR',
				array( 'key' => '_volta_synced', 'value' => '1', 'compare' => '!=' ),
				array( 'key' => '_volta_synced', 'compare' => 'NOT EXISTS' ),
			),
		) );
		if ( ! $ids ) {
			\WP_CLI::success( 'No hay leads pendientes.' );
			return;
		}
		$ok       = 0;
		$progress = \WP_CLI\Utils\make_progress_bar( 'Reenviando', count( $ids ) );
		foreach ( $ids as $id ) {
			$ok += Webhook::send( $id, Webhook::MAX_RETRIES ) ? 1 : 0; // Sin reprogramar reintentos.
			$progress->tick();
		}
		$progress->finish();
		$ok === count( $ids ) ? \WP_CLI::success( "$ok leads sincronizados." ) : \WP_CLI::warning( sprintf( '%d de %d sincronizados.', $ok, count( $ids ) ) );
	}

	/**
	 * Crea leads de ejemplo para demos y pruebas.
	 *
	 * ## OPTIONS
	 * [--count=<n>]
	 * : Número de leads.
	 * ---
	 * default: 12
	 * ---
	 */
	public function seed( array $args, array $assoc ): void {
		$names  = array( 'Laura Gil', 'Marcos Pérez', 'Nuria Martín', 'Jorge Sanz', 'Elena Ruiz', 'Pablo Serrano', 'Ana López', 'Iván Lago' );
		$models = array_keys( Lead_CPT::MODELS );
		$status = array_keys( Lead_CPT::STATUSES );
		$n      = absint( $assoc['count'] ?? 12 );
		for ( $i = 0; $i < $n; $i++ ) {
			$name = $names[ array_rand( $names ) ];
			$id   = wp_insert_post( array(
				'post_type'   => Lead_CPT::POST_TYPE,
				'post_status' => 'publish',
				'post_title'  => $name,
				'post_date'   => gmdate( 'Y-m-d H:i:s', time() - wp_rand( 0, 6 * DAY_IN_SECONDS ) ),
				'meta_input'  => array(
					'_volta_email'  => sanitize_title( $name ) . '@example.com',
					'_volta_phone'  => '+34 6' . wp_rand( 10000000, 99999999 ),
					'_volta_model'  => $models[ array_rand( $models ) ],
					'_volta_status' => $status[ array_rand( $status ) ],
					'_volta_synced' => (bool) wp_rand( 0, 4 ),
				),
			) );
		}
		delete_transient( Dashboard::CACHE_KEY );
		\WP_CLI::success( "$n leads de ejemplo creados." );
	}
}
