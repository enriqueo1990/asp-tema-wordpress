<?php
/**
 * Reemplaza el flyer de un evento por una imagen local. El adjunto anterior
 * queda en la biblioteca de medios (no se borra).
 *
 * Uso: php tools/reemplazar-flyer.php "Título del evento" AAAAMMDD ruta/imagen
 *
 * 3-12-2026: El alma del pastor tenía como flyer el aviso «¡Atención
 * Cambios!»; se reemplazó por el flyer definitivo (Lanús, 7 y 8 de
 * noviembre), copiado en tools/flyers-facebook/el-alma-del-pastor-2025.webp.
 */

declare(strict_types=1);

require __DIR__ . '/arranque.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

[ , $titulo, $inicio, $ruta ] = $argv + [ '', '', '', '' ];
if ( '' === $titulo || '' === $inicio || ! is_file( $ruta ) ) {
	fwrite( STDERR, "Uso: php tools/reemplazar-flyer.php \"Título\" AAAAMMDD ruta/imagen\n" );
	exit( 1 );
}

$admin = get_users( [ 'role' => 'administrator', 'number' => 1 ] );
wp_set_current_user( $admin ? $admin[0]->ID : 0 );

$evento = 0;
foreach ( get_posts( [ 'post_type' => 'evento', 'post_status' => 'any', 'title' => $titulo, 'numberposts' => -1 ] ) as $p ) {
	if ( (string) get_post_meta( $p->ID, 'evento_fecha_inicio', true ) === $inicio ) {
		$evento = $p->ID;
	}
}
if ( ! $evento ) {
	fwrite( STDERR, "No existe «{$titulo}» ({$inicio}).\n" );
	exit( 1 );
}

$extensiones = [ 'image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp' ];
$mime        = (string) mime_content_type( $ruta );
if ( ! isset( $extensiones[ $mime ] ) ) {
	fwrite( STDERR, "Tipo inesperado: {$mime}\n" );
	exit( 1 );
}

// Idempotente: si el flyer actual ya es esta misma imagen, no hace nada.
$actual = absint( get_post_meta( $evento, 'evento_flyer', true ) );
if ( $actual && is_file( (string) get_attached_file( $actual ) ) && md5_file( (string) get_attached_file( $actual ) ) === md5_file( $ruta ) ) {
	echo "#{$evento} {$titulo}: ya tiene esta imagen (#{$actual})\n";
	exit( 0 );
}

$tmp = wp_tempnam( basename( $ruta ) );
copy( $ruta, $tmp );
$archivo = [
	'name'     => 'flyer-' . get_post_field( 'post_name', $evento ) . '-' . substr( $inicio, 0, 4 ) . '.' . $extensiones[ $mime ],
	'tmp_name' => $tmp,
];
$adjunto = media_handle_sideload( $archivo, $evento, sprintf( 'Flyer · %s', $titulo ) );
if ( is_wp_error( $adjunto ) ) {
	wp_delete_file( $tmp );
	fwrite( STDERR, $adjunto->get_error_message() . "\n" );
	exit( 1 );
}
update_post_meta( $adjunto, '_wp_attachment_image_alt', sprintf( 'Flyer de %s', $titulo ) );
update_post_meta( $evento, 'evento_flyer', $adjunto );
echo "#{$evento} {$titulo}: flyer #{$actual} → #{$adjunto}\n";
