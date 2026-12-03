<?php
/**
 * Recursos, alternativa A: «Buscador». El filtro de predicaciones arriba de
 * todo, lo último debajo, después el índice de conferencias y al final los
 * artículos. Pensada para quien llega sabiendo qué busca.
 *
 * @package asp
 */

defined( 'ABSPATH' ) || exit;

get_header();

$asp_pagina_id = (int) get_option( 'page_for_posts' );
$asp_titulo    = $asp_pagina_id ? get_the_title( $asp_pagina_id ) : __( 'Recursos', 'asp' );
$asp_bajada    = $asp_pagina_id ? wp_strip_all_tags( (string) get_post_field( 'post_content', $asp_pagina_id ) ) : '';
$asp_n_predic  = (int) wp_count_posts( 'predicacion' )->publish;
$asp_recientes = asp_recursos_predicaciones_recientes( 8 );
$asp_confs     = asp_recursos_conferencias();
$asp_pasados   = array_sum( array_map( 'count', asp_eventos_pasados_por_anio() ) );
$asp_temas     = asp_recursos_temas();
$asp_articulos = asp_articulos_sueltos( 5 );
$asp_total_art = (int) wp_count_posts( 'post' )->publish;
?>
<div class="asp-container">
	<header class="asp-rv-cab">
		<div class="asp-stack asp-stack--3">
			<h1 class="asp-pagina__titulo"><?php echo esc_html( $asp_titulo ); ?></h1>
			<?php if ( $asp_bajada ) : ?><p class="asp-recursos__bajada"><?php echo esc_html( $asp_bajada ); ?></p><?php endif; ?>
		</div>
		<?php if ( $asp_n_predic ) : ?>
			<section class="asp-rv-buscador" aria-labelledby="rv-buscar">
				<h2 id="rv-buscar" class="asp-rv-rotulo">
					<?php
					/* translators: %d: cantidad de predicaciones */
					echo esc_html( sprintf( _n( 'Buscá entre %d predicación', 'Buscá entre %d predicaciones', $asp_n_predic, 'asp' ), $asp_n_predic ) );
					?>
				</h2>
				<?php asp_filtros_predicaciones(); ?>
			</section>
		<?php endif; ?>
		<?php if ( $asp_total_art ) : ?>
			<p class="asp-rv-otro">
				<?php esc_html_e( '¿Buscás un artículo?', 'asp' ); ?>
				<a href="<?php echo esc_url( asp_url_articulos() ); ?>">
					<?php
					/* translators: %d: cantidad de artículos */
					echo esc_html( sprintf( _n( 'Ver el artículo', 'Ver los %d artículos', $asp_total_art, 'asp' ), $asp_total_art ) );
					?>
				</a>
			</p>
		<?php endif; ?>
	</header>
</div>

<?php if ( $asp_recientes ) : ?>
	<section class="asp-container asp-recursos-bloque asp-recursos-bloque--primero" aria-labelledby="rv-ultimas">
		<div class="asp-editorial__cab asp-cab-suelto">
			<h2 id="rv-ultimas" class="asp-seccion__titulo"><?php esc_html_e( 'Últimas predicaciones', 'asp' ); ?></h2>
			<a class="asp-cta-link" href="<?php echo esc_url( (string) get_post_type_archive_link( 'predicacion' ) ); ?>"><?php esc_html_e( 'Todas, por año', 'asp' ); ?></a>
		</div>
		<div class="asp-grilla-predicaciones">
			<?php foreach ( $asp_recientes as $asp_p ) : ?>
				<?php get_template_part( 'parts/predicacion/tarjeta', null, [ 'post_id' => $asp_p->ID, 'evento' => true ] ); ?>
			<?php endforeach; ?>
		</div>
	</section>
<?php endif; ?>

<?php if ( count( $asp_confs ) > 1 ) : ?>
	<section class="asp-container asp-recursos-bloque asp-section--rule" aria-labelledby="rv-conferencias">
		<div class="asp-editorial__cab asp-cab-suelto">
			<h2 id="rv-conferencias" class="asp-seccion__titulo"><?php esc_html_e( 'Por conferencia', 'asp' ); ?></h2>
			<?php if ( $asp_pasados ) : ?>
				<a class="asp-cta-link" href="<?php echo esc_url( asp_url_eventos() . '#archivo' ); ?>">
					<?php
					/* translators: %d: cantidad de eventos realizados */
					echo esc_html( sprintf( __( 'Las %d conferencias realizadas', 'asp' ), $asp_pasados ) );
					?>
				</a>
			<?php endif; ?>
		</div>
		<ul class="asp-rv-indice">
			<?php foreach ( $asp_confs as $asp_c ) : ?>
				<li>
					<a class="asp-rv-indice__item" href="<?php echo esc_url( $asp_c['url'] ); ?>">
						<span class="asp-rv-indice__anio"><?php echo esc_html( $asp_c['anio'] ? (string) $asp_c['anio'] : '' ); ?></span>
						<span class="asp-rv-indice__titulo"><?php echo esc_html( get_the_title( $asp_c['post'] ) ); ?></span>
						<span class="asp-rv-indice__n">
							<?php
							/* translators: %d: cantidad de predicaciones */
							echo esc_html( sprintf( _n( '%d predicación', '%d predicaciones', $asp_c['n'], 'asp' ), $asp_c['n'] ) );
							?>
						</span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</section>
<?php endif; ?>

<?php if ( $asp_articulos ) : ?>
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
		<?php if ( $asp_temas ) : ?>
			<nav class="asp-rv-temas" aria-label="<?php esc_attr_e( 'Artículos por tema', 'asp' ); ?>">
				<ul class="asp-temas">
					<?php foreach ( $asp_temas as $asp_tema ) : ?>
						<li><a class="asp-tema" href="<?php echo esc_url( get_category_link( $asp_tema ) ); ?>"><?php echo esc_html( $asp_tema->name ); ?> <span class="asp-tema__n"><?php echo esc_html( (string) $asp_tema->count ); ?></span></a></li>
					<?php endforeach; ?>
				</ul>
			</nav>
		<?php endif; ?>
		<div class="asp-lista-compacta">
			<?php foreach ( $asp_articulos as $asp_post ) : ?>
				<?php get_template_part( 'parts/articulo/compacto', null, [ 'post_id' => $asp_post->ID ] ); ?>
			<?php endforeach; ?>
		</div>
	</section>
<?php endif; ?>
<?php
get_footer();
