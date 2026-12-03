<?php
/**
 * «Seguí leyendo»: tres filas del índice (miniatura a la derecha en el
 * teléfono; tres columnas con la miniatura arriba en escritorio) y el
 * enlace a todos los artículos. Una serie es una sola fila que lleva a su
 * parte 1. Args: filas (asp_ficha_art_relacionados).
 *
 * @package asp
 */

defined( 'ABSPATH' ) || exit;

$asp_filas = (array) ( $args['filas'] ?? [] );
if ( ! $asp_filas ) {
	return;
}
?>
<section class="asp-container asp-ficha-art-seguir" aria-labelledby="asp-ficha-art-seguir-titulo">
	<div class="asp-ficha-art-seguir__cab">
		<h2 id="asp-ficha-art-seguir-titulo" class="asp-ficha-art-seguir__titulo"><?php esc_html_e( 'Seguí leyendo', 'asp' ); ?></h2>
		<a class="asp-cta-link" href="<?php echo esc_url( asp_url_articulos() ); ?>"><?php esc_html_e( 'Todos los artículos', 'asp' ); ?></a>
	</div>
	<div class="asp-ficha-art-seguir__lista">
		<?php foreach ( $asp_filas as $asp_fila ) : ?>
			<?php get_template_part( 'parts/articulo/fila', null, [ 'datos' => $asp_fila ] ); ?>
		<?php endforeach; ?>
	</div>
</section>
