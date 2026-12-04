<?php
/**
 * Oradores en el cartel y el destacado de /eventos/: caras superpuestas
 * (decorativas: los nombres van escritos al lado) y los nombres en una
 * línea. Sin oradores no se imprime nada. Args: post_id.
 *
 * @package asp
 */

defined( 'ABSPATH' ) || exit;

$asp_oradores = asp_evento_oradores_mini( (int) ( $args['post_id'] ?? get_the_ID() ) );
if ( ! $asp_oradores ) {
	return;
}
?>
<p class="asp-oradores-mini">
	<?php if ( $asp_oradores['caras'] ) : ?>
		<span class="asp-oradores-mini__caras" aria-hidden="true"><?php echo implode( '', $asp_oradores['caras'] ); // phpcs:ignore WordPress.Security.EscapeOutput -- HTML de asp_persona_foto, ya escapado. ?></span>
	<?php endif; ?>
	<span class="asp-oradores-mini__nombres"><?php echo esc_html( $asp_oradores['nombres'] ); ?></span>
</p>
