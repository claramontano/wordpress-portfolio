<?php
/**
 * Shortcodes del cliente:
 *   [horno_abierto]  → "Abierto ahora · cierra a las 20:30" calculado con la zona horaria de la web.
 *   [horno_horario]  → tabla de horario con el día de hoy resaltado.
 *
 * @package HornoRoca
 */

defined( 'ABSPATH' ) || exit;

/**
 * Horario semanal. Clave = día ISO (1 = lunes). Null = cerrado.
 * Filtrable para cambiarlo desde un plugin sin tocar el tema.
 */
function horno_hours(): array {
	return apply_filters( 'horno_hours', array(
		1 => array( '07:30', '20:30' ),
		2 => array( '07:30', '20:30' ),
		3 => array( '07:30', '20:30' ),
		4 => array( '07:30', '20:30' ),
		5 => array( '07:30', '20:30' ),
		6 => array( '08:00', '14:30' ),
		7 => null,
	) );
}

function horno_day_names(): array {
	return array( 1 => __( 'Lunes', 'horno-roca' ), __( 'Martes', 'horno-roca' ), __( 'Miércoles', 'horno-roca' ), __( 'Jueves', 'horno-roca' ), __( 'Viernes', 'horno-roca' ), __( 'Sábado', 'horno-roca' ), __( 'Domingo', 'horno-roca' ) );
}

/** Estado actual usando la zona horaria configurada en Ajustes > Generales. */
function horno_open_status( ?DateTimeImmutable $now = null ): array {
	$now   = $now ?? new DateTimeImmutable( 'now', wp_timezone() );
	$today = horno_hours()[ (int) $now->format( 'N' ) ] ?? null;
	$time  = $now->format( 'H:i' );

	if ( $today && $time >= $today[0] && $time < $today[1] ) {
		/* translators: %s: hora de cierre */
		return array( 'open' => true, 'label' => sprintf( __( 'Abierto ahora · cierra a las %s', 'horno-roca' ), $today[1] ) );
	}

	// Busca la próxima apertura (hoy más tarde o los próximos 7 días).
	for ( $i = 0; $i < 8; $i++ ) {
		$day   = $now->modify( "+$i day" );
		$hours = horno_hours()[ (int) $day->format( 'N' ) ] ?? null;
		if ( ! $hours || ( 0 === $i && $time >= $hours[0] ) ) {
			continue;
		}
		$when = 0 === $i ? __( 'hoy', 'horno-roca' ) : ( 1 === $i ? __( 'mañana', 'horno-roca' ) : mb_strtolower( horno_day_names()[ (int) $day->format( 'N' ) ] ) );
		/* translators: 1: día, 2: hora */
		return array( 'open' => false, 'label' => sprintf( __( 'Cerrado · abrimos %1$s a las %2$s', 'horno-roca' ), $when, $hours[0] ) );
	}
	return array( 'open' => false, 'label' => __( 'Cerrado', 'horno-roca' ) );
}

add_shortcode( 'horno_abierto', function () {
	$status = horno_open_status();
	return sprintf(
		'<span class="horno-status %s"><span class="horno-status__dot" aria-hidden="true"></span>%s</span>',
		$status['open'] ? 'is-open' : 'is-closed',
		esc_html( $status['label'] )
	);
} );

add_shortcode( 'horno_horario', function () {
	$today = (int) wp_date( 'N' );
	$out   = '<table class="horno-hours"><tbody>';
	foreach ( horno_hours() as $day => $hours ) {
		$out .= sprintf(
			'<tr%s><th scope="row">%s</th><td>%s</td></tr>',
			$day === $today ? ' class="is-today" aria-current="date"' : '',
			esc_html( horno_day_names()[ $day ] ),
			$hours ? esc_html( $hours[0] . ' – ' . $hours[1] ) : esc_html__( 'Cerrado', 'horno-roca' )
		);
	}
	return $out . '</tbody></table>';
} );

/** Horario en formato schema.org para los datos estructurados. */
function horno_opening_hours_schema(): array {
	$en  = array( 1 => 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday' );
	$out = array();
	foreach ( horno_hours() as $day => $hours ) {
		if ( $hours ) {
			$out[] = array( '@type' => 'OpeningHoursSpecification', 'dayOfWeek' => $en[ $day ], 'opens' => $hours[0], 'closes' => $hours[1] );
		}
	}
	return $out;
}
