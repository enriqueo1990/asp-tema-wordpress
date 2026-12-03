<?php
/**
 * Dos alternativas del índice de Recursos para comparar en local
 * (3-12-2026): ?variante=a (buscador) y ?variante=b (estantes). Sin el
 * parámetro sigue la página actual. Cuando se elija una, esta pieza se
 * integra a home.php y el resto se borra.
 *
 * @package asp
 */

defined( 'ABSPATH' ) || exit;

/**
 * Variante pedida: 'a', 'b' o '' (la actual).
 *
 * @return string
 */
function asp_recursos_variante(): string {
	$v = isset( $_GET['variante'] ) ? sanitize_key( wp_unslash( $_GET['variante'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	return in_array( $v, [ 'a', 'b' ], true ) ? $v : '';
}

/**
 * Conferencias que tienen predicaciones, de la más nueva a la más vieja.
 *
 * @return array<int, array{post:WP_Post,anio:int,n:int,url:string}>
 */
function asp_recursos_conferencias(): array {
	$salida = [];
	foreach ( array_keys( asp_predicaciones_opciones()['conferencias'] ) as $slug ) {
		$post = get_page_by_path( (string) $slug, OBJECT, 'evento' );
		if ( ! $post ) {
			continue;
		}
		$salida[] = [
			'post' => $post,
			'anio' => asp_evento_anio( $post->ID ),
			'n'    => asp_evento_cantidad_predicaciones( $post->ID ),
			'url'  => asp_predicaciones_url_evento( $post->ID ),
		];
	}
	return $salida;
}

/**
 * Oradores con más predicaciones.
 *
 * @param int $cantidad Cuántos.
 * @return array<string,int> Nombre => cantidad.
 */
function asp_recursos_oradores_frecuentes( int $cantidad = 10 ): array {
	$o = asp_predicaciones_opciones()['oradores'];
	arsort( $o );
	return array_slice( array_filter( $o, static fn( int $n ): bool => $n > 1 ), 0, $cantidad, true );
}

/**
 * Las predicaciones más nuevas, de cualquier conferencia.
 *
 * @param int $cantidad Cuántas.
 * @return WP_Post[]
 */
function asp_recursos_predicaciones_recientes( int $cantidad = 8 ): array {
	return array_slice( asp_predicaciones(), 0, $cantidad );
}
