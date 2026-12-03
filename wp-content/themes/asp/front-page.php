<?php
/**
 * Inicio (rediseño del 28-9-2026; único inicio desde el 3-12-2026).
 *
 * Orden: hero con el evento abierto, quiénes somos con la franja de
 * confianza, cómo servimos, próximos eventos, predicaciones por
 * conferencia, artículos, formas de participar y, antes del pie, aliados.
 * Cada bloque tiene su forma y su fondo; el que no tiene datos no se
 * imprime. Las consultas están en inc/inicio.php; las partes, en
 * parts/inicio/.
 *
 * @package asp
 */

defined( 'ABSPATH' ) || exit;

get_header();

foreach ( [ 'hero', 'somos', 'servir', 'agenda', 'predicaciones', 'articulos', 'participar' ] as $asp_parte ) {
	get_template_part( 'parts/inicio/' . $asp_parte );
}
get_template_part( 'parts/aliados-franja' );

get_footer();
