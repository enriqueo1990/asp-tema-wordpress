<?php
/**
 * Inicio (rediseño del 28-9-2026; único inicio desde el 3-12-2026).
 *
 * Orden: hero con el evento abierto, quiénes somos con la franja de
 * confianza, próximos eventos, cómo servimos, predicaciones por
 * conferencia, artículos, formas de participar y, antes del pie, aliados.
 * Cada bloque tiene su forma y su fondo; el que no tiene datos no se
 * imprime. Desde el 4-12-2026 los eventos van antes que «Cómo servimos»:
 * quien llega a ver qué viene no tenía que pasar antes una pantalla y media
 * de iniciativas. Las consultas están en inc/inicio.php; las partes, en
 * parts/inicio/.
 *
 * @package asp
 */

defined( 'ABSPATH' ) || exit;

get_header();

foreach ( [ 'hero', 'somos', 'agenda', 'servir', 'predicaciones', 'articulos', 'participar' ] as $asp_parte ) {
	get_template_part( 'parts/inicio/' . $asp_parte );
}
get_template_part( 'parts/aliados-franja' );

get_footer();
