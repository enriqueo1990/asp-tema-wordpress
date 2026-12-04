<?php
/**
 * Guía · Botones: .asp-btn y variantes, un enlace de texto y el anillo de
 * foco. Los textos son los de los botones reales del sitio. Los enlaces
 * apuntan a la propia guía: es una muestra, no una acción.
 *
 * @package asp
 */

defined( 'ABSPATH' ) || exit;

$asp_url_ev = (string) get_post_type_archive_link( 'evento' );
?>
<ul class="asp-guia__muestras" role="list">
	<li class="asp-guia__ejemplo">
		<div class="asp-guia__lienzo"><a class="asp-btn" href="#botones"><?php esc_html_e( 'Inscribirse', 'asp' ); ?></a></div>
		<code class="asp-guia__clase">.asp-btn</code>
		<p class="asp-guia__comentario"><?php esc_html_e( 'La acción principal de la vista. Uno por bloque.', 'asp' ); ?></p>
	</li>
	<li class="asp-guia__ejemplo">
		<div class="asp-guia__lienzo"><a class="asp-btn asp-btn--secundario" href="#botones"><?php esc_html_e( 'Compartir', 'asp' ); ?></a></div>
		<code class="asp-guia__clase">.asp-btn--secundario</code>
	</li>
	<li class="asp-guia__ejemplo">
		<div class="asp-guia__lienzo asp-guia__lienzo--oscuro"><a class="asp-btn asp-btn--invertido" href="#botones"><?php esc_html_e( 'Ver el evento', 'asp' ); ?></a></div>
		<code class="asp-guia__clase">.asp-btn--invertido</code>
		<p class="asp-guia__comentario"><?php esc_html_e( 'Sobre foto o banda oscura.', 'asp' ); ?></p>
	</li>
	<li class="asp-guia__ejemplo asp-guia__ejemplo--ancho">
		<div class="asp-guia__lienzo asp-guia__lienzo--columna"><a class="asp-btn asp-btn--block" href="#botones"><?php esc_html_e( 'Inscribirse', 'asp' ); ?></a></div>
		<code class="asp-guia__clase">.asp-btn--block</code>
		<p class="asp-guia__comentario"><?php esc_html_e( 'Todo el ancho: en tarjetas angostas y en el teléfono.', 'asp' ); ?></p>
	</li>
	<li class="asp-guia__ejemplo">
		<div class="asp-guia__lienzo asp-guia__lienzo--columna"><a class="asp-btn asp-btn--inline" href="#botones"><?php esc_html_e( 'Inscribirse', 'asp' ); ?></a></div>
		<code class="asp-guia__clase">.asp-btn--inline</code>
		<p class="asp-guia__comentario"><?php esc_html_e( 'Dentro de una columna flex, no se estira.', 'asp' ); ?></p>
	</li>
	<?php if ( '' !== $asp_url_ev ) : ?>
		<li class="asp-guia__ejemplo">
			<div class="asp-guia__lienzo"><p><a href="<?php echo esc_url( $asp_url_ev ); ?>"><?php esc_html_e( 'Ver todos los eventos', 'asp' ); ?></a></p></div>
			<code class="asp-guia__clase">a</code>
			<p class="asp-guia__comentario"><?php esc_html_e( 'Enlace de texto común, con los estilos de base.css: azul, como toda acción.', 'asp' ); ?></p>
		</li>
	<?php endif; ?>
	<li class="asp-guia__ejemplo">
		<div class="asp-guia__lienzo"><a class="asp-btn asp-guia__foco" href="#botones" tabindex="-1"><?php esc_html_e( 'Inscribirse', 'asp' ); ?></a></div>
		<code class="asp-guia__clase">:focus-visible</code>
		<p class="asp-guia__comentario"><?php esc_html_e( 'Foco simulado con los tokens del anillo (--focus-ring-w, --focus-ring-offset, --c-focus-ring). Con Tab se ve el real en cualquier muestra.', 'asp' ); ?></p>
	</li>
	<li class="asp-guia__ejemplo">
		<div class="asp-guia__lienzo asp-guia__lienzo--oscuro"><a class="asp-btn asp-btn--invertido asp-guia__foco asp-guia__foco--inverso" href="#botones" tabindex="-1"><?php esc_html_e( 'Ver el evento', 'asp' ); ?></a></div>
		<code class="asp-guia__clase">--c-focus-ring-inverso</code>
		<p class="asp-guia__comentario"><?php esc_html_e( 'Foco sobre la banda oscura y sobre fotos: blanco.', 'asp' ); ?></p>
	</li>
</ul>
