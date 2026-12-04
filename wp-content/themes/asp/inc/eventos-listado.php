<?php
/**
 * Datos de /eventos/ (rediseño del 4-12-2026): los próximos se leen como
 * una agenda por mes, cada evento con la misma línea de estado, y el
 * siguiente dice cuánto falta. Todo se calcula de las fechas y la ciudad
 * cargadas; nada se escribe a mano.
 *
 * @package asp
 */

defined( 'ABSPATH' ) || exit;

/** Hasta cuántos días antes se muestra «Faltan N días». Más lejos, el número no ayuda. */
const ASP_EVENTO_FALTAN_MAX = 90;

/** Días entre el fin de un evento y el inicio del siguiente para leerlos como un mismo viaje. */
const ASP_EVENTO_ENCADENADO_DIAS = 3;

/**
 * Días entre dos fechas Ymd (b − a), o null si alguna no es válida.
 *
 * @param string $a Fecha Ymd.
 * @param string $b Fecha Ymd.
 * @return int|null
 */
function asp_dias_entre( string $a, string $b ): ?int {
	$desde = DateTimeImmutable::createFromFormat( '!Ymd', $a );
	$hasta = DateTimeImmutable::createFromFormat( '!Ymd', $b );
	if ( ! $desde || ! $hasta ) {
		return null;
	}
	return (int) $desde->diff( $hasta )->format( '%r%a' );
}

/**
 * «Faltan 68 días» / «Empieza mañana». Vacío si ya empezó, si falta mucho
 * o si no hay fecha.
 *
 * @param int $post_id Evento.
 * @return string
 */
function asp_evento_faltan_texto( int $post_id ): string {
	if ( in_array( asp_evento_estado( $post_id ), [ 'en_curso', 'realizado' ], true ) ) {
		return '';
	}
	$dias = asp_dias_entre( current_time( 'Ymd' ), (string) get_post_meta( $post_id, 'evento_fecha_inicio', true ) );
	if ( null === $dias || $dias < 1 || $dias > ASP_EVENTO_FALTAN_MAX ) {
		return '';
	}
	if ( 1 === $dias ) {
		return __( 'Empieza mañana', 'asp' );
	}
	/* translators: %d: días que faltan para el evento */
	return sprintf( _n( 'Falta %d día', 'Faltan %d días', $dias, 'asp' ), $dias );
}

/**
 * Sede y ciudad en una línea: «Denton Bible Church · Denton, Estados Unidos».
 *
 * @param int $post_id Evento.
 * @return string
 */
function asp_evento_sede_y_lugar( int $post_id ): string {
	return implode(
		' · ',
		array_filter(
			[
				trim( (string) get_post_meta( $post_id, 'evento_sede_nombre', true ) ),
				implode( ', ', array_filter( [ asp_evento_ciudad( $post_id ), asp_evento_pais( $post_id ) ] ) ),
			]
		)
	);
}

/**
 * Próximos agrupados por mes de inicio, en orden.
 *
 * @param WP_Post[] $eventos Próximos, ya ordenados por fecha.
 * @return array<int, array{id:string,mes:string,anio:int,eventos:WP_Post[]}>
 */
function asp_eventos_por_mes( array $eventos ): array {
	$meses = [];
	foreach ( $eventos as $evento ) {
		$partes = asp_fecha_partes( (string) get_post_meta( $evento->ID, 'evento_fecha_inicio', true ) );
		if ( ! $partes ) {
			continue;
		}
		$clave = sprintf( '%04d-%02d', $partes['anio'], $partes['mes'] );
		if ( ! isset( $meses[ $clave ] ) ) {
			$nombre          = asp_nombre_mes( $partes['mes'] );
			$meses[ $clave ] = [
				'id'      => 'mes-' . $clave,
				'mes'     => mb_strtoupper( mb_substr( $nombre, 0, 1 ) ) . mb_substr( $nombre, 1 ),
				'anio'    => $partes['anio'],
				'eventos' => [],
			];
		}
		$meses[ $clave ]['eventos'][] = $evento;
	}
	return array_values( $meses );
}

/**
 * Notas de eventos encadenados: si uno empieza en la misma ciudad pocos días
 * después de que termina el anterior, se dice, para quien arma el viaje.
 *
 * @param WP_Post[] $eventos Próximos, en orden (incluido el destacado).
 * @return array<int, string> ID del evento => nota.
 */
