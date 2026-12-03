<?php
/**
 * Predicaciones · 1. Cabecera con buscador corto.
 *
 * H1, bajada con las cifras contadas en vivo y un buscador de dos
 * controles (texto y orador). Sin predicaciones: el H1 y una frase, sin
 * buscador. Lógica en inc/secciones/pred-cabecera.php.
 *
 * @package asp
 */

defined( 'ABSPATH' ) || exit;

$asp_bajada = asp_pred_cab_bajada();
?>
<header class="asp-pred-cab">
	<div class="asp-container asp-pred-cab__grilla">
		<div class="asp-pred-cab__texto-cab">
			<h1 class="asp-pred-cab__titulo"><?php esc_html_e( 'Predicaciones', 'asp' ); ?></h1>
			<?php if ( '' !== $asp_bajada ) : ?>
				<p class="asp-pred-cab__bajada"><?php echo esc_html( $asp_bajada ); ?></p>
			<?php else : ?>
				<p class="asp-pred-cab__bajada"><?php esc_html_e( 'Todavía no hay predicaciones publicadas.', 'asp' ); ?></p>
			<?php endif; ?>
		</div>
		<?php if ( '' !== $asp_bajada ) : ?>
			<?php asp_pred_cab_formulario(); ?>
		<?php endif; ?>
	</div>
</header>
