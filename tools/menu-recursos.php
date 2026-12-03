<?php
/**
 * Parte el ítem «Recursos» del menú principal en «Predicaciones» y
 * «Artículos» (3-12-2026). /recursos/ ahora redirige a Predicaciones.
 *
 * Busca en el menú asignado a «principal» el ítem que apunta a la página de
 * entradas (o a /recursos/) y lo reemplaza, en el mismo lugar, por dos
 * links: el archivo de predicaciones y el de artículos.
 *
 * Idempotente: si los dos links ya están, no hace nada.
 * Uso: php tools/menu-recursos.php
 */

declare(strict_types=1);

require __DIR__ . '/arranque.php';

$ubicaciones = get_nav_menu_locations();
$menu_id     = (int) ( $ubicaciones['principal'] ?? 0 );
if ( ! $menu_id ) {
	echo "No hay menú asignado a «principal»: manda el fallback del tema, nada que hacer.\n";
	exit( 0 );
}

$url_pred = (string) get_post_type_archive_link( 'predicacion' );
$url_art  = asp_url_articulos();
$items    = wp_get_nav_menu_items( $menu_id, [ 'post_status' => 'any' ] ) ?: [];

$igual = static fn( string $a, string $b ): bool => untrailingslashit( $a ) === untrailingslashit( $b );

$tiene_pred = false;
$tiene_art  = false;
$recursos   = null;
foreach ( $items as $it ) {
	$tiene_pred = $tiene_pred || $igual( (string) $it->url, $url_pred );
	$tiene_art  = $tiene_art || $igual( (string) $it->url, $url_art );
	$es_entradas = 'post_type' === $it->type && (int) $it->object_id === (int) get_option( 'page_for_posts' );
	if ( $es_entradas || $igual( (string) $it->url, asp_url_recursos() ) ) {
		$recursos = $it;
	}
}

if ( $tiene_pred && $tiene_art && ! $recursos ) {
	echo "El menú ya tiene Predicaciones y Artículos. Nada que hacer.\n";
	exit( 0 );
}

$orden = $recursos ? (int) $recursos->menu_order : count( $items ) + 1;

/* Lo que viene después se corre un lugar para hacer espacio. */
foreach ( $items as $it ) {
	if ( (int) $it->menu_order > $orden ) {
		wp_update_post( [ 'ID' => $it->ID, 'menu_order' => (int) $it->menu_order + 1 ] );
	}
}

$nuevo = static function ( string $titulo, string $url, int $pos ) use ( $menu_id ): void {
	$id = wp_update_nav_menu_item(
		$menu_id,
		0,
		[
			'menu-item-title'    => $titulo,
			'menu-item-url'      => $url,
			'menu-item-type'     => 'custom',
			'menu-item-status'   => 'publish',
			'menu-item-position' => $pos,
		]
	);
	echo is_wp_error( $id ) ? "! {$titulo}: " . $id->get_error_message() . "\n" : "+ {$titulo} → {$url}\n";
};

if ( ! $tiene_pred ) {
	$nuevo( 'Predicaciones', $url_pred, $orden );
}
if ( ! $tiene_art ) {
	$nuevo( 'Artículos', $url_art, $orden + 1 );
}
if ( $recursos ) {
	wp_delete_post( $recursos->ID, true );
	echo "- Recursos (ítem #{$recursos->ID}) borrado\n";
}
