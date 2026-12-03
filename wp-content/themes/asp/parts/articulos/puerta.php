<?php
/**
 * Artículos · puerta a Predicaciones: una franja liviana entre filetes que
 * cierra la página llevando a la otra mitad del archivo. Sin predicaciones
 * publicadas no se imprime. Datos: asp_artpu_puerta()
 * (inc/secciones/art-autores.php).
 *
 * @package asp
 */

defined( 'ABSPATH' ) || exit;

$asp_puerta = asp_artpu_puerta();
if ( ! $asp_puerta ) {
	return;
}
?>
<aside class="asp-artpu" aria-labelledby="asp-artpu-rotulo">
	<div class="asp-container">
		<a class="asp-artpu__enlace" href="<?php echo esc_url( $asp_puerta['url'] ); ?>">
			<span class="asp-artpu__rotulo asp-label asp-label--acento" id="asp-artpu-rotulo"><?php esc_html_e( 'También en el archivo', 'asp' ); ?></span>
			<span class="asp-artpu__linea">
				<span class="asp-artpu__titulo"><?php esc_html_e( 'Predicaciones de nuestras conferencias', 'asp' ); ?></span>
				<span class="asp-artpu__cuenta">
					<?php
					/* translators: %s: cantidad de predicaciones publicadas */
					echo esc_html( sprintf( _n( '%s predicación', '%s predicaciones', $asp_puerta['n'], 'asp' ), number_format_i18n( $asp_puerta['n'] ) ) );
					?>
				</span>
			</span>
			<span class="asp-artpu__flecha" aria-hidden="true">→</span>
		</a>
	</div>
</aside>
