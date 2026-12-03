<?php
/**
 * Artículos · «Quiénes escriben»: retrato (solo si hay foto), nombre,
 * cargo · iglesia y cuántos artículos escribió. Toda la fila es un enlace
 * a la ficha de la persona; el foco se ve en el nombre. Con un solo autor
 * no se imprime. Datos: asp_arta_autores() (inc/secciones/art-autores.php).
 *
 * @package asp
 */

defined( 'ABSPATH' ) || exit;

$asp_arta = asp_arta_autores();
if ( ! $asp_arta['autores'] ) {
	return;
}
?>
<section class="asp-arta" aria-labelledby="asp-arta-titulo">
	<div class="asp-container asp-arta__interior">
		<h2 class="asp-arta__titulo" id="asp-arta-titulo"><?php esc_html_e( 'Quiénes escriben', 'asp' ); ?></h2>
		<ul class="asp-arta__lista<?php echo $asp_arta['con_fotos'] ? '' : ' asp-arta__lista--sin-retratos'; ?>" role="list">
			<?php foreach ( $asp_arta['autores'] as $asp_autor ) : ?>
				<li class="asp-arta__autor<?php echo $asp_autor['foto'] ? '' : ' asp-arta__autor--sin-foto'; ?>">
					<?php if ( $asp_autor['foto'] ) : ?>
						<?php echo asp_persona_foto( $asp_autor['id'], 'asp-arta__retrato' ); // phpcs:ignore WordPress.Security.EscapeOutput -- HTML de wp_get_attachment_image. ?>
					<?php endif; ?>
					<div class="asp-arta__texto">
						<h3 class="asp-arta__nombre">
							<a class="asp-arta__enlace" href="<?php echo esc_url( $asp_autor['url'] ); ?>"><?php echo esc_html( $asp_autor['nombre'] ); ?></a>
						</h3>
						<?php if ( '' !== $asp_autor['cargo'] ) : ?>
							<p class="asp-arta__cargo"><?php echo esc_html( $asp_autor['cargo'] ); ?></p>
						<?php endif; ?>
						<p class="asp-arta__cuenta">
							<?php
							/* translators: %s: cantidad de artículos */
							echo esc_html( sprintf( _n( '%s artículo', '%s artículos', $asp_autor['n'], 'asp' ), number_format_i18n( $asp_autor['n'] ) ) );
							?>
							<span class="asp-arta__flecha" aria-hidden="true">→</span>
						</p>
					</div>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
