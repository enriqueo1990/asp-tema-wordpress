<?php
/**
 * /recursos/articulos/ — rediseño del 3-12-2026: una revista chica.
 *
 * Página 1: cabecera y portada, la serie en banda oscura, el índice con
 * filtros, quiénes escriben y la puerta a Predicaciones. De la página 2 en
 * adelante, solo el índice. Cada sección vive en parts/articulos/ y no se
 * imprime si no tiene datos. Lo carga home.php.
 *
 * @package asp
 */

defined( 'ABSPATH' ) || exit;

get_header();

if ( ! is_paged() ) {
	get_template_part( 'parts/articulos/portada' );
	get_template_part( 'parts/articulos/serie' );
}
get_template_part( 'parts/articulos/indice' );
if ( ! is_paged() ) {
	get_template_part( 'parts/articulos/autores' );
	get_template_part( 'parts/articulos/puerta' );
}

get_footer();
