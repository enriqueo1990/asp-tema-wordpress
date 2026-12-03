<?php
/**
 * Predicaciones: «Lo último que se predicó». La conferencia más reciente,
 * abierta, en la única banda oscura de la página: flyer entero (si hay),
 * título, lugar y año, y sus sesiones en el orden del programa.
 * Datos: asp_pred_ultima_datos() (inc/secciones/pred-ultima.php).
 * Args opcionales: conferencia (un elemento de asp_conferencias_con_predicaciones()).
 *
 * @package asp
 */

defined( 'ABSPATH' ) || exit;

$asp_u = asp_pred_ultima_datos( $args['conferencia'] ?? null );

if ( ! $asp_u ) {
	return;
}

$asp_clases = 'asp-pred-ultima';
if ( $asp_u['flyer'] ) {
	$asp_clases .= ' asp-pred-ultima--con-flyer';
}
if ( $asp_u['apaisado'] ) {
	$asp_clases .= ' asp-pred-ultima--apaisado';
}
?>
<section class="<?php echo esc_attr( $asp_clases ); ?>" aria-labelledby="asp-pred-ultima-titulo">
	<div class="asp-container asp-pred-ultima__grilla">

		<p class="asp-label asp-label--oscuro asp-pred-ultima__rotulo"><?php esc_html_e( 'Lo último que se predicó', 'asp' ); ?></p>

		<?php if ( $asp_u['flyer'] ) : ?>
			<div class="asp-pred-ultima__flyer">
				<?php /* Atajo táctil al evento; el enlace accesible es «Ver la conferencia». */ ?>
				<a class="asp-pred-ultima__flyer-enlace" href="<?php echo esc_url( $asp_u['url_evento'] ); ?>" tabindex="-1" aria-hidden="true">
					<?php
					get_template_part(
						'parts/evento/flyer',
						null,
						[
							'post_id' => $asp_u['evento_id'],
							'natural' => true,
							'alt'     => '',
							'tamano'  => 'asp-flyer-card',
							'sizes'   => '(min-width: 1024px) 26rem, 90vw',
						]
					);
					?>
				</a>
			</div>
		<?php endif; ?>

		<div class="asp-pred-ultima__cuerpo">
			<header class="asp-pred-ultima__cabecera">
				<h2 class="asp-pred-ultima__titulo" id="asp-pred-ultima-titulo"><?php echo esc_html( $asp_u['titulo'] ); ?></h2>
				<?php if ( '' !== $asp_u['datos'] ) : ?>
					<p class="asp-pred-ultima__datos"><?php echo esc_html( $asp_u['datos'] ); ?></p>
				<?php endif; ?>
			</header>

			<ol class="asp-renglones asp-renglones--oscuro<?php echo $asp_u['dos'] ? ' asp-renglones--dos' : ''; ?> asp-pred-ultima__lista">
				<?php
				foreach ( $asp_u['sesiones'] as $asp_sesion ) {
					get_template_part( 'parts/predicacion/renglon', null, [ 'post_id' => $asp_sesion->ID ] );
				}
				?>
			</ol>

			<p class="asp-pred-ultima__acciones">
				<?php
				/* Con más de diez sesiones el enlace se ve siempre; si no, solo en
				   el teléfono, donde la lista se corta en la cuarta. */
				if ( $asp_u['recortada'] || $asp_u['recortada_movil'] ) :
					?>
					<a class="asp-btn asp-btn--invertido asp-pred-ultima__boton<?php echo $asp_u['recortada'] ? '' : ' asp-pred-ultima__accion--movil'; ?>" href="<?php echo esc_url( $asp_u['url_sesiones'] ); ?>"><?php echo esc_html( $asp_u['ver_todas'] ); ?></a>
				<?php endif; ?>
				<a class="asp-pred-ultima__accion" href="<?php echo esc_url( $asp_u['url_evento'] ); ?>"><?php esc_html_e( 'Ver la conferencia', 'asp' ); ?><span class="asp-pred-ultima__flecha" aria-hidden="true">→</span></a>
			</p>
		</div>

	</div>
</section>
