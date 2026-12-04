<?php
/**
 * El próximo evento en /eventos/: banda azul noche a sangre, el flyer
 * grande en su proporción y al lado iniciativa, título, fecha, sede y
 * ciudad con bandera, la dirección con «Cómo llegar», los oradores con
 * foto, el estado con «Faltan N días» y la acción:
 * Inscribirse o, con la fecha reservada, Guardar en el calendario. Sin
 * flyer, solo el texto. Arriba, el rótulo «Próximo evento» como título de la sección.
 * Args: post_id, antetitulo_id (id del rótulo, para aria-labelledby).
 *
 * @package asp
 */

defined( 'ABSPATH' ) || exit;

$asp_id    = (int) ( $args['post_id'] ?? get_the_ID() );
$asp_flyer = absint( get_post_meta( $asp_id, 'evento_flyer', true ) );
$asp_inic  = asp_evento_iniciativa( $asp_id );
$asp_url   = get_permalink( $asp_id );
$asp_lugar   = asp_evento_sede_y_lugar( $asp_id );
$asp_bandera = asp_ficha_bandera( $asp_id );
$asp_faltan  = asp_evento_faltan_texto( $asp_id );
$asp_agenda  = asp_evento_agenda_ofrecida( $asp_id );
$asp_llegar  = asp_evento_como_llegar( $asp_id );
?>
<article class="asp-destacado<?php echo $asp_flyer ? '' : ' asp-destacado--sin-flyer'; ?>">
	<div class="asp-container">
		<h2 class="asp-label asp-destacado__antetitulo" id="<?php echo esc_attr( (string) ( $args['antetitulo_id'] ?? 'proximo-evento' ) ); ?>"><?php esc_html_e( 'Próximo evento', 'asp' ); ?></h2>
	</div>
	<div class="asp-container asp-destacado__inner">
		<?php if ( $asp_flyer ) : ?>
			<a class="asp-destacado__visual" href="<?php echo esc_url( $asp_url ); ?>" tabindex="-1" aria-hidden="true">
				<?php /* Se ve apenas abre la página: sin carga diferida. */ ?>
				<?php get_template_part( 'parts/evento/flyer', null, [ 'post_id' => $asp_id, 'tamano' => 'asp-flyer', 'alt' => '', 'natural' => true, 'loading' => 'eager', 'sizes' => '(min-width: 1024px) 680px, 100vw' ] ); ?>
			</a>
		<?php endif; ?>
		<div class="asp-destacado__cuerpo">
			<?php if ( $asp_inic ) : ?>
				<span class="asp-label asp-label--oscuro"><?php echo esc_html( get_the_title( $asp_inic ) ); ?></span>
			<?php endif; ?>
			<h3 class="asp-destacado__titulo"><a href="<?php echo esc_url( $asp_url ); ?>"><?php echo esc_html( get_the_title( $asp_id ) ); ?></a></h3>
			<?php get_template_part( 'parts/evento/fecha', null, [ 'post_id' => $asp_id ] ); ?>
			<?php if ( '' !== $asp_lugar ) : ?>
				<span class="asp-destacado__lugar"><?php echo esc_html( $asp_lugar ); ?><?php if ( $asp_bandera ) : ?><img class="ev-flag" src="<?php echo esc_url( $asp_bandera['src'] ); ?>" alt="" width="27" height="18"><?php endif; ?></span>
			<?php endif; ?>
			<?php if ( $asp_llegar ) : ?>
				<span class="asp-destacado__direccion"><?php echo esc_html( $asp_llegar['direccion'] ); ?> <a class="asp-destacado__mapa" href="<?php echo esc_url( $asp_llegar['mapa'] ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Cómo llegar', 'asp' ); ?><span aria-hidden="true"> →</span><span class="screen-reader-text"> <?php esc_html_e( '(abre Google Maps)', 'asp' ); ?></span></a></span>
			<?php endif; ?>
			<?php get_template_part( 'parts/evento/oradores-mini', null, [ 'post_id' => $asp_id ] ); ?>
			<div class="asp-destacado__estado">
				<?php get_template_part( 'parts/evento/badge', null, [ 'post_id' => $asp_id ] ); ?>
				<?php if ( '' !== $asp_faltan ) : ?>
					<span class="asp-destacado__faltan"><?php echo esc_html( $asp_faltan ); ?></span>
				<?php endif; ?>
			</div>
			<?php if ( asp_evento_tiene_boton( $asp_id ) ) : ?>
				<a class="asp-btn asp-btn--invertido asp-destacado__btn" href="<?php echo esc_url( asp_evento_url_registro( $asp_id ) ); ?>" target="_blank" rel="noopener"><?php echo esc_html( asp_evento_boton_texto( $asp_id, false ) ); ?><?php echo asp_aviso_pestana(); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
			<?php elseif ( $asp_agenda ) : ?>
				<div class="asp-destacado__btn"><?php get_template_part( 'parts/evento/menu-calendario', null, [ 'agenda' => $asp_agenda, 'variante' => 'invertido' ] ); ?></div>
			<?php endif; ?>
		</div>
	</div>
</article>
