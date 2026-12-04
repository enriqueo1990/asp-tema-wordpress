<?php
/**
 * Cabecera: logo, navegación, acceso al próximo evento y menú móvil a
 * pantalla completa. En la portada con fotografía arranca transparente y
 * se vuelve sólida al hacer scroll (clase is-scrolled desde app.js).
 *
 * @package asp
 */

defined( 'ABSPATH' ) || exit;

$asp_proximo = asp_evento_destacado();
$asp_fecha   = $asp_proximo ? asp_evento_fecha_display( $asp_proximo->ID ) : null;
$asp_donar   = asp_url_donar();
/* Botón «Próximo evento» hacia la ficha, salvo donde ese evento ya está a
   la vista (inc/inicio.php). */
$asp_boton_evento = asp_cabecera_evento();
?>
<a class="asp-skip" href="#contenido"><?php esc_html_e( 'Ir al contenido', 'asp' ); ?></a>
<header class="asp-header<?php echo $asp_boton_evento ? ' asp-header--evento' : ''; ?>" data-asp-header>
	<div class="asp-container asp-header__inner">
		<?php asp_logo(); ?>

		<nav id="asp-nav" class="asp-nav" aria-label="<?php esc_attr_e( 'Navegación principal', 'asp' ); ?>">
			<?php asp_menu( 'principal' ); ?>
			<?php if ( $asp_proximo ) : ?>
				<a class="asp-nav__proximo" href="<?php echo esc_url( get_permalink( $asp_proximo ) ); ?>">
					<span class="asp-label"><?php esc_html_e( 'Próximo evento', 'asp' ); ?></span>
					<span class="asp-nav__proximo-titulo"><?php echo esc_html( get_the_title( $asp_proximo ) ); ?></span>
					<?php if ( $asp_fecha && $asp_fecha['dias'] ) : ?>
						<span class="asp-nav__proximo-fecha"><?php echo esc_html( str_replace( ' · ', '–', $asp_fecha['dias'] ) . ' ' . $asp_fecha['mes'] ); ?></span>
					<?php endif; ?>
				</a>
			<?php endif; ?>
			<?php if ( $asp_boton_evento && $asp_donar ) : ?>
				<a class="asp-nav__donar" href="<?php echo esc_url( $asp_donar ); ?>"><?php esc_html_e( 'Donar', 'asp' ); ?></a>
			<?php endif; ?>
		</nav>

		<div class="asp-header__derecha">
			<?php if ( $asp_boton_evento ) : ?>
				<a class="asp-btn asp-btn--compacto asp-header__evento" href="<?php echo esc_url( get_permalink( $asp_boton_evento ) ); ?>"><?php esc_html_e( 'Próximo evento', 'asp' ); ?><span class="visually-hidden"><?php echo esc_html( ': ' . get_the_title( $asp_boton_evento ) ); ?></span></a>
			<?php endif; ?>
			<?php if ( $asp_donar ) : ?>
				<a class="asp-btn asp-btn--compacto asp-header__donar" href="<?php echo esc_url( $asp_donar ); ?>"><?php esc_html_e( 'Donar', 'asp' ); ?></a>
			<?php endif; ?>
			<button class="asp-header__toggle" type="button" aria-expanded="false" aria-controls="asp-nav" data-asp-toggle>
				<span class="asp-header__toggle-abrir"><?php esc_html_e( 'Menú', 'asp' ); ?></span>
				<span class="asp-header__toggle-cerrar"><?php esc_html_e( 'Cerrar', 'asp' ); ?></span>
			</button>
		</div>
	</div>
</header>