function asp_eventos_encadenados( array $eventos ): array {
	$notas    = [];
	$anterior = null;
	foreach ( $eventos as $evento ) {
		if ( $anterior ) {
			$ciudad = asp_evento_ciudad( $evento->ID );
			$dias   = asp_dias_entre(
				(string) get_post_meta( $anterior->ID, 'evento_fecha_fin', true ),
				(string) get_post_meta( $evento->ID, 'evento_fecha_inicio', true )
			);
			if ( '' !== $ciudad && asp_evento_ciudad( $anterior->ID ) === $ciudad && null !== $dias && $dias >= 0 && $dias <= ASP_EVENTO_ENCADENADO_DIAS ) {
				/* translators: %s: título del evento anterior */
				$notas[ $evento->ID ] = sprintf( __( 'A continuación de «%s», en la misma ciudad', 'asp' ), get_the_title( $anterior->ID ) );
			}
		}
		$anterior = $evento;
	}
	return $notas;
}

/**
 * Agenda del evento para el menú «Guardar en el calendario», o null si no
 * corresponde (sin fechas, o ya realizado).
 *
 * @param int $post_id Evento.
 * @return array{google:string,ics:string}|null
 */
function asp_evento_agenda_links( int $post_id ): ?array {
	if ( ! asp_evento_agendable( $post_id ) ) {
		return null;
	}
	return [
		'google' => asp_evento_url_google_calendar( $post_id ),
		'ics'    => asp_evento_url_ics( $post_id ),
	];
}

/**
 * Agenda que se ofrece en la línea de estado de /eventos/: solo con la
 * fecha reservada (sin inscripción abierta todavía), que es cuando
 * «Guardar en el calendario» es lo único que se puede hacer.
 *
 * @param int $post_id Evento.
 * @return array{google:string,ics:string}|null
 */
function asp_evento_agenda_ofrecida( int $post_id ): ?array {
	if ( 'reserva' !== asp_evento_estado( $post_id ) || asp_evento_tiene_boton( $post_id ) ) {
		return null;
	}
	return asp_evento_agenda_links( $post_id );
}

/**
 * Oradores para el cartel y el destacado de /eventos/: hasta tres con su
 * foto (o iniciales) y los nombres en una línea, «y N más» si hay más.
 * Vacío si el evento no tiene oradores: el bloque no aparece.
 *
 * @param int $post_id Evento.
 * @param int $max     Cuántas caras y nombres mostrar.
 * @return array{caras:string[],nombres:string}|null
 */
function asp_evento_oradores_mini( int $post_id, int $max = 3 ): ?array {
	$oradores = asp_evento_oradores( $post_id );
	if ( empty( $oradores ) ) {
		return null;
	}
	$visibles = array_slice( $oradores, 0, $max );
	$resto    = count( $oradores ) - count( $visibles );
	$caras    = [];
	foreach ( $visibles as $orador ) {
		if ( $orador['persona'] instanceof WP_Post ) {
			$caras[] = asp_persona_foto( $orador['persona']->ID, 'asp-oradores-mini__cara', 'thumbnail' );
		}
	}
	$nombres = array_map( static fn( array $o ): string => (string) $o['nombre'], $visibles );
	if ( $resto > 0 ) {
		/* translators: 1: nombres separados por coma, 2: cantidad de oradores que no se nombran */
		$texto = sprintf( _n( '%1$s y %2$d más', '%1$s y %2$d más', $resto, 'asp' ), implode( ', ', $nombres ), $resto );
	} elseif ( count( $nombres ) > 1 ) {
		$ultimo = array_pop( $nombres );
		/* translators: 1: nombres separados por coma, 2: último nombre */
		$texto = sprintf( __( '%1$s y %2$s', 'asp' ), implode( ', ', $nombres ), $ultimo );
	} else {
		$texto = $nombres[0];
	}
	return [ 'caras' => $caras, 'nombres' => $texto ];
}

/**
 * Dirección de la sede en una línea, solo para eventos que no pasaron
 * (con el enlace a Google Maps al lado). Vacía sin dirección cargada.
 *
 * @param int $post_id Evento.
 * @return array{direccion:string,mapa:string}|null
 */
function asp_evento_como_llegar( int $post_id ): ?array {
	$mapa = asp_evento_url_mapa( $post_id );
	if ( '' === $mapa ) {
		return null;
	}
	$dir = trim( (string) get_post_meta( $post_id, 'evento_sede_direccion', true ) );
	return [
		'direccion' => (string) preg_replace( '/\s*\R\s*/', ', ', $dir ),
		'mapa'      => $mapa,
	];
}
