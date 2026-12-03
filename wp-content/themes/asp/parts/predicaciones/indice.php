<?php
/**
 * Predicaciones · índice de conferencias por año (rediseño del 3-12-2026).
 *
 * El corazón de la página: todas las conferencias con predicaciones, con
 * el año como columna vertebral. Cada una es un <details> nativo (sin JS)
 * con sus sesiones en el orden del programa; la de una sola sesión es un
 * enlace directo a esa predicación. Sin conferencias, la sección no se
 * imprime. Datos: inc/secciones/pred-indice.php.
 *
 * @package asp
 */

defined( 'ABSPATH' ) || exit;

$asp_grupos = asp_pind_datos();
if ( ! $asp_grupos ) {
	return;
}
$asp_anios = asp_pind_anios();
?>
<section class="asp-pind" aria-labelledby="asp-pind-titulo">
	<div class="asp-container">
		<header class="asp-pind__cabecera">
			<h2 class="asp-pind__titulo" id="asp-pind-titulo"><?php esc_html_e( 'Por conferencia', 'asp' ); ?></h2>
		</header>

		<?php if ( $asp_anios ) : ?>
			<nav class="asp-pind__anios" aria-label="<?php esc_attr_e( 'Ir al año', 'asp' ); ?>">
				<ul class="asp-pind__anios-lista">
					<?php foreach ( $asp_anios as $asp_anio ) : ?>
						<li><a class="asp-pind__anio-enlace" href="<?php echo esc_url( '#anio-' . $asp_anio ); ?>"><?php echo esc_html( (string) $asp_anio ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</nav>
		<?php endif; ?>

		<div class="asp-pind__grupos">
			<?php foreach ( $asp_grupos as $asp_grupo ) : ?>
				<section class="asp-pind__grupo"<?php echo $asp_grupo['ancla'] ? ' id="' . esc_attr( $asp_grupo['ancla'] ) . '" aria-labelledby="' . esc_attr( $asp_grupo['ancla'] . '-titulo' ) . '"' : ''; ?>>
					<?php if ( $asp_grupo['anio'] ) : ?>
						<h3 class="asp-pind__anio" id="<?php echo esc_attr( $asp_grupo['ancla'] . '-titulo' ); ?>"><?php echo esc_html( (string) $asp_grupo['anio'] ); ?></h3>
					<?php endif; ?>

					<ul class="asp-pind__lista">
						<?php foreach ( $asp_grupo['conferencias'] as $asp_conf ) : ?>
							<?php
							/* La fila: igual en el summary y en el enlace directo. */
							ob_start();
							?>
							<?php /* Sin flyer queda la banda tonal vacía, del mismo tamaño: la columna no salta. */ ?>
							<span class="asp-pind__mini" aria-hidden="true"><?php echo $asp_conf['mini']; // phpcs:ignore WordPress.Security.EscapeOutput -- <img> de wp_get_attachment_image() o ''. ?></span>
							<span class="asp-pind__titulo-conf"><?php echo esc_html( $asp_conf['titulo'] ); ?></span>
							<span class="asp-pind__datos">
								<span class="asp-pind__n"><?php echo esc_html( $asp_conf['n_texto'] ); ?></span><?php if ( '' !== $asp_conf['oradores'] ) : ?><span class="asp-pind__sep" aria-hidden="true"> · </span><span class="asp-pind__oradores"><?php echo esc_html( $asp_conf['oradores'] ); ?></span><?php endif; ?>
							</span>
							<?php if ( '' !== $asp_conf['lugar'] ) : ?>
								<span class="asp-pind__lugar"><?php echo esc_html( $asp_conf['lugar'] ); ?></span>
							<?php endif; ?>
							<?php
							$asp_fila = ob_get_clean();
							?>
							<li class="asp-pind__conf" id="<?php echo esc_attr( $asp_conf['id'] ); ?>">
								<?php if ( $asp_conf['unica'] ) : ?>
									<a class="asp-pind__fila asp-pind__fila--enlace" href="<?php echo esc_url( get_permalink( $asp_conf['unica'] ) ); ?>">
										<?php echo $asp_fila; // phpcs:ignore WordPress.Security.EscapeOutput -- armado arriba, todo escapado. ?>
										<span class="asp-pind__icono asp-pind__icono--ir" aria-hidden="true"></span>
									</a>
								<?php else : ?>
									<details class="asp-pind__det">
										<summary class="asp-pind__fila">
											<?php echo $asp_fila; // phpcs:ignore WordPress.Security.EscapeOutput -- armado arriba, todo escapado. ?>
											<span class="asp-pind__icono" aria-hidden="true"></span>
										</summary>
										<div class="asp-pind__panel">
											<ol class="asp-renglones<?php echo $asp_conf['dos_columnas'] ? ' asp-renglones--dos' : ''; ?>">
												<?php
												foreach ( $asp_conf['sesiones'] as $asp_sesion ) {
													get_template_part( 'parts/predicacion/renglon', null, [ 'post_id' => $asp_sesion ] );
												}
												?>
											</ol>
											<p class="asp-pind__acciones">
												<a class="asp-pind__accion" href="<?php echo esc_url( $asp_conf['ficha'] ); ?>"><?php esc_html_e( 'Ver la conferencia', 'asp' ); ?><span class="asp-pind__flecha" aria-hidden="true"> →</span></a>
												<a class="asp-pind__accion asp-pind__accion--sec" href="<?php echo esc_url( $asp_conf['filtrada'] ); ?>"><?php esc_html_e( 'Solo estas predicaciones', 'asp' ); ?></a>
											</p>
										</div>
									</details>
								<?php endif; ?>
							</li>
						<?php endforeach; ?>
					</ul>
				</section>
			<?php endforeach; ?>
		</div>
	</div>
</section>
