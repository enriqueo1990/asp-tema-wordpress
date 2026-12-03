<?php
/**
 * Predicaciones · 5. Resultados (con búsqueda o filtro).
 *
 * Cantidad y chips de los filtros activos (cada una quita el suyo), y los
 * resultados agrupados por conferencia con el renglón de sesión. Con una
 * conferencia sola como filtro, la conferencia va en grande y las sesiones
 * numeradas en el orden del programa. Con filtro de orador y ficha con
 * foto, un aside con la persona. Desde 1024 cada grupo es una grilla de
 * dos pistas: a la izquierda (--w-col-cabeza) flyer, título y año·lugar; a
 * la derecha, las sesiones. Sin resultados, debajo del mensaje siguen el
 * índice y los oradores para no dejar un callejón sin salida. Lógica en
 * inc/secciones/pred-cabecera.php.
 *
 * @package asp
 */

defined( 'ABSPATH' ) || exit;

$asp_r    = asp_pred_res_datos();
$asp_solo = $asp_r['solo_conferencia'];
$asp_pers = $asp_r['persona'];
?>
<section class="asp-pred-res" aria-labelledby="pred-resultados">
	<div class="asp-container asp-pred-res__grilla<?php echo $asp_pers ? ' asp-pred-res__grilla--con-aside' : ''; ?>">

		<?php if ( $asp_pers ) : ?>
			<aside class="asp-pred-res__persona" aria-label="<?php esc_attr_e( 'Sobre el orador', 'asp' ); ?>">
				<a class="asp-pred-res__persona-enlace" href="<?php echo esc_url( (string) get_permalink( $asp_pers ) ); ?>">
					<?php echo asp_persona_foto( $asp_pers->ID, 'asp-pred-res__persona-foto', 'asp-persona' ); // phpcs:ignore WordPress.Security.EscapeOutput -- HTML de wp_get_attachment_image. ?>
					<span class="asp-pred-res__persona-texto">
						<span class="asp-pred-res__persona-nombre"><?php echo esc_html( get_the_title( $asp_pers ) ); ?></span>
						<?php $asp_cargo = asp_persona_cargo_iglesia( $asp_pers->ID ); ?>
						<?php if ( '' !== $asp_cargo ) : ?>
							<span class="asp-pred-res__persona-cargo"><?php echo esc_html( $asp_cargo ); ?></span>
						<?php endif; ?>
						<span class="asp-pred-res__persona-link"><?php esc_html_e( 'Ver su ficha', 'asp' ); ?> <span aria-hidden="true">→</span></span>
					</span>
				</a>
			</aside>
		<?php endif; ?>

		<div class="asp-pred-res__principal">
			<div class="asp-pred-res__filtros">
				<p class="asp-label asp-label--acento asp-pred-res__filtros-rotulo" id="pred-filtros-rotulo"><?php esc_html_e( 'Filtrando por', 'asp' ); ?></p>
				<ul class="asp-pred-res__chips" aria-labelledby="pred-filtros-rotulo">
					<?php foreach ( $asp_r['chips'] as $asp_chip ) : ?>
						<li>
							<a class="asp-pred-res__chip" href="<?php echo esc_url( $asp_chip['url'] ); ?>">
								<span class="screen-reader-text"><?php
									/* translators: %s: tipo de filtro (Orador, Año…) */
									echo esc_html( sprintf( __( 'Quitar filtro %s:', 'asp' ), $asp_chip['tipo'] ) );
								?> </span>
								<span class="asp-pred-res__chip-texto"><?php echo esc_html( $asp_chip['texto'] ); ?></span>
								<span class="asp-pred-res__chip-x" aria-hidden="true">×</span>
							</a>
						</li>
					<?php endforeach; ?>
					<?php if ( count( $asp_r['chips'] ) > 1 ) : ?>
						<li><a class="asp-pred-res__limpiar" href="<?php echo esc_url( $asp_r['limpiar'] ); ?>"><?php esc_html_e( 'Limpiar todo', 'asp' ); ?></a></li>
					<?php endif; ?>
				</ul>
			</div>

			<?php if ( ! $asp_r['total'] ) : ?>
				<div class="asp-pred-res__vacio">
					<h2 class="asp-pred-res__cuenta" id="pred-resultados"><?php esc_html_e( 'Ninguna predicación', 'asp' ); ?></h2>
					<p class="asp-pred-res__vacio-texto"><?php echo esc_html( $asp_r['vacio_texto'] ); ?></p>
					<a class="asp-pred-res__volver" href="<?php echo esc_url( $asp_r['volver'] ); ?>"><span aria-hidden="true">←</span> <?php esc_html_e( 'Ver todas las predicaciones', 'asp' ); ?></a>
				</div>

			<?php elseif ( $asp_solo ) : ?>
				<div class="asp-pred-res__solo">
				<header class="asp-pred-res__conf">
					<?php if ( $asp_solo['flyer'] ) : ?>
						<a class="asp-pred-res__conf-flyer" href="<?php echo esc_url( $asp_solo['ficha'] ); ?>" tabindex="-1" aria-hidden="true">
							<?php get_template_part( 'parts/evento/flyer', null, [ 'post_id' => $asp_solo['evento'], 'tamano' => 'asp-flyer-card', 'alt' => '', 'sizes' => '(min-width: 1024px) 14rem, 6.5rem' ] ); ?>
						</a>
					<?php endif; ?>
					<div class="asp-pred-res__conf-texto">
						<?php $asp_meta = asp_pred_res_grupo_meta( $asp_solo ); ?>
						<?php if ( '' !== $asp_meta ) : ?>
							<p class="asp-pred-res__conf-meta"><?php echo esc_html( $asp_meta ); ?></p>
						<?php endif; ?>
						<h2 class="asp-pred-res__conf-titulo" id="pred-resultados"><?php echo esc_html( $asp_solo['titulo'] ); ?></h2>
						<p class="asp-pred-res__conf-cuenta"><?php
							/* translators: %d: cantidad de sesiones */
							echo esc_html( sprintf( _n( '%d sesión, en el orden del programa', '%d sesiones, en el orden del programa', $asp_r['total'], 'asp' ), $asp_r['total'] ) );
						?></p>
						<a class="asp-pred-res__conf-link" href="<?php echo esc_url( $asp_solo['ficha'] ); ?>"><?php esc_html_e( 'Ver la conferencia', 'asp' ); ?> <span aria-hidden="true">→</span></a>
					</div>
				</header>
				<?php
				/* El contador CSS sigue la numeración cuando la conferencia
				   se parte en páginas. */
				$asp_desde = $asp_r['inicio'];
				?>
				<ol class="asp-renglones asp-pred-res__lista"<?php echo $asp_desde ? ' start="' . esc_attr( (string) ( $asp_desde + 1 ) ) . '" style="counter-reset: asp-sesion ' . esc_attr( (string) $asp_desde ) . '"' : ''; ?>>
					<?php foreach ( $asp_solo['items'] as $asp_p ) : ?>
						<?php get_template_part( 'parts/predicacion/renglon', null, [ 'post_id' => $asp_p->ID ] ); ?>
					<?php endforeach; ?>
				</ol>
				</div>

			<?php else : ?>
				<h2 class="asp-pred-res__cuenta" id="pred-resultados"><?php
					/* translators: %s: cantidad de predicaciones */
					echo esc_html( sprintf( _n( '%s predicación', '%s predicaciones', $asp_r['total'], 'asp' ), number_format_i18n( $asp_r['total'] ) ) );
				?><?php if ( $asp_r['paginas'] > 1 ) : ?> <span class="asp-pred-res__pagina"><?php
					/* translators: 1: página actual, 2: total de páginas */
					echo esc_html( sprintf( __( '· página %1$d de %2$d', 'asp' ), $asp_r['pagina'], $asp_r['paginas'] ) );
				?></span><?php endif; ?></h2>

				<?php foreach ( $asp_r['grupos'] as $asp_g ) : ?>
					<section class="asp-pred-res__grupo">
						<header class="asp-pred-res__grupo-cab">
							<?php if ( $asp_g['ficha'] ) : ?>
								<a class="asp-pred-res__grupo-enlace" href="<?php echo esc_url( $asp_g['ficha'] ); ?>">
							<?php else : ?>
								<div class="asp-pred-res__grupo-enlace">
							<?php endif; ?>
								<?php /* La caja va siempre, vacía y tonal sin flyer: así el título no salta de un grupo a otro. */ ?>
								<div class="asp-pred-res__grupo-flyer" aria-hidden="true">
									<?php if ( $asp_g['flyer'] ) : ?>
										<?php get_template_part( 'parts/evento/flyer', null, [ 'post_id' => $asp_g['evento'], 'tamano' => 'asp-flyer-card', 'alt' => '', 'sizes' => '(min-width: 1024px) 6.5rem, 3rem' ] ); ?>
									<?php endif; ?>
								</div>
								<div class="asp-pred-res__grupo-texto">
									<h3 class="asp-pred-res__grupo-titulo"><?php echo esc_html( $asp_g['titulo'] ); ?><?php if ( $asp_g['sigue'] ) : ?> <span class="asp-pred-res__sigue"><?php esc_html_e( '(sigue)', 'asp' ); ?></span><?php endif; ?></h3>
									<?php $asp_meta = asp_pred_res_grupo_meta( $asp_g ); ?>
									<?php if ( '' !== $asp_meta ) : ?>
										<span class="asp-pred-res__grupo-meta"><?php echo esc_html( $asp_meta ); ?></span>
									<?php endif; ?>
								</div>
							<?php if ( $asp_g['ficha'] ) : ?>
								</a>
							<?php else : ?>
								</div>
							<?php endif; ?>
						</header>
						<ul class="asp-renglones asp-pred-res__lista">
							<?php foreach ( $asp_g['items'] as $asp_p ) : ?>
								<?php get_template_part( 'parts/predicacion/renglon', null, [ 'post_id' => $asp_p->ID, 'sin_orador' => $asp_r['sin_orador'] ] ); ?>
							<?php endforeach; ?>
						</ul>
					</section>
				<?php endforeach; ?>
			<?php endif; ?>

			<?php if ( $asp_r['paginacion'] ) : ?>
				<nav class="asp-paginas asp-pred-res__paginas" aria-label="<?php esc_attr_e( 'Páginas de resultados', 'asp' ); ?>">
					<?php foreach ( $asp_r['paginacion'] as $asp_pag ) : ?>
						<?php if ( $asp_pag['actual'] ) : ?>
							<span class="asp-paginas__item is-actual" aria-current="page"><?php echo esc_html( (string) $asp_pag['n'] ); ?></span>
						<?php else : ?>
							<a class="asp-paginas__item" href="<?php echo esc_url( $asp_pag['url'] ); ?>"><?php echo esc_html( (string) $asp_pag['n'] ); ?></a>
						<?php endif; ?>
					<?php endforeach; ?>
				</nav>
			<?php endif; ?>
		</div>
	</div>
</section>
<?php
/* Sin resultados: el índice y los oradores (cada uno se omite solo si no
   tiene datos), para seguir buscando sin volver atrás. */
if ( ! $asp_r['total'] ) {
	get_template_part( 'parts/predicaciones/indice' );
	get_template_part( 'parts/predicaciones/oradores' );
}
