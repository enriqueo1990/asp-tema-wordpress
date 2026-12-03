<?php
/**
 * Sumario de la serie al pie de la ficha, en banda oscura corta: el único
 * lugar de la ficha donde se listan las partes. Cada parte se nombra con
 * asp_serie_parte_nombre(), igual que en la página de Artículos. La que se
 * está leyendo va marcada con aria-current; la siguiente es un botón. En
 * la última parte no hay botón. Args: serie (de asp_ficha_art_datos).
 *
 * @package asp
 */

defined( 'ABSPATH' ) || exit;

$asp_serie = $args['serie'] ?? null;
if ( ! $asp_serie ) {
	return;
}
?>
<section class="asp-ficha-art-serie" aria-labelledby="asp-ficha-art-serie-titulo">
	<p class="asp-ficha-art-serie__rotulo asp-label asp-label--oscuro">
		<?php
		/* translators: %d: cantidad de partes */
		echo esc_html( sprintf( _n( 'Serie · %d parte', 'Serie · %d partes', $asp_serie['total'], 'asp' ), $asp_serie['total'] ) );
		?>
	</p>
	<h2 id="asp-ficha-art-serie-titulo" class="asp-ficha-art-serie__titulo">
		<?php if ( $asp_serie['url'] ) : ?>
			<a href="<?php echo esc_url( $asp_serie['url'] ); ?>"><?php echo esc_html( $asp_serie['nombre'] ); ?></a>
		<?php else : ?>
			<?php echo esc_html( $asp_serie['nombre'] ); ?>
		<?php endif; ?>
	</h2>
	<ol class="asp-ficha-art-serie__lista">
		<?php foreach ( $asp_serie['items'] as $asp_item ) : ?>
			<li class="asp-ficha-art-serie__parte<?php echo $asp_item['actual'] ? ' is-actual' : ''; ?>">
				<a href="<?php echo esc_url( $asp_item['url'] ); ?>"<?php echo $asp_item['actual'] ? ' aria-current="page"' : ''; ?>>
					<span class="asp-ficha-art-serie__num" aria-hidden="true"><?php echo esc_html( $asp_item['num'] ); ?></span>
					<span class="asp-ficha-art-serie__texto">
						<?php if ( $asp_item['actual'] ) : ?>
							<span class="asp-ficha-art-serie__estas asp-label asp-label--oscuro"><?php esc_html_e( 'Estás leyendo', 'asp' ); ?></span>
						<?php endif; ?>
						<span class="asp-ficha-art-serie__parte-titulo"><?php echo esc_html( $asp_item['titulo'] ); ?></span>
						<?php if ( '' !== ( $asp_item['bajada'] ?? '' ) ) : ?>
							<span class="asp-ficha-art-serie__bajada"><?php echo esc_html( $asp_item['bajada'] ); ?></span>
						<?php endif; ?>
					</span>
				</a>
			</li>
		<?php endforeach; ?>
	</ol>
	<?php if ( $asp_serie['siguiente'] ) : ?>
		<a class="asp-btn asp-btn--invertido asp-ficha-art-serie__seguir" href="<?php echo esc_url( $asp_serie['siguiente']['url'] ); ?>" rel="next">
			<?php
			/* translators: %d: número de la parte siguiente */
			echo esc_html( sprintf( __( 'Seguir con la parte %d', 'asp' ), $asp_serie['siguiente']['n'] ) );
			?>
			<span aria-hidden="true">→</span>
		</a>
	<?php endif; ?>
</section>
