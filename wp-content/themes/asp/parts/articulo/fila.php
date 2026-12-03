<?php
/**
 * Fila del índice de artículos (3-12-2026): rótulo de tema, título,
 * miniatura a la derecha, resumen de dos líneas y una línea de meta en voz
 * baja («Ricardo Daglio · dic. 2023 · 7 min»). Toda la fila es un enlace:
 * el del título la cubre. En el índice de escritorio la fecha pasa a un
 * margen izquierdo, como en una revista.
 *
 * Args: post_id, tema (bool, por defecto true). También la fila de una
 * serie: serie (WP_Term), partes (int[]); es una fila más, con «Serie ·
 * 3 partes» en la meta. O datos ya armados con asp_artidx_fila()
 * (inc/secciones/art-indice.php).
 *
 * @package asp
 */

defined( 'ABSPATH' ) || exit;

$asp_f = $args['datos'] ?? asp_artidx_fila( (array) $args );
if ( ! $asp_f ) {
	return;
}

$asp_es_serie = 'serie' === $asp_f['tipo'];
$asp_clases   = [ 'asp-fila' ];
if ( $asp_es_serie ) {
	$asp_clases[] = 'asp-fila--serie';
}
if ( '' === $asp_f['imagen'] ) {
	$asp_clases[] = 'asp-fila--sin-foto';
}
?>
<article class="<?php echo esc_attr( implode( ' ', $asp_clases ) ); ?>">
	<time class="asp-fila__margen" datetime="<?php echo esc_attr( $asp_f['fecha_c'] ); ?>"><?php echo esc_html( $asp_f['fecha'] ); ?></time>

	<div class="asp-fila__cab">
		<?php if ( '' !== $asp_f['tema'] ) : ?>
			<p class="asp-fila__tema asp-label asp-label--acento"><?php echo esc_html( $asp_f['tema'] ); ?></p>
		<?php endif; ?>
		<h3 class="asp-fila__titulo"><a href="<?php echo esc_url( $asp_f['url'] ); ?>"><?php echo esc_html( $asp_f['titulo'] ); ?></a></h3>
	</div>

	<?php if ( '' !== $asp_f['imagen'] ) : ?>
		<?php echo $asp_f['imagen']; // phpcs:ignore WordPress.Security.EscapeOutput -- HTML de get_the_post_thumbnail(). ?>
	<?php endif; ?>

	<?php if ( '' !== $asp_f['resumen'] ) : ?>
		<p class="asp-fila__resumen"><?php echo esc_html( $asp_f['resumen'] ); ?></p>
	<?php endif; ?>

	<p class="asp-fila__meta">
		<?php if ( $asp_es_serie ) : ?>
			<span class="asp-fila__serie"><?php esc_html_e( 'Serie', 'asp' ); ?></span>
			<span class="asp-fila__partes"><?php
				/* translators: %s: cantidad de partes de la serie */
				echo esc_html( sprintf( _n( '%s parte', '%s partes', $asp_f['partes'], 'asp' ), number_format_i18n( $asp_f['partes'] ) ) );
			?></span>
		<?php endif; ?>
		<?php if ( '' !== $asp_f['autor'] ) : ?>
			<span class="asp-fila__autor"><?php echo esc_html( $asp_f['autor'] ); ?></span>
		<?php endif; ?>
		<time class="asp-fila__fecha" datetime="<?php echo esc_attr( $asp_f['fecha_c'] ); ?>"><?php echo esc_html( $asp_f['fecha'] ); ?></time>
		<?php if ( '' !== $asp_f['minutos'] ) : ?>
			<span class="asp-fila__min"><?php echo esc_html( $asp_f['minutos'] ); ?></span>
		<?php endif; ?>
	</p>
</article>
