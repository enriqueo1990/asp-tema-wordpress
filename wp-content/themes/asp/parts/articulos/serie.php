<?php
/**
 * /recursos/articulos/ — la serie en banda oscura, como sumario de revista
 * (3-12-2026): rótulo, título, autor y minutos, la foto de la parte 1 una
 * sola vez, las partes en orden de lectura con numerales grandes y el botón
 * para empezar. Sin serie de dos partes o más, no se imprime.
 * Datos: asp_artserie_datos() en inc/secciones/art-serie.php.
 *
 * @package asp
 */

defined( 'ABSPATH' ) || exit;

$asp_s = asp_artserie_datos();
if ( ! $asp_s ) {
	return;
}
?>
<section id="<?php echo esc_attr( $asp_s['ancla'] ); ?>" class="asp-artserie<?php echo $asp_s['foto'] ? ' asp-artserie--con-foto' : ''; ?>" aria-labelledby="<?php echo esc_attr( $asp_s['titulo_id'] ); ?>">
	<div class="asp-artserie__marco">

		<?php if ( $asp_s['foto'] ) : ?>
			<div class="asp-artserie__foto"><?php echo $asp_s['foto']; // phpcs:ignore WordPress.Security.EscapeOutput -- HTML de get_the_post_thumbnail(). ?></div>
		<?php endif; ?>

		<p class="asp-label asp-label--oscuro asp-artserie__rotulo"><?php
			/* translators: %d: cantidad de partes de la serie */
			echo esc_html( sprintf( _n( 'Serie · %d parte', 'Serie · %d partes', $asp_s['n'], 'asp' ), $asp_s['n'] ) );
		?></p>

		<header class="asp-artserie__cab">
			<h2 id="<?php echo esc_attr( $asp_s['titulo_id'] ); ?>" class="asp-artserie__titulo">
				<?php if ( $asp_s['url'] ) : ?>
					<a href="<?php echo esc_url( $asp_s['url'] ); ?>"><?php echo esc_html( $asp_s['term']->name ); ?></a>
				<?php else : ?>
					<?php echo esc_html( $asp_s['term']->name ); ?>
				<?php endif; ?>
			</h2>
			<?php if ( $asp_s['autores'] || $asp_s['minutos'] ) : ?>
				<p class="asp-artserie__meta">
					<?php if ( $asp_s['autores'] ) : ?>
						<span class="asp-artserie__autor"><?php echo esc_html( $asp_s['autores'] ); ?></span>
					<?php endif; ?>
					<?php if ( $asp_s['minutos'] ) : ?>
						<span class="asp-artserie__total"><?php
							/* translators: %d: minutos de lectura de toda la serie */
							echo esc_html( sprintf( __( 'unos %d min de lectura en total', 'asp' ), $asp_s['minutos'] ) );
						?></span>
					<?php endif; ?>
				</p>
			<?php endif; ?>
			<?php if ( $asp_s['desc'] ) : ?>
				<div class="asp-artserie__desc"><?php echo wp_kses_post( $asp_s['desc'] ); ?></div>
			<?php endif; ?>
		</header>

		<ol class="asp-artserie__partes">
			<?php foreach ( $asp_s['partes'] as $asp_p ) : ?>
				<li class="asp-artserie__parte">
					<a class="asp-artserie__enlace" href="<?php echo esc_url( $asp_p['url'] ); ?>">
						<span class="asp-artserie__num" aria-hidden="true"><?php echo esc_html( $asp_p['numero'] ); ?></span>
						<span class="asp-artserie__texto">
							<span class="asp-artserie__parte-titulo"><?php echo esc_html( $asp_p['titulo'] ); ?></span>
							<?php if ( $asp_p['bajada'] ) : ?>
								<span class="asp-artserie__bajada"><?php echo esc_html( $asp_p['bajada'] ); ?></span>
							<?php endif; ?>
							<?php if ( $asp_p['minutos'] ) : ?>
								<span class="asp-artserie__min"><?php
									/* translators: %d: minutos de lectura */
									echo esc_html( sprintf( __( '%d min', 'asp' ), $asp_p['minutos'] ) );
								?></span>
							<?php endif; ?>
						</span>
					</a>
				</li>
			<?php endforeach; ?>
		</ol>

		<p class="asp-artserie__accion">
			<a class="asp-btn asp-btn--invertido asp-artserie__boton" href="<?php echo esc_url( $asp_s['primera'] ); ?>"><?php esc_html_e( 'Empezar por la parte 1', 'asp' ); ?></a>
		</p>

		<?php if ( $asp_s['otras'] ) : ?>
			<p class="asp-artserie__otras">
				<span class="asp-artserie__otras-rotulo"><?php esc_html_e( 'Otras series:', 'asp' ); ?></span>
				<?php foreach ( $asp_s['otras'] as $asp_i => $asp_o ) : ?>
					<?php echo $asp_i ? '<span aria-hidden="true"> · </span>' : ''; ?><a href="<?php echo esc_url( $asp_o['url'] ); ?>"><?php echo esc_html( $asp_o['nombre'] ); ?></a>
				<?php endforeach; ?>
			</p>
		<?php endif; ?>

	</div>
</section>
