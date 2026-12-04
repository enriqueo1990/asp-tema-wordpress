<?php
/**
 * Guía · Herramientas de la carpeta tools/ del repositorio, una línea cada una.
 *
 * @package asp
 */

defined( 'ABSPATH' ) || exit;

$asp_herramientas = [
	'php tools/contraste.php'                         => __( 'Verifica que cada par de color de la paleta pase AA. Un par nuevo se agrega a su lista.', 'asp' ),
	'php tools/lint-css.php'                          => __( 'Busca colores, medidas o fuentes escritos a mano fuera de tokens.css.', 'asp' ),
	'node tools/capturas.mjs URL CARPETA nombre movil' => __( 'Captura una vista a 390 × 844 (o escritorio, a 1280 × 800) y avisa si algo desborda.', 'asp' ),
];
?>
<dl class="asp-guia__herramientas">
	<?php foreach ( $asp_herramientas as $asp_cmd => $asp_texto ) : ?>
		<div class="asp-guia__herramienta">
			<dt><code><?php echo esc_html( $asp_cmd ); ?></code></dt>
			<dd><?php echo esc_html( $asp_texto ); ?></dd>
		</div>
	<?php endforeach; ?>
</dl>
