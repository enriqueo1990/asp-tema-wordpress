<?php
/**
 * Artículos, sección 1: cabecera (h1 y bajada si existe) y portada, un
 * artículo elegido. Toda la pieza es un enlace: el del título la cubre.
 * Sin imagen destacada, la portada pasa a solo texto, sin hueco.
 * Datos: asp_artp_datos() en inc/secciones/art-portada.php.
 *
 * @package asp
 */

defined( 'ABSPATH' ) || exit;

$asp_artp    = asp_artp_datos();
$asp_portada = $asp_artp['portada'];
?>
<div class="asp-artp asp-container">
	<header class="asp-artp__cabecera">
		<h1 class="asp-artp__h1"><?php esc_html_e( 'Artículos', 'asp' ); ?></h1>
		<?php if ( '' !== $asp_artp['bajada'] ) : ?>
			<p class="asp-artp__bajada"><?php echo esc_html( $asp_artp['bajada'] ); ?></p>
		<?php endif; ?>
	</header>

	<?php if ( $asp_portada ) : ?>
		<article class="asp-artp__pieza<?php echo '' === $asp_portada['imagen'] ? ' asp-artp__pieza--sin-foto' : ''; ?>">
			<?php if ( '' !== $asp_portada['imagen'] ) : ?>
				<div class="asp-artp__media">
					<?php echo $asp_portada['imagen']; // phpcs:ignore WordPress.Security.EscapeOutput -- HTML de get_the_post_thumbnail(). ?>
				</div>
			<?php endif; ?>
			<div class="asp-artp__texto">
				<?php if ( '' !== $asp_portada['tema'] ) : ?>
					<p class="asp-artp__tema asp-label asp-label--acento"><?php echo esc_html( $asp_portada['tema'] ); ?></p>
				<?php endif; ?>
				<h2 class="asp-artp__titulo">
					<a class="asp-artp__enlace" href="<?php echo esc_url( $asp_portada['url'] ); ?>"><?php echo esc_html( $asp_portada['titulo'] ); ?></a>
				</h2>
				<?php if ( '' !== $asp_portada['resumen'] ) : ?>
					<p class="asp-artp__resumen"><?php echo esc_html( $asp_portada['resumen'] ); ?></p>
				<?php endif; ?>
				<div class="asp-artp__firma">
					<?php
					get_template_part(
						'parts/articulo/firma',
						null,
						[
							'post_id' => $asp_portada['id'],
							'fecha'   => 'mes',
							'enlace'  => false,
						]
					);
					?>
				</div>
			</div>
		</article>
	<?php endif; ?>
</div>
