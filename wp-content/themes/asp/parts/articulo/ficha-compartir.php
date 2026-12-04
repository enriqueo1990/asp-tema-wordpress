<?php
/**
 * Compartir, al terminar el cuerpo: un solo botón con la hoja nativa del
 * teléfono (navigator.share, que incluye Instagram y WhatsApp). Donde no
 * existe, o sin JavaScript, WhatsApp y «Copiar enlace». Sin íconos de
 * colores. Args: compartir (asp_articulo_compartir), titulo.
 *
 * @package asp
 */

defined( 'ABSPATH' ) || exit;

$asp_c = $args['compartir'] ?? null;
if ( ! $asp_c ) {
	return;
}
?>
<div class="asp-ficha-art-compartir" data-asp-compartir-articulo>
	<p class="asp-tipo asp-ficha-art-compartir__rotulo"><?php esc_html_e( 'Compartí este artículo', 'asp' ); ?></p>
	<div class="asp-ficha-art-compartir__acciones">
		<button class="asp-btn asp-ficha-art-compartir__boton" type="button" data-asp-compartir-nativo data-url="<?php echo esc_attr( $asp_c['url'] ); ?>" data-titulo="<?php echo esc_attr( (string) ( $args['titulo'] ?? '' ) ); ?>" hidden><?php esc_html_e( 'Compartir', 'asp' ); ?></button>
		<a class="asp-btn asp-btn--secundario asp-ficha-art-compartir__boton" data-asp-compartir-alternativa href="<?php echo esc_url( $asp_c['whatsapp'] ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'WhatsApp', 'asp' ); ?><?php echo asp_aviso_pestana(); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
		<button class="asp-btn asp-btn--secundario asp-ficha-art-compartir__boton" data-asp-compartir-alternativa type="button" data-asp-copiar="<?php echo esc_attr( $asp_c['url'] ); ?>" data-asp-copiado="<?php esc_attr_e( 'Enlace copiado', 'asp' ); ?>" aria-live="polite" hidden><?php esc_html_e( 'Copiar enlace', 'asp' ); ?></button>
	</div>
</div>
