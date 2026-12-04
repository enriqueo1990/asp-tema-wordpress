<?php
/**
 * Inicio (rediseño del 28-9-2026; único inicio desde el 3-12-2026).
 *
 * Orden (rediseño del 4-12-2026, los tres trabajos de quien llega): hero
 * con el evento abierto y los próximos eventos (enterarse e inscribirse),
 * predicaciones (volver a escuchar), quiénes somos con aliados e
 * iniciativas (confiar), cómo servimos, artículos y cómo sumarte. Cada
 * bloque tiene su forma y su fondo; el que no tiene datos no se imprime
 * («Cómo servimos» y «Cómo sumarte» piden datos completos; si no, lo suyo
 * va dentro de Quiénes somos). Las consultas están en inc/inicio.php; las
 * partes, en parts/inicio/.
 *
 * @package asp
 */

defined( 'ABSPATH' ) || exit;

get_header();

foreach ( [ 'hero', 'agenda', 'predicaciones', 'somos', 'servir', 'articulos', 'participar' ] as $asp_parte ) {
	get_template_part( 'parts/inicio/' . $asp_parte );
}

get_footer();
