<?php
/**
 * Guía · Espaciado (--sp-*), radios (--radius*) y filetes (--border-*,
 * --trazo*), como barras y muestras a su medida real.
 *
 * @package asp
 */

defined( 'ABSPATH' ) || exit;

$asp_espacios = asp_guia_lista( '/^--sp-/' );
$asp_radios   = asp_guia_lista( '/^--radius/' );
$asp_filetes  = asp_guia_lista( '/^--(border-|trazo)/' );
?>
<?php if ( $asp_espacios ) : ?>
	<div class="asp-guia__bloque">
		<h3 class="asp-guia__h3"><?php esc_html_e( 'Espaciado', 'asp' ); ?></h3>
		<ul class="asp-guia__filas" role="list">
			<?php foreach ( $asp_espacios as $asp_t ) : ?>
				<li class="asp-guia__fila asp-guia__fila--espacio">
					<span class="asp-guia__barra" style="--guia-medida: var(<?php echo esc_attr( $asp_t['nombre'] ); ?>)" aria-hidden="true"></span>
					<code class="asp-guia__nombre"><?php echo esc_html( $asp_t['nombre'] ); ?></code>
					<span class="asp-guia__valor"><?php echo esc_html( trim( $asp_t['valor'] . ' ' . ( '' !== asp_guia_rango( $asp_t['valor'] ) ? '· ' . asp_guia_rango( $asp_t['valor'] ) : '' ) ) ); ?></span>
					<?php if ( '' !== $asp_t['comentario'] ) : ?><span class="asp-guia__comentario"><?php echo esc_html( $asp_t['comentario'] ); ?></span><?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
<?php endif; ?>

<?php if ( $asp_radios || $asp_filetes ) : ?>
	<div class="asp-guia__bloque asp-guia__tablas">
		<?php if ( $asp_radios ) : ?>
			<div class="asp-guia__tabla">
				<h3 class="asp-guia__h3"><?php esc_html_e( 'Radios', 'asp' ); ?></h3>
				<ul class="asp-guia__filas" role="list">
					<?php foreach ( $asp_radios as $asp_t ) : ?>
						<li class="asp-guia__fila">
							<span class="asp-guia__radio" style="--guia-medida: var(<?php echo esc_attr( $asp_t['nombre'] ); ?>)" aria-hidden="true"></span>
							<code class="asp-guia__nombre"><?php echo esc_html( $asp_t['nombre'] ); ?></code>
							<span class="asp-guia__valor"><?php echo esc_html( $asp_t['valor'] ); ?></span>
							<?php if ( '' !== $asp_t['comentario'] ) : ?><span class="asp-guia__comentario"><?php echo esc_html( $asp_t['comentario'] ); ?></span><?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endif; ?>
		<?php if ( $asp_filetes ) : ?>
			<div class="asp-guia__tabla">
				<h3 class="asp-guia__h3"><?php esc_html_e( 'Filetes', 'asp' ); ?></h3>
				<ul class="asp-guia__filas" role="list">
					<?php foreach ( $asp_filetes as $asp_t ) : ?>
						<li class="asp-guia__fila">
							<span class="asp-guia__filete" style="--guia-medida: var(<?php echo esc_attr( $asp_t['nombre'] ); ?>)" aria-hidden="true"></span>
							<code class="asp-guia__nombre"><?php echo esc_html( $asp_t['nombre'] ); ?></code>
							<span class="asp-guia__valor"><?php echo esc_html( $asp_t['valor'] ); ?></span>
							<?php if ( '' !== $asp_t['comentario'] ) : ?><span class="asp-guia__comentario"><?php echo esc_html( $asp_t['comentario'] ); ?></span><?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endif; ?>
	</div>
<?php endif; ?>
