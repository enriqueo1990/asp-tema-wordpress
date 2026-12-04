<?php
/**
 * Próximo evento en la agenda de /eventos/, después del destacado: flyer
 * entero en su proporción (o, sin flyer, la fecha en numerales sobre azul
 * noche), fecha, título, lugar con bandera, oradores con foto y la línea
 * de estado, igual en
 * todos: el estado y, debajo, lo que se puede hacer (inscribirse o
 * guardar la fecha en el calendario).
 *
 * Args: post_id; nota (texto calculado, p. ej. «A continuación de…»);
 * nivel (del título, 3 por defecto: 4 dentro de un mes de la agenda).
 *
 * @package asp
 */

defined( 'ABSPATH' ) || exit;

$asp_id      = (int) ( $args['post_id'] ?? get_the_ID() );
$asp_flyer   = absint( get_post_meta( $asp_id, 'evento_flyer', true ) );
$asp_grande  = $asp_flyer ? [] : asp_evento_fecha_grande( $asp_id );
$asp_url     = get_permalink( $asp_id );
$asp_lugar   = implode( ', ', array_filter( [ asp_evento_ciudad( $asp_id ), asp_evento_pais( $asp_id ) ] ) );
$asp_bandera = asp_ficha_bandera( $asp_id );
$asp_nota    = (string) ( $args['nota'] ?? '' );
$asp_nivel   = 4 === (int) ( $args['nivel'] ?? 3 ) ? 'h4' : 'h3';
$asp_agenda  = asp_evento_agenda_ofrecida( $asp_id );
?>
<article class="asp-poster">
	<a class="asp-poster__visual" href="<?php echo esc_url( $asp_url ); ?>" tabindex="-1" aria-hidden="true">
		<?php if ( $asp_flyer ) : ?>
			<?php get_template_part( 'parts/evento/flyer', null, [ 'post_id' => $asp_id, 'tamano' => 'asp-flyer-card', 'alt' => '', 'natural' => true, 'sizes' => '(min-width: 1024px) 420px, (min-width: 768px) 50vw, 100vw' ] ); ?>
		<?php elseif ( '' !== ( $asp_grande['dias'] ?? '' ) ) : ?>
			<span class="asp-poster__fecha">
				<span class="asp-poster__dias"><?php echo esc_html( $asp_grande['dias'] ); ?></span>
				<span class="asp-poster__mes"><?php echo esc_html( $asp_grande['mes'] ); ?></span>
			</span>
		<?php endif; ?>
	</a>
	<div class="asp-poster__cuerpo">
		<?php get_template_part( 'parts/evento/fecha', null, [ 'post_id' => $asp_id ] ); ?>
		<<?php echo esc_html( $asp_nivel ); ?> class="asp-poster__titulo"><a href="<?php echo esc_url( $asp_url ); ?>"><?php echo esc_html( get_the_title( $asp_id ) ); ?></a></<?php echo esc_html( $asp_nivel ); ?>>
		<?php if ( '' !== $asp_lugar ) : ?>
			<span class="asp-poster__lugar"><?php echo esc_html( $asp_lugar ); ?><?php if ( $asp_bandera ) : ?><img class="ev-flag" src="<?php echo esc_url( $asp_bandera['src'] ); ?>" alt="" width="27" height="18"><?php endif; ?></span>
		<?php endif; ?>
		<?php get_template_part( 'parts/evento/oradores-mini', null, [ 'post_id' => $asp_id ] ); ?>
		<?php if ( '' !== $asp_nota ) : ?>
			<p class="asp-poster__nota"><?php echo esc_html( $asp_nota ); ?></p>
		<?php endif; ?>
		<div class="asp-poster__estado">
			<?php get_template_part( 'parts/evento/badge', null, [ 'post_id' => $asp_id ] ); ?>
			<?php if ( asp_evento_tiene_boton( $asp_id ) ) : ?>
				<a class="asp-poster__accion" href="<?php echo esc_url( asp_evento_url_registro( $asp_id ) ); ?>" target="_blank" rel="noopener"><span class="asp-poster__accion-texto"><?php echo esc_html( asp_evento_boton_texto( $asp_id, false ) ); ?></span><span aria-hidden="true">→</span><?php echo asp_aviso_pestana(); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
			<?php elseif ( $asp_agenda ) : ?>
				<?php get_template_part( 'parts/evento/menu-calendario', null, [ 'agenda' => $asp_agenda, 'variante' => 'link' ] ); ?>
			<?php endif; ?>
		</div>
	</div>
</article>
