<?php
/**
 * Fechas reales de dos conferencias en EE. UU. que estaban cargadas con
 * fecha provisoria (la de subida de los videos a YouTube). Fuente: el sitio
 * viejo del ministerio, antesupalabra.com/eeuu, en el Wayback Machine
 * (relevado el 3-12-2026, corrección pedida por el usuario).
 *
 * - Edificando iglesias saludables: 23 y 24 de febrero de 2018 (Denton).
 * - La santidad: 7 y 8 de febrero de 2020, Denton Bible Church.
 *
 * Idempotente: busca el evento por título y fecha vieja o nueva.
 *
 * Uso: php tools/corregir-fechas-eeuu.php
 */

declare(strict_types=1);

require __DIR__ . '/arranque.php';

// [título, inicio provisorio, inicio real, fin real, sede, dirección]
$correcciones = [
	[ 'Edificando iglesias saludables', '20180530', '20180223', '20180224', '', '' ],
	[ 'La santidad', '20210105', '20200207', '20200208', 'Denton Bible Church', '2300 East University Drive, Denton, TX 76209' ],
];

foreach ( $correcciones as [ $titulo, $viejo, $inicio, $fin, $sede, $dir ] ) {
	$id = 0;
	foreach ( get_posts( [ 'post_type' => 'evento', 'post_status' => 'any', 'title' => $titulo, 'numberposts' => -1 ] ) as $p ) {
		if ( in_array( (string) get_post_meta( $p->ID, 'evento_fecha_inicio', true ), [ $viejo, $inicio ], true ) ) {
			$id = $p->ID;
		}
	}
	if ( ! $id ) {
		echo "No existe «{$titulo}» ({$viejo}).\n";
		continue;
	}
	$antes = get_post_meta( $id, 'evento_fecha_inicio', true ) . '–' . get_post_meta( $id, 'evento_fecha_fin', true );
	update_post_meta( $id, 'evento_fecha_inicio', $inicio );
	update_post_meta( $id, 'evento_fecha_fin', $fin );
	delete_post_meta( $id, '_asp_fecha_provisoria' );
	if ( $sede && '' === (string) get_post_meta( $id, 'evento_sede_nombre', true ) ) {
		update_post_meta( $id, 'evento_sede_nombre', $sede );
		update_post_meta( $id, 'evento_sede_direccion', $dir );
	}
	clean_post_cache( $id );
	echo "#{$id} {$titulo}: {$antes} → {$inicio}–{$fin}\n";
}

// Las consultas de predicaciones e índices se cachean en transients.
foreach ( [ 'asp_predicaciones_opciones' ] as $t ) {
	delete_transient( $t );
}
