<?php
/**
 * Renglón de una sesión: el componente que comparten la última conferencia,
 * el índice y los resultados. Texto, sin miniatura (las de YouTube de una
 * misma conferencia son casi iguales y no distinguen nada).
 *
 * Va dentro de un <ol class="asp-renglones"> (o <ul> cuando no hay orden
 * de programa). Sobre la banda oscura, el contenedor lleva
 * .asp-renglones--oscuro. Args: post_id, sin_orador (bool: el filtro ya es
 * ese orador), con_conferencia (bool: resultados que mezclan conferencias).
 *
 * @package asp
 */

defined( 'ABSPATH' ) || exit;

$asp_id     = (int) ( $args['post_id'] ?? get_the_ID() );
$asp_partes = asp_predicacion_titulo_partes( $asp_id );
$asp_tipo   = asp_predicacion_tipo( $asp_id );
$asp_evento = ! empty( $args['con_conferencia'] ) ? asp_predicacion_evento( $asp_id ) : null;
$asp_meta   = array_filter(
	[
		empty( $args['sin_orador'] ) ? $asp_partes['orador'] : '',
		$asp_evento ? get_the_title( $asp_evento ) . ( asp_evento_anio( $asp_evento->ID ) ? ' ' . asp_evento_anio( $asp_evento->ID ) : '' ) : '',
		asp_duracion_legible( (string) get_post_meta( $asp_id, 'predicacion_duracion', true ) ),
		'video' !== $asp_tipo ? asp_predicacion_tipo_etiqueta( $asp_tipo ) : '',
	]
);
?>
<li class="asp-renglon">
	<a class="asp-renglon__enlace" href="<?php echo esc_url( get_permalink( $asp_id ) ); ?>">
		<span class="asp-renglon__titulo"><?php echo esc_html( $asp_partes['titulo'] ); ?></span>
		<?php if ( $asp_meta ) : ?>
			<span class="asp-renglon__meta"><?php echo esc_html( implode( ' · ', $asp_meta ) ); ?></span>
		<?php endif; ?>
	</a>
</li>
