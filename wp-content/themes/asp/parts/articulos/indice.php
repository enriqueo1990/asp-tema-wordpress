<?php
/**
 * Artículos, sección 3: el índice que escala (3-12-2026). Con 11 artículos
 * es un sumario; con 100, un archivo que se consulta, sin rediseño.
 *
 * Filtros como enlaces de texto a los archivos de tema (sin JS). Los
 * autores solo entran desde seis (ASP_ARTIDX_MIN_AUTORES): con menos,
 * «Quiénes escriben» ya los nombra. En el teléfono los temas van en una
 * fila que se desliza y los autores en un desplegable «Por autor»; en
 * escritorio, columna izquierda fija con las listas. La serie destacada
 * no tiene fila en la página 1: su banda está justo arriba. Sin filas, la sección no se imprime. De la página 2 en
 * adelante es lo único de la página, así que lleva el h1.
 * Datos: asp_artidx_datos() en inc/secciones/art-indice.php.
 *
 * @package asp
 */

defined( 'ABSPATH' ) || exit;

$asp_idx = asp_artidx_datos();
if ( ! $asp_idx ) {
	return;
}
$asp_fil   = $asp_idx['filtros'];
$asp_paged = $asp_idx['actual'] > 1;
?>
<section class="asp-idx asp-container" aria-labelledby="asp-idx-titulo">
	<header class="asp-idx__cab">
		<?php if ( $asp_paged ) : ?>
			<h1 id="asp-idx-titulo" class="asp-idx__titulo asp-idx__titulo--pagina"><?php esc_html_e( 'Artículos', 'asp' ); ?></h1>
			<?php if ( ! $asp_idx['fuera'] ) : ?>
				<p class="asp-idx__pagina"><?php
					/* translators: 1: página actual, 2: total de páginas */
					echo esc_html( sprintf( __( 'Página %1$d de %2$d', 'asp' ), $asp_idx['actual'], $asp_idx['paginas'] ) );
				?></p>
			<?php endif; ?>
		<?php else : ?>
			<h2 id="asp-idx-titulo" class="asp-idx__titulo">
				<?php esc_html_e( 'Todos los artículos', 'asp' ); ?>
				<?php if ( $asp_idx['total'] ) : ?>
					<span class="asp-idx__total"><?php echo esc_html( number_format_i18n( $asp_idx['total'] ) ); ?></span>
				<?php endif; ?>
			</h2>
		<?php endif; ?>
	</header>

	<div class="asp-idx__cuerpo<?php echo ( $asp_fil['temas'] || $asp_fil['autores'] ) ? '' : ' asp-idx__cuerpo--sin-filtros'; ?>">

		<?php if ( $asp_fil['temas'] || $asp_fil['autores'] ) : ?>
			<nav class="asp-idx__filtros" aria-label="<?php esc_attr_e( 'Filtrar artículos', 'asp' ); ?>">

				<?php if ( $asp_fil['temas'] ) : ?>
					<div class="asp-idx__grupo asp-idx__grupo--temas">
						<p class="asp-idx__rotulo asp-label asp-label--acento" id="asp-idx-temas"><?php esc_html_e( 'Temas', 'asp' ); ?></p>
						<ul class="asp-idx__lista-filtros asp-idx__lista-filtros--temas" aria-labelledby="asp-idx-temas">
							<li>
								<a class="asp-idx__filtro" href="<?php echo esc_url( $asp_fil['todos']['url'] ); ?>"<?php echo $asp_fil['todos']['activo'] ? ' aria-current="page"' : ''; ?>>
									<span class="asp-idx__filtro-nombre"><?php esc_html_e( 'Todos', 'asp' ); ?></span>
									<?php if ( $asp_idx['total'] ) : ?>
										<span class="asp-idx__filtro-n"><?php echo esc_html( number_format_i18n( $asp_idx['total'] ) ); ?></span>
									<?php endif; ?>
								</a>
							</li>
							<?php foreach ( $asp_fil['temas'] as $asp_t ) : ?>
								<li>
									<a class="asp-idx__filtro" href="<?php echo esc_url( $asp_t['url'] ); ?>"<?php echo $asp_t['activo'] ? ' aria-current="page"' : ''; ?>>
										<span class="asp-idx__filtro-nombre"><?php echo esc_html( $asp_t['nombre'] ); ?></span>
										<span class="asp-idx__filtro-n"><?php echo esc_html( number_format_i18n( $asp_t['n'] ) ); ?></span>
									</a>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endif; ?>

				<?php if ( $asp_fil['autores'] ) : ?>
					<?php
					/* Dos formas del mismo grupo: desplegable en el teléfono y
					   lista abierta en escritorio. Solo una se ve a la vez. */
					ob_start();
					?>
					<?php foreach ( $asp_fil['autores'] as $asp_a ) : ?>
						<li>
							<a class="asp-idx__filtro" href="<?php echo esc_url( $asp_a['url'] ); ?>"<?php echo $asp_a['activo'] ? ' aria-current="page"' : ''; ?>>
								<span class="asp-idx__filtro-nombre"><?php echo esc_html( $asp_a['nombre'] ); ?></span>
								<span class="asp-idx__filtro-n"><?php echo esc_html( number_format_i18n( $asp_a['n'] ) ); ?></span>
							</a>
						</li>
					<?php endforeach; ?>
					<?php $asp_items_autores = (string) ob_get_clean(); ?>

					<details class="asp-idx__desplegable">
						<summary class="asp-idx__resumen-autores"><?php esc_html_e( 'Por autor', 'asp' ); ?></summary>
						<ul class="asp-idx__lista-filtros asp-idx__lista-filtros--autores">
							<?php echo $asp_items_autores; // phpcs:ignore WordPress.Security.EscapeOutput -- armado arriba con esc_url/esc_html. ?>
						</ul>
					</details>

					<div class="asp-idx__grupo asp-idx__grupo--autores">
						<p class="asp-idx__rotulo asp-label asp-label--acento" id="asp-idx-autores"><?php esc_html_e( 'Autores', 'asp' ); ?></p>
						<ul class="asp-idx__lista-filtros asp-idx__lista-filtros--autores" aria-labelledby="asp-idx-autores">
							<?php echo $asp_items_autores; // phpcs:ignore WordPress.Security.EscapeOutput -- armado arriba con esc_url/esc_html. ?>
						</ul>
					</div>
				<?php endif; ?>

			</nav>
		<?php endif; ?>

		<div class="asp-idx__principal">
			<?php if ( $asp_idx['filas'] ) : ?>
				<ul class="asp-idx__filas" role="list">
					<?php foreach ( $asp_idx['filas'] as $asp_f ) : ?>
						<li><?php get_template_part( 'parts/articulo/fila', null, [ 'datos' => $asp_f ] ); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php else : ?>
				<p class="asp-idx__vacio">
					<?php esc_html_e( 'Esta página ya no tiene artículos.', 'asp' ); ?>
					<a href="<?php echo esc_url( $asp_idx['url_inicio'] ); ?>"><?php esc_html_e( 'Volver al comienzo', 'asp' ); ?></a>
				</p>
			<?php endif; ?>

			<?php if ( '' !== $asp_idx['paginacion'] ) : ?>
				<nav class="asp-idx__paginacion" aria-label="<?php esc_attr_e( 'Páginas de artículos', 'asp' ); ?>">
					<?php echo wp_kses_post( $asp_idx['paginacion'] ); ?>
				</nav>
			<?php endif; ?>
		</div>

	</div>
</section>
