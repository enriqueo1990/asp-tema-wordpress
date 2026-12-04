<?php
/**
 * Fila del archivo por año. Args: post_id, ancho (bool: grilla de cuatro
 * columnas en escritorio), sin_anio (bool: la fecha sin el año, debajo de
 * un encabezado de año que ya lo dice).
 *
 * @package asp
 */

defined( 'ABSPATH' ) || exit;

$asp_id       = (int) ( $args['post_id'] ?? get_the_ID() );
$asp_oradores = asp_evento_relacionados( $asp_id, 'evento_oradores', 'persona' );
$asp_aliados  = asp_evento_relacionados( $asp_id, 'evento_aliados', 'aliado' );
$asp_inic     = asp_evento_iniciativa( $asp_id );
$asp_n_pred   = asp_evento_cantidad_predicaciones( $asp_id );
$asp_extra    = array_filter(
	[
		implode( ', ', array_map( 'get_the_title', $asp_oradores ) ),
		implode( ', ', array_map( 'get_the_title', $asp_aliados ) ),
		/* translators: %d: cantidad de predicaciones del evento */
		$asp_n_pred ? sprintf( _n( '%d predicación', '%d predicaciones', $asp_n_pred, 'asp' ), $asp_n_pred ) : '',
	]
);
?>
<a class="asp-archivo-item<?php echo ! empty( $args['ancho'] ) ? ' asp-archivo-item--ancho' : ''; ?>" href="<?php echo esc_url( get_permalink( $asp_id ) ); ?>">
	<span class="asp-archivo-item__fecha"><?php echo esc_html( asp_evento_fecha_texto( $asp_id, empty( $args['sin_anio'] ) ) ); ?></span>
	<span class="asp-archivo-item__principal">
		<?php /* El título es el tema ("Amós", "Efesios"): sin la iniciativa no se sabe qué fue. */ ?>
		<?php if ( $asp_inic ) : ?><span class="asp-label asp-archivo-item__iniciativa"><?php echo esc_html( get_the_title( $asp_inic ) ); ?></span><?php endif; ?>
		<span class="asp-archivo-item__titulo"><?php echo esc_html( get_the_title( $asp_id ) ); ?></span>
		<?php if ( ! empty( $asp_extra ) ) : ?>
			<span class="asp-archivo-item__extra"><?php echo esc_html( implode( ' · ', $asp_extra ) ); ?></span>
		<?php endif; ?>
	</span>
	<?php get_template_part( 'parts/evento/lugar', null, [ 'post_id' => $asp_id ] ); ?>
	<?php /* En el archivo todo está realizado y el badge sería ruido; en la búsqueda, donde puede aparecer un evento próximo, el estado sí importa. */ ?>
	<?php if ( 'realizado' !== asp_evento_estado( $asp_id ) ) : ?>
		<?php get_template_part( 'parts/evento/badge', null, [ 'post_id' => $asp_id ] ); ?>
	<?php endif; ?>
</a>
