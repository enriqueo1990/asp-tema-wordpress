<?php
/**
 * Recursos, alternativa B: «Estantes». Una sola caja de búsqueda y atajos
 * por orador arriba; las conferencias como estante de flyers en la banda
 * oscura; después lo último y los artículos. Pensada para quien recuerda
 * «la conferencia de tal año» o «el que predicó tal» antes que un título.
 *
 * @package asp
 */

defined( 'ABSPATH' ) || exit;

get_header();

$asp_pagina_id  = (int) get_option( 'page_for_posts' );
$asp_titulo     = $asp_pagina_id ? get_the_title( $asp_pagina_id ) : __( 'Recursos', 'asp' );
$asp_bajada     = $asp_pagina_id ? wp_strip_all_tags( (string) get_post_field( 'post_content', $asp_pagina_id ) ) : '';
$asp_oradores   = asp_recursos_oradores_frecuentes( 10 );
$asp_confs      = asp_recursos_conferencias();
$asp_pasados    = array_sum( array_map( 'count', asp_eventos_pasados_por_anio() ) );
$asp_recientes  = asp_recursos_predicaciones_recientes( 4 );
$asp_n_predic   = (int) wp_count_posts( 'predicacion' )->publish;
$asp_destacados = asp_articulos_sueltos( 3 );
$asp_total_art  = (int) wp_count_posts( 'post' )->publish;
$asp_temas      = asp_recursos_temas();
?>
<div class="asp-container">
	<header class="asp-rv-cab asp-rv-cab--b">
		<div class="asp-stack asp-stack--3">
			<h1 class="asp-pagina__titulo"><?php echo esc_html( $asp_titulo ); ?></h1>
			<?php if ( $asp_bajada ) : ?><p class="asp-recursos__bajada"><?php echo esc_html( $asp_bajada ); ?></p><?php endif; ?>
		</div>
		<div class="asp-rv-busca">
			<?php get_search_form( [ 'recursos' => true ] ); ?>
		</div>
		<?php if ( count( $asp_oradores ) > 1 ) : ?>
			<nav class="asp-rv-atajos" aria-labelledby="rv-oradores">
				<h2 id="rv-oradores" class="asp-rv-rotulo"><?php esc_html_e( 'Por orador', 'asp' ); ?></h2>
				<ul class="asp-temas">
					<?php foreach ( $asp_oradores as $asp_nombre => $asp_n ) : ?>
						<li><a class="asp-tema" href="<?php echo esc_url( asp_predicaciones_url( [ 'orador' => (string) $asp_nombre ] ) ); ?>"><?php echo esc_html( (string) $asp_nombre ); ?> <span class="asp-tema__n"><?php echo esc_html( (string) $asp_n ); ?></span></a></li>
					<?php endforeach; ?>
					<li><a class="asp-tema asp-rv-atajos__mas" href="<?php echo esc_url( (string) get_post_type_archive_link( 'predicacion' ) . '#filtro-orador' ); ?>"><?php esc_html_e( 'Todos los oradores', 'asp' ); ?></a></li>
				</ul>
			</nav>
		<?php endif; ?>
	</header>
</div>

