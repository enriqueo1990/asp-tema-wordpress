<?php
/**
 * /recursos/predicaciones/ — rediseño del 3-12-2026.
 *
 * Sin filtros: cabecera con buscador, la última conferencia abierta (banda
 * oscura), el índice de conferencias por año y quién predicó. Con búsqueda
 * o filtro: cabecera y resultados agrupados por conferencia. Cada sección
 * vive en parts/predicaciones/ y no se imprime si no tiene datos.
 *
 * @package asp
 */

defined( 'ABSPATH' ) || exit;

get_header();

get_template_part( 'parts/predicaciones/cabecera' );

if ( asp_predicaciones_hay_filtros() ) {
	get_template_part( 'parts/predicaciones/resultados' );
} else {
	get_template_part( 'parts/predicaciones/ultima' );
	get_template_part( 'parts/predicaciones/indice' );
	get_template_part( 'parts/predicaciones/oradores' );
}

get_footer();
