<?php
/**
 * /recursos/predicaciones/ — todas las predicaciones.
 *
 * Sin filtros: por año, plegadas, con el último abierto. Con filtros o
 * búsqueda (inc/predicaciones-filtros.php): la grilla de resultados,
 * paginada de a ASP_PREDICACIONES_POR_PAGINA.
 *
 * @package asp
 */

defined( 'ABSPATH' ) || exit;

get_header();

$asp_f        = asp_predicaciones_filtros();
$asp_filtrado = asp_predicaciones_hay_filtros();
$asp_total    = $asp_filtrado ? asp_predicaciones_filtradas( $asp_f ) : [];
$asp_paginas  = max( 1, (int) ceil( count( $asp_total ) / ASP_PREDICACIONES_POR_PAGINA ) );
$asp_pagina   = min( $asp_f['pagina'], $asp_paginas );
$asp_items    = array_slice( $asp_total, ( $asp_pagina - 1 ) * ASP_PREDICACIONES_POR_PAGINA, ASP_PREDICACIONES_POR_PAGINA );
$asp_por_anio = $asp_filtrado ? [] : asp_predicaciones_por_anio();
?>
<div class="asp-container">
	<header class="asp-recursos__cab asp-recursos__cab--filtros">
		<div class="asp-stack asp-stack--3">
			<?php asp_migas( [ [ __( 'Recursos', 'asp' ), asp_url_recursos() ] ] ); ?>
			<h1 class="asp-pagina__titulo"><?php esc_html_e( 'Predicaciones', 'asp' ); ?></h1>
			<p class="asp-recursos__bajada"><?php esc_html_e( 'Las sesiones de nuestras conferencias. Buscá por conferencia, orador, libro de la Biblia o año.', 'asp' ); ?></p>
		</div>
		<?php asp_filtros_predicaciones(); ?>
	</header>
</div>
<?php if ( $asp_filtrado ) : ?>
	<section class="asp-container asp-section--rule asp-section--tight" aria-labelledby="resultados-predicaciones">
		<h2 id="resultados-predicaciones" class="asp-busqueda__titulo"><?php
			$asp_n = count( $asp_total );
			/* translators: %d: cantidad de predicaciones */
			echo esc_html( sprintf( _n( '%d predicación', '%d predicaciones', $asp_n, 'asp' ), $asp_n ) );
		?> <span class="asp-busqueda__filtros"><?php echo esc_html( implode( ' · ', asp_predicaciones_filtros_texto( $asp_f ) ) ); ?></span></h2>
		<?php if ( ! empty( $asp_items ) ) : ?>
			<div class="asp-grilla-predicaciones">
				<?php foreach ( $asp_items as $asp_p ) : ?>
					<?php get_template_part( 'parts/predicacion/tarjeta', null, [ 'post_id' => $asp_p->ID, 'evento' => ! $asp_f['conferencia'] ] ); ?>
				<?php endforeach; ?>
			</div>
			<?php if ( $asp_paginas > 1 ) : ?>
				<nav class="asp-paginas" aria-label="<?php esc_attr_e( 'Páginas de resultados', 'asp' ); ?>">
					<?php for ( $asp_i = 1; $asp_i <= $asp_paginas; $asp_i++ ) : ?>
						<?php
						$asp_url = asp_predicaciones_url(
							[
								'buscar'      => $asp_f['buscar'],
								'conferencia' => $asp_f['conferencia'] ? (string) get_post_field( 'post_name', $asp_f['conferencia'] ) : '',
								'orador'      => $asp_f['orador'],
								'libro'       => $asp_f['libro'],
								'anio'        => $asp_f['anio'],
								'pagina'      => $asp_i > 1 ? $asp_i : 0,
							]
						);
						?>
						<?php if ( $asp_i === $asp_pagina ) : ?>
							<span class="asp-paginas__item is-actual" aria-current="page"><?php echo esc_html( (string) $asp_i ); ?></span>
						<?php else : ?>
							<a class="asp-paginas__item" href="<?php echo esc_url( $asp_url ); ?>"><?php echo esc_html( (string) $asp_i ); ?></a>
						<?php endif; ?>
					<?php endfor; ?>
				</nav>
			<?php endif; ?>
		<?php else : ?>
			<p class="asp-busqueda__vacia"><?php esc_html_e( 'No hay predicaciones con esa combinación. Probá sacando un filtro, o buscá por el apellido del orador o una palabra del título.', 'asp' ); ?></p>
		<?php endif; ?>
	</section>
<?php elseif ( ! empty( $asp_por_anio ) ) : ?>
	<?php
	/* Diez años de conferencias no entran en una sola pantalla larga: cada año
	   se pliega y el último viene abierto. Es <details> del navegador, sin
	   JavaScript, y el contenido queda en el HTML para los buscadores. */
	$asp_primero = true;
	?>
	<?php foreach ( $asp_por_anio as $asp_anio => $asp_grupo ) : ?>
		<section class="asp-container asp-section--rule asp-section--tight" id="anio-<?php echo esc_attr( (string) $asp_anio ); ?>" aria-label="<?php echo esc_attr( (string) $asp_anio ); ?>">
			<details class="asp-anio-plegable"<?php echo $asp_primero ? ' open' : ''; ?>>
				<summary class="asp-anio__num asp-anio__num--grilla">
					<h2 class="asp-anio__titulo"><?php echo esc_html( $asp_anio ? (string) $asp_anio : __( 'Sin fecha', 'asp' ) ); ?></h2>
					<span class="asp-anio__cuenta"><?php
						/* translators: %d: cantidad de predicaciones del año */
						echo esc_html( sprintf( _n( '%d predicación', '%d predicaciones', count( $asp_grupo ), 'asp' ), count( $asp_grupo ) ) );
					?></span>
				</summary>
				<div class="asp-grilla-predicaciones">
					<?php foreach ( $asp_grupo as $asp_p ) : ?>
						<?php get_template_part( 'parts/predicacion/tarjeta', null, [ 'post_id' => $asp_p->ID ] ); ?>
					<?php endforeach; ?>
				</div>
			</details>
		</section>
		<?php $asp_primero = false; ?>
	<?php endforeach; ?>
<?php else : ?>
	<div class="asp-container asp-section"><p class="asp-muted"><?php esc_html_e( 'Todavía no hay predicaciones publicadas.', 'asp' ); ?></p></div>
<?php endif; ?>
<?php
get_footer();
