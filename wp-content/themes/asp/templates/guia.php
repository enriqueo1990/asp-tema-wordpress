<?php
/**
 * Guía viva del sistema de diseño (/?asp-guia). La sirve inc/guia.php,
 * solo para administradores; no es una plantilla de página del panel.
 *
 * Cada sección es una pieza de parts/guia/. Los datos los arma inc/guia.php.
 *
 * @package asp
 */

defined( 'ABSPATH' ) || exit;

$asp_guia_secciones = [
	'color'       => __( 'Color', 'asp' ),
	'tipografia'  => __( 'Tipografía', 'asp' ),
	'espaciado'   => __( 'Espaciado, radios y filetes', 'asp' ),
	'rotulos'     => __( 'Rótulos', 'asp' ),
	'botones'     => __( 'Botones y enlaces', 'asp' ),
	'componentes' => __( 'Componentes', 'asp' ),
	'herramientas' => __( 'Herramientas', 'asp' ),
];
$asp_guia_piezas = asp_guia_piezas();
if ( ! array_filter( $asp_guia_piezas ) ) {
	unset( $asp_guia_secciones['componentes'] );
}

get_header();
?>
<div class="asp-container asp-section asp-guia">
	<header class="asp-guia__cabecera">
		<span class="asp-label asp-label--acento"><?php esc_html_e( 'Solo administradores', 'asp' ); ?></span>
		<h1 class="asp-pagina__titulo"><?php esc_html_e( 'Guía de diseño', 'asp' ); ?></h1>
		<p class="asp-guia__intro"><?php esc_html_e( 'Los valores de esta página se leen de assets/css/tokens.css cada vez que se abre: si cambia un token, la guía cambia con él. Las piezas de abajo son las del sitio, con contenido real.', 'asp' ); ?></p>
		<nav class="asp-guia__indice" aria-label="<?php esc_attr_e( 'Secciones de la guía', 'asp' ); ?>">
			<ol role="list">
				<?php foreach ( $asp_guia_secciones as $asp_ancla => $asp_titulo ) : ?>
					<li><a href="#<?php echo esc_attr( $asp_ancla ); ?>"><?php echo esc_html( $asp_titulo ); ?></a></li>
				<?php endforeach; ?>
			</ol>
		</nav>
	</header>

	<?php foreach ( $asp_guia_secciones as $asp_ancla => $asp_titulo ) : ?>
		<section class="asp-guia__seccion" id="<?php echo esc_attr( $asp_ancla ); ?>" aria-labelledby="<?php echo esc_attr( $asp_ancla . '-titulo' ); ?>">
			<h2 class="asp-guia__h2" id="<?php echo esc_attr( $asp_ancla . '-titulo' ); ?>"><?php echo esc_html( $asp_titulo ); ?></h2>
			<div class="asp-guia__cuerpo">
				<?php get_template_part( 'parts/guia/' . $asp_ancla, null, [ 'piezas' => $asp_guia_piezas ] ); ?>
			</div>
		</section>
	<?php endforeach; ?>
</div>
<?php
get_footer();
