<?php
/**
 * Índice de subtítulos de la ficha (solo llega con 3 o más). Args: items
 * (asp_ficha_art_indice; el nivel 2 va sangrado), forma: 'plegado' (<details> del teléfono, entre
 * la foto y el cuerpo) o 'margen' (lista de texto en el margen, escritorio).
 *
 * @package asp
 */

defined( 'ABSPATH' ) || exit;

$asp_items = (array) ( $args['items'] ?? [] );
if ( ! $asp_items ) {
	return;
}
$asp_lista = static function ( array $items ): void {
	?>
	<ol class="asp-ficha-art-indice__lista">
		<?php foreach ( $items as $asp_item ) : ?>
			<li<?php echo 2 === (int) ( $asp_item['nivel'] ?? 1 ) ? ' class="asp-ficha-art-indice__sub"' : ''; ?>><a href="#<?php echo esc_attr( $asp_item['id'] ); ?>"><?php echo esc_html( $asp_item['texto'] ); ?></a></li>
		<?php endforeach; ?>
	</ol>
	<?php
};
?>
<?php if ( 'margen' === ( $args['forma'] ?? 'plegado' ) ) : ?>
	<nav class="asp-ficha-art-indice asp-ficha-art-indice--margen" aria-labelledby="asp-ficha-art-indice-titulo">
		<h2 id="asp-ficha-art-indice-titulo" class="asp-ficha-art-indice__rotulo asp-label asp-label--acento"><?php esc_html_e( 'En este artículo', 'asp' ); ?></h2>
		<?php $asp_lista( $asp_items ); ?>
	</nav>
<?php else : ?>
	<details class="asp-ficha-art-indice asp-ficha-art-indice--plegado">
		<summary>
			<span class="asp-ficha-art-indice__titulo"><?php esc_html_e( 'En este artículo', 'asp' ); ?></span>
			<span class="asp-ficha-art-indice__cuenta">
				<?php
				/* translators: %d: cantidad de subtítulos */
				echo esc_html( sprintf( _n( '%d sección', '%d secciones', count( $asp_items ), 'asp' ), count( $asp_items ) ) );
				?>
			</span>
		</summary>
		<nav aria-label="<?php esc_attr_e( 'En este artículo', 'asp' ); ?>">
			<?php $asp_lista( $asp_items ); ?>
		</nav>
	</details>
<?php endif; ?>