<?php if ( $asp_confs ) : ?>
	<div class="asp-banda-oscura">
		<section class="asp-container asp-recursos-bloque" aria-labelledby="rv-conferencias">
			<div class="asp-editorial__cab asp-cab-suelto">
				<h2 id="rv-conferencias" class="asp-seccion__titulo"><?php esc_html_e( 'Predicaciones por conferencia', 'asp' ); ?></h2>
				<a class="asp-cta-link" href="<?php echo esc_url( (string) get_post_type_archive_link( 'predicacion' ) ); ?>">
					<?php
					/* translators: %d: cantidad de predicaciones */
					echo esc_html( sprintf( __( 'Las %d predicaciones', 'asp' ), $asp_n_predic ) );
					?>
				</a>
			</div>
			<ul class="asp-rv-estante">
				<?php foreach ( $asp_confs as $asp_c ) : ?>
					<li>
						<a class="asp-rv-tapa" href="<?php echo esc_url( $asp_c['url'] ); ?>">
							<span class="asp-rv-tapa__visual">
								<?php if ( absint( get_post_meta( $asp_c['post']->ID, 'evento_flyer', true ) ) ) : ?>
									<?php get_template_part( 'parts/evento/flyer', null, [ 'post_id' => $asp_c['post']->ID, 'tamano' => 'asp-flyer-card', 'alt' => '', 'natural' => true, 'sizes' => '(min-width: 1024px) 220px, 45vw' ] ); ?>
								<?php else : ?>
									<span class="asp-rv-tapa__sin" aria-hidden="true"><?php echo esc_html( $asp_c['anio'] ? (string) $asp_c['anio'] : '' ); ?></span>
								<?php endif; ?>
							</span>
							<span class="asp-rv-tapa__titulo"><?php echo esc_html( get_the_title( $asp_c['post'] ) ); ?></span>
							<span class="asp-rv-tapa__meta">
								<?php
								echo esc_html(
									implode(
										' · ',
										array_filter(
											[
												$asp_c['anio'] ? (string) $asp_c['anio'] : '',
												/* translators: %d: cantidad de predicaciones */
												sprintf( _n( '%d predicación', '%d predicaciones', $asp_c['n'], 'asp' ), $asp_c['n'] ),
											]
										)
									)
								);
								?>
							</span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
			<?php if ( $asp_pasados > count( $asp_confs ) ) : ?>
				<p class="asp-rv-nota">
					<?php esc_html_e( 'De las otras conferencias y talleres no hay predicaciones cargadas todavía.', 'asp' ); ?>
					<a href="<?php echo esc_url( asp_url_eventos() . '#archivo' ); ?>">
						<?php
						/* translators: %d: cantidad de eventos realizados */
						echo esc_html( sprintf( __( 'Ver los %d eventos realizados', 'asp' ), $asp_pasados ) );
						?>
					</a>
				</p>
			<?php endif; ?>
		</section>
	</div>
<?php endif; ?>

<?php if ( $asp_recientes ) : ?>
	<section class="asp-container asp-recursos-bloque" aria-labelledby="rv-ultimas">
		<div class="asp-editorial__cab asp-cab-suelto">
			<h2 id="rv-ultimas" class="asp-seccion__titulo"><?php esc_html_e( 'Lo último', 'asp' ); ?></h2>
		</div>
		<div class="asp-grilla-predicaciones">
			<?php foreach ( $asp_recientes as $asp_p ) : ?>
				<?php get_template_part( 'parts/predicacion/tarjeta', null, [ 'post_id' => $asp_p->ID, 'evento' => true ] ); ?>
			<?php endforeach; ?>
		</div>
	</section>
<?php endif; ?>

<?php if ( $asp_destacados ) : ?>
	<section class="asp-container asp-recursos-bloque asp-section--rule" aria-labelledby="rv-articulos">
		<div class="asp-editorial__cab asp-cab-suelto">
			<h2 id="rv-articulos" class="asp-seccion__titulo"><?php esc_html_e( 'Artículos', 'asp' ); ?></h2>
			<a class="asp-cta-link" href="<?php echo esc_url( asp_url_articulos() ); ?>">
				<?php
				/* translators: %d: cantidad total de artículos */
				echo esc_html( sprintf( __( 'Ver los %d artículos', 'asp' ), $asp_total_art ) );
				?>
			</a>
		</div>
		<div class="asp-recursos-destacados<?php echo count( $asp_destacados ) > 1 ? '' : ' asp-recursos-destacados--solo'; ?>">
			<?php get_template_part( 'parts/articulo/destacado', null, [ 'post_id' => $asp_destacados[0]->ID ] ); ?>
			<?php if ( count( $asp_destacados ) > 1 ) : ?>
				<div class="asp-recursos-destacados__lado">
					<?php foreach ( array_slice( $asp_destacados, 1 ) as $asp_post ) : ?>
						<?php get_template_part( 'parts/articulo/tarjeta', null, [ 'post_id' => $asp_post->ID, 'variante' => 'mediana', 'fecha' => true ] ); ?>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
		<?php if ( $asp_temas ) : ?>
			<nav class="asp-rv-temas asp-rv-temas--pie" aria-label="<?php esc_attr_e( 'Artículos por tema', 'asp' ); ?>">
				<ul class="asp-temas">
					<?php foreach ( $asp_temas as $asp_tema ) : ?>
						<li><a class="asp-tema" href="<?php echo esc_url( get_category_link( $asp_tema ) ); ?>"><?php echo esc_html( $asp_tema->name ); ?> <span class="asp-tema__n"><?php echo esc_html( (string) $asp_tema->count ); ?></span></a></li>
					<?php endforeach; ?>
				</ul>
			</nav>
		<?php endif; ?>
	</section>
<?php endif; ?>
<?php
get_footer();
