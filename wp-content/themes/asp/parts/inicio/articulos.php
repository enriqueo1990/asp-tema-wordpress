<?php
/**
 * Artículos en la banda tonal (rediseño del 4-12-2026): una lista compacta,
 * cada uno con su categoría o serie, título, autor y fecha. El último va en
 * grande solo si es reciente (asp_inicio_articulo_reciente()); si no, todos
 * en la lista.
 *
 * @package asp
 */

defined( 'ABSPATH' ) || exit;

$asp_datos     = asp_inicio_articulos();
$asp_primero   = $asp_datos['primero'];
$asp_articulos = $asp_datos['lista'];
if ( ! $asp_primero && empty( $asp_articulos ) ) {
	return;
}
?>
<section class="asp-inicio-articulos" aria-labelledby="inicio-articulos">
	<div class="asp-container">
		<h2 id="inicio-articulos" class="asp-seccion__titulo"><?php esc_html_e( 'Artículos', 'asp' ); ?></h2>
		<div class="asp-inicio-articulos__grilla<?php echo ( ! $asp_primero || empty( $asp_articulos ) ) ? ' asp-inicio-articulos__grilla--uno' : ''; ?>">
			<?php if ( $asp_primero ) : ?>
				<div class="asp-inicio-articulos__principal">
					<?php get_template_part( 'parts/articulo/destacado', null, [ 'post_id' => $asp_primero->ID ] ); ?>
				</div>
			<?php endif; ?>
			<?php if ( ! empty( $asp_articulos ) ) : ?>
				<ul class="asp-inicio-articulos__lista<?php echo $asp_primero ? '' : ' asp-inicio-articulos__lista--sola'; ?>">
					<?php foreach ( $asp_articulos as $asp_post ) :
						$asp_rotulo = asp_inicio_articulo_rotulo( $asp_post->ID );
						$asp_autor  = asp_autor_articulo( $asp_post->ID );
						?>
						<li class="asp-inicio-articulos__item">
							<?php if ( $asp_rotulo ) : ?><span class="asp-chip"><?php echo esc_html( $asp_rotulo ); ?></span><?php endif; ?>
							<h3 class="asp-inicio-articulos__titulo"><a class="asp-inicio-articulos__enlace" href="<?php echo esc_url( get_permalink( $asp_post ) ); ?>"><?php echo esc_html( get_the_title( $asp_post ) ); ?></a></h3>
							<p class="asp-inicio-articulos__meta"><?php echo esc_html( implode( ' · ', array_filter( [ $asp_autor['nombre'], asp_fecha_articulo( $asp_post->ID ) ] ) ) ); ?></p>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>
		<a class="asp-cta-link" href="<?php echo esc_url( asp_url_articulos() ); ?>"><?php esc_html_e( 'Todos los artículos', 'asp' ); ?></a>
	</div>
</section>
