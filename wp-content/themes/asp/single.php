<?php
/**
 * Artículo (rediseño del 3-12-2026): una línea con la vuelta a Artículos
 * y la serie (o el tema), título, bajada (solo si es una bajada de verdad), firma y la foto
 * después de la firma. Cuerpo en una columna de lectura; en escritorio, el
 * índice de subtítulos va en el margen, sin caja (la serie no: ya está
 * arriba y en la banda del pie). Al pie,
 * compartir, el sumario de la serie, el autor y «Seguí leyendo».
 * Los datos salen de inc/secciones/art-ficha.php.
 *
 * @package asp
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$asp_id = get_the_ID();
	$asp_f  = asp_ficha_art_datos( $asp_id );
	?>
	<div class="asp-container">
		<article class="asp-ficha-art<?php echo $asp_f['con_margen'] ? ' asp-ficha-art--con-margen' : ''; ?>">
			<header class="asp-ficha-art__cabecera">
				<?php if ( $asp_f['ruta'] ) : ?>
					<nav class="asp-ficha-art__ruta" aria-label="<?php esc_attr_e( 'Estás en', 'asp' ); ?>">
						<ol class="asp-ficha-art__ruta-lista asp-label asp-label--acento">
							<?php foreach ( $asp_f['ruta'] as $asp_paso ) : ?>
								<li>
									<?php if ( '' !== $asp_paso['url'] ) : ?>
										<a href="<?php echo esc_url( $asp_paso['url'] ); ?>"><?php echo esc_html( $asp_paso['texto'] ); ?></a>
									<?php else : ?>
										<span><?php echo esc_html( $asp_paso['texto'] ); ?></span>
									<?php endif; ?>
								</li>
							<?php endforeach; ?>
						</ol>
					</nav>
				<?php endif; ?>
				<h1 class="asp-ficha-art__titulo"><?php the_title(); ?></h1>
				<?php if ( $asp_f['bajada'] ) : ?>
					<p class="asp-ficha-art__bajada"><?php echo esc_html( $asp_f['bajada'] ); ?></p>
				<?php endif; ?>
				<div class="asp-ficha-art__firma">
					<?php get_template_part( 'parts/articulo/firma', null, [ 'post_id' => $asp_id, 'fecha' => 'completa', 'enlace' => true ] ); ?>
				</div>
			</header>

			<?php if ( $asp_f['foto'] ) : ?>
				<figure class="asp-ficha-art__foto">
					<?php echo $asp_f['foto']['img']; // phpcs:ignore WordPress.Security.EscapeOutput -- wp_get_attachment_image. ?>
					<?php if ( '' !== $asp_f['foto']['pie'] ) : ?>
						<figcaption class="asp-ficha-art__pie"><?php echo esc_html( $asp_f['foto']['pie'] ); ?></figcaption>
					<?php endif; ?>
				</figure>
			<?php endif; ?>

			<div class="asp-ficha-art__lectura">
				<div class="asp-ficha-art__cuerpo">
					<?php get_template_part( 'parts/articulo/ficha-indice', null, [ 'items' => $asp_f['indice'], 'forma' => 'plegado' ] ); ?>
					<div class="asp-prose asp-prose--articulo asp-ficha-art__prosa"><?php the_content(); ?></div>
					<?php get_template_part( 'parts/articulo/ficha-compartir', null, [ 'compartir' => $asp_f['compartir'], 'titulo' => $asp_f['titulo'] ] ); ?>
				</div>

				<?php if ( $asp_f['con_margen'] ) : ?>
					<aside class="asp-ficha-art__margen" aria-label="<?php esc_attr_e( 'Índice del artículo', 'asp' ); ?>">
						<?php get_template_part( 'parts/articulo/ficha-indice', null, [ 'items' => $asp_f['indice'], 'forma' => 'margen' ] ); ?>
					</aside>
				<?php endif; ?>
			</div>

			<footer class="asp-ficha-art__pie-articulo">
				<?php get_template_part( 'parts/articulo/ficha-serie', null, [ 'serie' => $asp_f['serie'] ] ); ?>
				<?php get_template_part( 'parts/articulo/ficha-autor', null, [ 'autor' => $asp_f['autor'] ] ); ?>
			</footer>
		</article>
	</div>

	<?php get_template_part( 'parts/articulo/ficha-seguir', null, [ 'filas' => $asp_f['relacionados'] ] ); ?>
<?php
endwhile;
get_footer();
