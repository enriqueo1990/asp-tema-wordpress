<?php
/**
 * Formulario de búsqueda. Con el arg «recursos» (o dentro de una búsqueda
 * de Recursos) busca solo en predicaciones y artículos (inc/busqueda.php).
 *
 * @package asp
 */

defined( 'ABSPATH' ) || exit;

$asp_form_id  = wp_unique_id( 'asp-buscar-' );
$asp_recursos = ! empty( $args['recursos'] ) || ( is_search() && asp_busqueda_en_recursos() );
$asp_place    = $asp_recursos ? __( 'Tema, pasaje, orador o título', 'asp' ) : __( 'Buscar…', 'asp' );
?>
<form class="asp-form asp-buscador" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="visually-hidden" for="<?php echo esc_attr( $asp_form_id ); ?>"><?php echo esc_html( $asp_recursos ? __( 'Buscar en Recursos', 'asp' ) : __( 'Buscar', 'asp' ) ); ?></label>
	<input class="asp-buscador__campo" id="<?php echo esc_attr( $asp_form_id ); ?>" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php echo esc_attr( $asp_place ); ?>" enterkeyhint="search">
	<?php if ( $asp_recursos ) : ?>
		<input type="hidden" name="ambito" value="recursos">
	<?php endif; ?>
	<button class="asp-btn asp-buscador__boton" type="submit"><?php esc_html_e( 'Buscar', 'asp' ); ?></button>
</form>
