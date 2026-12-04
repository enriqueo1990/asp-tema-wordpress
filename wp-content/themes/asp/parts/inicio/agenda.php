<?php
/**
 * Próximos eventos (rediseño del 4-12-2026): los que siguen al del hero,
 * con el mismo cartel que /eventos/ (flyer entero, fecha, título, lugar
 * con bandera, oradores y la línea de estado). En el teléfono, una lista
 * vertical con el flyer al costado, sin carril de costado: lo que no se ve
 * no se descubre. Ver asp_inicio_agenda().
 *
 * Debajo, la caja para que avisen por mail. Si el único próximo es el del
 * hero, queda solo la caja.
 *
 * @package asp
 */

defined( 'ABSPATH' ) || exit;

$asp_agenda = asp_inicio_agenda( 3 );
if ( ! $asp_agenda['hay'] ) {
	return;
}
$asp_cuenta = count( $asp_agenda['eventos'] );
?>
<div class="asp-inicio-agenda">
	<div class="asp-container">
		<?php if ( $asp_cuenta ) : ?>
			<section aria-labelledby="inicio-agenda">
				<div class="asp-inicio-agenda__cab">
					<h2 id="inicio-agenda" class="asp-seccion__titulo"><?php esc_html_e( 'Próximos eventos', 'asp' ); ?></h2>
					<a class="asp-cta-link" href="<?php echo esc_url( asp_url_eventos() ); ?>"><?php esc_html_e( 'Todos los eventos', 'asp' ); ?></a>
				</div>
				<ol class="asp-posters--fila asp-inicio-agenda__lista asp-inicio-agenda__lista--<?php echo (int) $asp_cuenta; ?>" role="list">
					<?php foreach ( $asp_agenda['eventos'] as $asp_post ) : ?>
						<li>
							<?php get_template_part( 'parts/evento/poster', null, [ 'post_id' => $asp_post->ID, 'nota' => $asp_agenda['notas'][ $asp_post->ID ] ?? '' ] ); ?>
						</li>
					<?php endforeach; ?>
				</ol>
			</section>
		<?php endif; ?>
		<?php /* Quien llegó a ver qué viene puede pedir que le avisen (29-10-2026). */ ?>
		<?php get_template_part( 'parts/suscripcion', null, [ 'variante' => 'clara', 'nivel' => $asp_cuenta ? 3 : 2 ] ); ?>
	</div>
</div>
