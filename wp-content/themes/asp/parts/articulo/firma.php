<?php
/**
 * Firma de un artículo: avatar (solo si la persona tiene foto), nombre y
 * «diciembre de 2023 · 6 min». Args: post_id, fecha ('mes' por defecto o
 * 'completa' en la ficha), enlace (bool: el nombre enlaza a la ficha de la
 * persona; no dentro de otro enlace).
 *
 * @package asp
 */

defined( 'ABSPATH' ) || exit;

$asp_id    = (int) ( $args['post_id'] ?? get_the_ID() );
$asp_autor = asp_articulo_autor( $asp_id );
$asp_min   = asp_articulo_minutos( $asp_id );
$asp_fecha = 'completa' === ( $args['fecha'] ?? 'mes' ) ? asp_fecha_articulo( $asp_id ) : asp_articulo_mes_anio( $asp_id );
$asp_linea = array_filter(
	[
		$asp_fecha,
		/* translators: %d: minutos de lectura */
		$asp_min ? sprintf( __( '%d min de lectura', 'asp' ), $asp_min ) : '',
	]
);
?>
<span class="asp-firma">
	<?php if ( $asp_autor && asp_persona_tiene_foto( (int) $asp_autor['persona'] ) ) : ?>
		<?php echo asp_persona_foto( (int) $asp_autor['persona'], 'asp-firma__foto', 'thumbnail' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
	<?php endif; ?>
	<span class="asp-firma__texto">
		<?php if ( $asp_autor ) : ?>
			<?php if ( ! empty( $args['enlace'] ) && '' !== $asp_autor['url'] ) : ?>
				<a class="asp-firma__nombre" href="<?php echo esc_url( $asp_autor['url'] ); ?>"><?php echo esc_html( $asp_autor['nombre'] ); ?></a>
			<?php else : ?>
				<span class="asp-firma__nombre"><?php echo esc_html( $asp_autor['nombre'] ); ?></span>
			<?php endif; ?>
		<?php endif; ?>
		<time class="asp-firma__fecha" datetime="<?php echo esc_attr( get_the_date( 'c', $asp_id ) ); ?>"><?php echo esc_html( implode( ' · ', $asp_linea ) ); ?></time>
	</span>
</span>
