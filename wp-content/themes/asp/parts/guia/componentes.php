<?php
/**
 * Guía · Componentes: las piezas del sitio con contenido real de la base,
 * por las mismas plantillas que las usan las vistas. Una pieza sin datos
 * no aparece. Args: piezas (asp_guia_piezas()).
 *
 * @package asp
 */

defined( 'ABSPATH' ) || exit;

$asp_p = (array) ( $args['piezas'] ?? [] );
?>
<?php if ( ! empty( $asp_p['estados'] ) ) : ?>
	<div class="asp-guia__bloque">
		<h3 class="asp-guia__h3"><?php esc_html_e( 'Estado del evento', 'asp' ); ?></h3>
		<p class="asp-guia__nota"><?php esc_html_e( 'Uno por cada estado que tiene hoy algún evento publicado. El estado se calcula: los que no aparecen no tienen ningún evento en este momento.', 'asp' ); ?></p>
		<ul class="asp-guia__estados" role="list">
			<?php foreach ( $asp_p['estados'] as $asp_estado => $asp_id ) : ?>
				<li class="asp-guia__estado">
					<?php get_template_part( 'parts/evento/badge', null, [ 'post_id' => $asp_id ] ); ?>
					<code class="asp-guia__clase"><?php echo esc_html( '.asp-badge--' . $asp_estado ); ?></code>
					<a class="asp-guia__fuente" href="<?php echo esc_url( get_permalink( $asp_id ) ); ?>"><?php echo esc_html( get_the_title( $asp_id ) ); ?></a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
<?php endif; ?>

<?php if ( ! empty( $asp_p['proximo'] ) ) : ?>
	<div class="asp-guia__bloque">
		<h3 class="asp-guia__h3"><?php esc_html_e( 'Evento próximo', 'asp' ); ?></h3>
		<div class="asp-guia__piezas">
			<figure class="asp-guia__pieza">
				<?php get_template_part( 'parts/evento/poster', null, [ 'post_id' => $asp_p['proximo'] ] ); ?>
				<figcaption class="asp-guia__pie"><code>parts/evento/poster.php</code> <?php esc_html_e( '· grilla de /eventos/', 'asp' ); ?></figcaption>
			</figure>
			<figure class="asp-guia__pieza">
				<?php get_template_part( 'parts/evento/card', null, [ 'post_id' => $asp_p['proximo'], 'nivel' => 'h3' ] ); ?>
				<figcaption class="asp-guia__pie"><code>parts/evento/card.php</code> <?php esc_html_e( '· listados', 'asp' ); ?></figcaption>
			</figure>
		</div>
	</div>
<?php endif; ?>

<?php if ( ! empty( $asp_p['predicacion'] ) ) : ?>
	<div class="asp-guia__bloque">
		<h3 class="asp-guia__h3"><?php esc_html_e( 'Predicación', 'asp' ); ?></h3>
		<figure class="asp-guia__pieza asp-guia__pieza--fila">
			<?php get_template_part( 'parts/predicacion/fila', null, [ 'post_id' => $asp_p['predicacion'] ] ); ?>
			<figcaption class="asp-guia__pie"><code>parts/predicacion/fila.php</code> <?php esc_html_e( '· la más reciente', 'asp' ); ?></figcaption>
		</figure>
	</div>
<?php endif; ?>

<?php if ( ! empty( $asp_p['articulo'] ) ) : ?>
	<div class="asp-guia__bloque">
		<h3 class="asp-guia__h3"><?php esc_html_e( 'Artículo', 'asp' ); ?></h3>
		<figure class="asp-guia__pieza asp-guia__pieza--fila">
			<?php get_template_part( 'parts/articulo/fila', null, [ 'datos' => $asp_p['articulo'] ] ); ?>
			<figcaption class="asp-guia__pie"><code>parts/articulo/fila.php</code> <?php esc_html_e( '· índice de Artículos', 'asp' ); ?></figcaption>
		</figure>
	</div>
<?php endif; ?>

<?php if ( ! empty( $asp_p['persona'] ) ) : ?>
	<div class="asp-guia__bloque">
		<h3 class="asp-guia__h3"><?php esc_html_e( 'Persona', 'asp' ); ?></h3>
		<figure class="asp-guia__pieza asp-guia__pieza--persona">
			<?php get_template_part( 'parts/persona/card', null, [ 'post_id' => $asp_p['persona'] ] ); ?>
			<figcaption class="asp-guia__pie"><code>parts/persona/card.php</code> <?php esc_html_e( '· consejo pastoral en Nosotros', 'asp' ); ?></figcaption>
		</figure>
	</div>
<?php endif; ?>
