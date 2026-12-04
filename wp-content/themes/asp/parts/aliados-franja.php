<?php
/**
 * Franja de aliados antes del pie (inicio y Nosotros, 2-10-2026): el rótulo
 * y una fila de logos, cada uno con link al sitio del aliado. Solo aliados
 * con logo; sin ninguno, no hay franja. Ver asp_aliados_franja().
 * Desde el 4-12-2026 el inicio la lleva dentro de Quiénes somos
 * (variante «somos»: alineada a la izquierda, rótulo h3).
 *
 * Args: variante (franja|somos).
 *
 * @package asp
 */

defined( 'ABSPATH' ) || exit;

$asp_somos   = 'somos' === ( $args['variante'] ?? 'franja' );
$asp_id      = $asp_somos ? 'aliados-somos' : 'aliados-franja';
$asp_nivel   = $asp_somos ? 'h3' : 'h2';
$asp_aliados = asp_aliados_franja();
if ( empty( $asp_aliados['con_logo'] ) && empty( $asp_aliados['sin_logo'] ) ) {
	return;
}
?>
<section class="asp-aliados-franja<?php echo $asp_somos ? ' asp-aliados-franja--somos' : ''; ?>" aria-labelledby="<?php echo esc_attr( $asp_id ); ?>">
	<div class="<?php echo $asp_somos ? '' : 'asp-container '; ?>asp-aliados-franja__fila">
		<<?php echo esc_html( $asp_nivel ); ?> id="<?php echo esc_attr( $asp_id ); ?>" class="asp-label"><?php esc_html_e( 'Aliados', 'asp' ); ?></<?php echo esc_html( $asp_nivel ); ?>>
		<?php if ( ! empty( $asp_aliados['con_logo'] ) ) : ?>
			<ul class="asp-aliados-franja__lista">
				<?php foreach ( $asp_aliados['con_logo'] as $asp_a ) : ?>
					<li<?php echo $asp_a['proporcion'] ? ' style="--logo-proporcion: ' . esc_attr( (string) $asp_a['proporcion'] ) . '"' : ''; ?>>
						<?php if ( $asp_a['url'] ) : ?>
							<a class="asp-aliados-franja__enlace" href="<?php echo esc_url( $asp_a['url'] ); ?>" target="_blank" rel="noopener"><?php echo $asp_a['logo']; // phpcs:ignore WordPress.Security.EscapeOutput ?><?php echo asp_aviso_pestana(); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
						<?php else : ?>
							<?php echo $asp_a['logo']; // phpcs:ignore WordPress.Security.EscapeOutput ?>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
		<?php if ( ! empty( $asp_aliados['sin_logo'] ) ) : ?>
			<?php asp_inicio_falta( sprintf( /* translators: %s: nombres de aliados */ __( 'el logo de %s (no aparecen en la franja hasta tenerlo)', 'asp' ), implode( ', ', $asp_aliados['sin_logo'] ) ), __( 'Aliados → cada aliado → Logo', 'asp' ) ); ?>
		<?php endif; ?>
	</div>
</section>
