<?php
/**
 * Predicaciones, sección «Por orador»: índice de oradores.
 *
 * Datos en inc/secciones/pred-oradores.php. Con pocos oradores no se
 * imprime: el select de la cabecera alcanza.
 *
 * @package asp
 */

defined( 'ABSPATH' ) || exit;

$asp_o = asp_pred_oradores();
if ( ! $asp_o ) {
	return;
}
?>
<section class="asp-pred-oradores" id="por-orador" aria-labelledby="pred-oradores-titulo">
	<div class="asp-container asp-pred-oradores__grilla">

		<header class="asp-pred-oradores__cabeza">
			<h2 class="asp-pred-oradores__titulo" id="pred-oradores-titulo"><?php esc_html_e( 'Por orador', 'asp' ); ?></h2>
			<p class="asp-pred-oradores__bajada">
				<?php
				printf(
					/* translators: %s: cantidad de oradores. */
					esc_html( _n( '%s orador en nuestras conferencias. Elegí un nombre para ver todo lo que predicó.', '%s oradores en nuestras conferencias. Elegí un nombre para ver todo lo que predicó.', $asp_o['total'], 'asp' ) ),
					esc_html( number_format_i18n( $asp_o['total'] ) )
				);
				?>
			</p>
		</header>

		<div class="asp-pred-oradores__indice">

			<?php if ( $asp_o['destacados'] ) : ?>
				<ul class="asp-pred-oradores__destacados<?php echo $asp_o['con_fotos'] ? ' asp-pred-oradores__destacados--fotos' : ''; ?>">
					<?php foreach ( $asp_o['destacados'] as $asp_d ) : ?>
						<li>
							<a class="asp-pred-oradores__renglon" href="<?php echo esc_url( $asp_d['url'] ); ?>">
								<?php
								if ( $asp_o['con_fotos'] ) {
									echo asp_persona_foto( $asp_d['persona'], 'asp-pred-oradores__foto', 'thumbnail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image().
								}
								?>
								<span class="asp-pred-oradores__nombre"><?php echo esc_html( $asp_d['nombre'] ); ?></span>
								<span class="asp-pred-oradores__n" aria-hidden="true"><?php echo esc_html( number_format_i18n( $asp_d['n'] ) ); ?></span>
								<span class="screen-reader-text"><?php echo esc_html( ', ' . asp_pred_oradores_cantidad( $asp_d['n'] ) ); ?></span>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>

			<?php if ( $asp_o['resto'] ) : ?>
				<div class="asp-pred-oradores__otros">
					<?php if ( $asp_o['destacados'] ) : ?>
						<h3 class="asp-label asp-label--acento asp-pred-oradores__subrotulo"><?php esc_html_e( 'También predicaron', 'asp' ); ?></h3>
					<?php endif; ?>
					<ul class="asp-pred-oradores__resto">
						<?php
						$asp_ultimo = count( $asp_o['resto'] ) - 1;
						foreach ( $asp_o['resto'] as $asp_i => $asp_r ) :
							?>
							<li><a href="<?php echo esc_url( $asp_r['url'] ); ?>"><?php echo esc_html( $asp_r['nombre'] ); ?> <span class="asp-pred-oradores__n-chico" aria-hidden="true">(<?php echo esc_html( number_format_i18n( $asp_r['n'] ) ); ?>)</span><span class="screen-reader-text"><?php echo esc_html( ', ' . asp_pred_oradores_cantidad( $asp_r['n'] ) ); ?></span></a><?php echo $asp_i < $asp_ultimo ? '<span class="asp-pred-oradores__sep" aria-hidden="true">&nbsp;·</span>' : ''; ?></li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endif; ?>

		</div>
	</div>
</section>
