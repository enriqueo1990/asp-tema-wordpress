<?php
/**
 * Autor al pie de la ficha, sobre un filete y sin caja. Foto solo si la
 * persona tiene una. Args: autor (asp_ficha_art_autor).
 *
 * @package asp
 */

defined( 'ABSPATH' ) || exit;

$asp_a = $args['autor'] ?? null;
if ( ! $asp_a ) {
	return;
}
?>
<section class="asp-ficha-art-autor<?php echo $asp_a['foto'] ? '' : ' asp-ficha-art-autor--sin-foto'; ?>" aria-labelledby="asp-ficha-art-autor-nombre">
	<?php if ( $asp_a['foto'] ) : ?>
		<?php echo asp_persona_foto( $asp_a['persona'], 'asp-ficha-art-autor__foto', 'asp-persona' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
	<?php endif; ?>
	<div class="asp-ficha-art-autor__texto">
		<h2 id="asp-ficha-art-autor-nombre" class="asp-ficha-art-autor__nombre">
			<span class="screen-reader-text"><?php esc_html_e( 'Escribió:', 'asp' ); ?></span>
			<?php if ( $asp_a['url'] ) : ?>
				<a href="<?php echo esc_url( $asp_a['url'] ); ?>"><?php echo esc_html( $asp_a['nombre'] ); ?></a>
			<?php else : ?>
				<?php echo esc_html( $asp_a['nombre'] ); ?>
			<?php endif; ?>
		</h2>
		<?php if ( $asp_a['cargo'] ) : ?>
			<p class="asp-ficha-art-autor__cargo"><?php echo esc_html( $asp_a['cargo'] ); ?></p>
		<?php endif; ?>
		<?php if ( $asp_a['bio'] ) : ?>
			<p class="asp-ficha-art-autor__bio"><?php echo esc_html( $asp_a['bio'] ); ?></p>
		<?php endif; ?>
		<?php if ( $asp_a['otros'] > 0 && $asp_a['url'] ) : ?>
			<a class="asp-cta-link asp-ficha-art-autor__mas" href="<?php echo esc_url( $asp_a['url'] ); ?>">
				<?php
				/* translators: %d: cantidad de artículos */
				echo esc_html( sprintf( _n( 'Otro artículo suyo', 'Sus otros %d artículos', $asp_a['otros'], 'asp' ), $asp_a['otros'] ) );
				?>
			</a>
		<?php endif; ?>
	</div>
</section>
