<?php
/**
 * Guía · Color: cada --c-* (y los degradados) agrupado como en tokens.css,
 * y los pares que verifica tools/contraste.php con su relación.
 *
 * @package asp
 */

defined( 'ABSPATH' ) || exit;

$asp_secciones = asp_guia_filtrar( '/^--(c|grad)-/' );
$asp_pares     = asp_guia_pares();
?>
<?php foreach ( $asp_secciones as $asp_s ) : ?>
	<div class="asp-guia__bloque">
		<?php if ( '' !== $asp_s['titulo'] ) : ?>
			<h3 class="asp-guia__h3"><?php echo esc_html( $asp_s['titulo'] ); ?></h3>
		<?php endif; ?>
		<?php foreach ( $asp_s['grupos'] as $asp_g ) : ?>
			<?php if ( '' !== $asp_g['nota'] ) : ?>
				<p class="asp-guia__nota"><?php echo esc_html( $asp_g['nota'] ); ?></p>
			<?php endif; ?>
			<ul class="asp-guia__colores" role="list">
				<?php foreach ( $asp_g['tokens'] as $asp_t ) : ?>
					<?php
					$asp_hex = asp_guia_hex( $asp_t['nombre'] );
					$asp_es_alias = str_starts_with( $asp_t['valor'], 'var(' );
					?>
					<li class="asp-guia__color">
						<span class="asp-guia__muestra" style="--guia-muestra: var(<?php echo esc_attr( $asp_t['nombre'] ); ?>)" aria-hidden="true"></span>
						<code class="asp-guia__nombre"><?php echo esc_html( $asp_t['nombre'] ); ?></code>
						<span class="asp-guia__valor">
							<?php echo esc_html( $asp_es_alias && '' !== $asp_hex ? $asp_t['valor'] . ' · ' . $asp_hex : $asp_t['valor'] ); ?>
						</span>
						<?php if ( '' !== $asp_t['comentario'] ) : ?>
							<span class="asp-guia__comentario"><?php echo esc_html( $asp_t['comentario'] ); ?></span>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endforeach; ?>
	</div>
<?php endforeach; ?>

<?php if ( $asp_pares ) : ?>
	<div class="asp-guia__bloque">
		<h3 class="asp-guia__h3"><?php esc_html_e( 'Pares verificados', 'asp' ); ?></h3>
		<p class="asp-guia__nota"><?php esc_html_e( 'Los mismos pares que revisa tools/contraste.php, con la misma cuenta. Mínimo 4,5:1 para texto; 3:1 para bordes de campos y anillos de foco. Los velos se miden sobre blanco puro, el peor caso de una foto clara.', 'asp' ); ?></p>
		<ul class="asp-guia__pares" role="list">
			<?php foreach ( $asp_pares as $asp_p ) : ?>
				<li class="asp-guia__par">
					<span class="asp-guia__par-muestra" style="--guia-fg: var(<?php echo esc_attr( $asp_p['fg'] ); ?>); --guia-bg: var(<?php echo esc_attr( $asp_p['bg'] ); ?>)" aria-hidden="true">Aa</span>
					<span class="asp-guia__par-ratio">
						<?php echo esc_html( number_format_i18n( $asp_p['ratio'], 2 ) . ':1' ); ?>
						<span class="asp-guia__par-veredicto<?php echo $asp_p['pasa'] ? '' : ' asp-guia__par-veredicto--falla'; ?>">
							<?php echo $asp_p['pasa'] ? esc_html__( 'Pasa', 'asp' ) : esc_html__( 'No llega', 'asp' ); ?>
							<?php echo esc_html( sprintf( /* translators: %s: relación mínima */ __( '(mín. %s)', 'asp' ), number_format_i18n( $asp_p['minimo'], 1 ) ) ); ?>
						</span>
					</span>
					<span class="asp-guia__par-donde"><?php echo esc_html( $asp_p['donde'] ); ?></span>
					<code class="asp-guia__par-tokens"><?php echo esc_html( $asp_p['fg'] . ' / ' . $asp_p['bg'] ); ?></code>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
<?php endif; ?>
