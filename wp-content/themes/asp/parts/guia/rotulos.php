<?php
/**
 * Guía · Rótulos: .asp-label y sus variantes, .asp-tipo normal, enlazado e
 * inverso. Los textos son rótulos que ya usa el sitio.
 *
 * @package asp
 */

defined( 'ABSPATH' ) || exit;

$asp_url_pred = (string) get_post_type_archive_link( 'predicacion' );
$asp_url_ev   = (string) get_post_type_archive_link( 'evento' );
?>
<ul class="asp-guia__muestras" role="list">
	<li class="asp-guia__ejemplo">
		<div class="asp-guia__lienzo"><span class="asp-label"><?php esc_html_e( 'Próximos eventos', 'asp' ); ?></span></div>
		<code class="asp-guia__clase">.asp-label</code>
		<p class="asp-guia__comentario"><?php esc_html_e( 'Rótulo base, en tono tenue.', 'asp' ); ?></p>
	</li>
	<li class="asp-guia__ejemplo">
		<div class="asp-guia__lienzo"><span class="asp-label asp-label--muted"><?php esc_html_e( 'Próximos eventos', 'asp' ); ?></span></div>
		<code class="asp-guia__clase">.asp-label--muted</code>
	</li>
	<li class="asp-guia__ejemplo">
		<div class="asp-guia__lienzo"><span class="asp-label asp-label--acento"><?php esc_html_e( 'Predicaciones', 'asp' ); ?></span></div>
		<code class="asp-guia__clase">.asp-label--acento</code>
		<p class="asp-guia__comentario"><?php esc_html_e( 'Violeta y semibold: el rótulo de sección.', 'asp' ); ?></p>
	</li>
	<li class="asp-guia__ejemplo">
		<div class="asp-guia__lienzo asp-guia__lienzo--oscuro"><span class="asp-label asp-label--oscuro"><?php esc_html_e( 'Predicaciones', 'asp' ); ?></span></div>
		<code class="asp-guia__clase">.asp-label--oscuro</code>
		<p class="asp-guia__comentario"><?php esc_html_e( 'Sobre la banda oscura (--c-dark-bg). El violeta nunca va ahí.', 'asp' ); ?></p>
	</li>
	<li class="asp-guia__ejemplo">
		<div class="asp-guia__lienzo"><p class="asp-tipo"><?php esc_html_e( 'Predicaciones', 'asp' ); ?></p></div>
		<code class="asp-guia__clase">.asp-tipo</code>
		<p class="asp-guia__comentario"><?php esc_html_e( 'Itálica violeta: tipo de evento o iniciativa arriba de un título.', 'asp' ); ?></p>
	</li>
	<?php if ( '' !== $asp_url_ev ) : ?>
		<li class="asp-guia__ejemplo">
			<div class="asp-guia__lienzo"><p class="asp-tipo"><a href="<?php echo esc_url( $asp_url_ev ); ?>"><?php esc_html_e( 'Eventos', 'asp' ); ?></a></p></div>
			<code class="asp-guia__clase">.asp-tipo a</code>
			<p class="asp-guia__comentario"><?php esc_html_e( 'Enlazado: subrayado fijo, porque en el teléfono no hay hover.', 'asp' ); ?></p>
		</li>
	<?php endif; ?>
	<li class="asp-guia__ejemplo">
		<div class="asp-guia__lienzo asp-guia__lienzo--oscuro">
			<p class="asp-tipo asp-tipo--inverso">
				<?php if ( '' !== $asp_url_pred ) : ?>
					<a href="<?php echo esc_url( $asp_url_pred ); ?>"><?php esc_html_e( 'Predicaciones', 'asp' ); ?></a>
				<?php else : ?>
					<?php esc_html_e( 'Predicaciones', 'asp' ); ?>
				<?php endif; ?>
			</p>
		</div>
		<code class="asp-guia__clase">.asp-tipo--inverso</code>
		<p class="asp-guia__comentario"><?php esc_html_e( 'Sobre foto o banda oscura.', 'asp' ); ?></p>
	</li>
</ul>
