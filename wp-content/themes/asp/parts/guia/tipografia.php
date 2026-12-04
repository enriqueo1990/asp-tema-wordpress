<?php
/**
 * Guía · Tipografía: cada --fs-* en Newsreader y en Archivo con su rango,
 * los roles de título, y las familias, interlineados, pesos y espaciados.
 *
 * El texto de muestra es el nombre del sitio: nada inventado.
 *
 * @package asp
 */

defined( 'ABSPATH' ) || exit;

$asp_muestra = get_bloginfo( 'name' );
$asp_tamanos = asp_guia_lista( '/^--fs-/' );
$asp_roles   = asp_guia_lista( '/^--(titulo|texto)-/' );
$asp_tablas  = [
	'familias'   => [ __( 'Familias', 'asp' ), asp_guia_lista( '/^--font-/' ), 'font-family' ],
	'pesos'      => [ __( 'Pesos', 'asp' ), asp_guia_lista( '/^--fw-/' ), 'font-weight' ],
	'interlinea' => [ __( 'Interlineado', 'asp' ), asp_guia_lista( '/^--lh-/' ), 'line-height' ],
	'tracking'   => [ __( 'Espaciado entre letras', 'asp' ), asp_guia_lista( '/^--tracking-/' ), 'letter-spacing' ],
];
?>
<?php if ( $asp_tamanos ) : ?>
	<div class="asp-guia__bloque">
		<h3 class="asp-guia__h3"><?php esc_html_e( 'Tamaños', 'asp' ); ?></h3>
		<p class="asp-guia__nota"><?php esc_html_e( 'Arriba en Newsreader (títulos y lectura), abajo en Archivo (rótulos e interfaz). El rango va de 390 px de ancho al tope de escritorio.', 'asp' ); ?></p>
		<ul class="asp-guia__tamanos" role="list">
			<?php foreach ( $asp_tamanos as $asp_t ) : ?>
				<?php $asp_rango = asp_guia_rango( asp_guia_resolver( $asp_t['nombre'] ) ); ?>
				<li class="asp-guia__tamano" style="--guia-fs: var(<?php echo esc_attr( $asp_t['nombre'] ); ?>)">
					<p class="asp-guia__ficha">
						<code class="asp-guia__nombre"><?php echo esc_html( $asp_t['nombre'] ); ?></code>
						<?php if ( '' !== $asp_rango ) : ?><span class="asp-guia__valor"><?php echo esc_html( $asp_rango ); ?></span><?php endif; ?>
						<?php if ( '' !== $asp_t['comentario'] ) : ?><span class="asp-guia__comentario"><?php echo esc_html( $asp_t['comentario'] ); ?></span><?php endif; ?>
					</p>
					<p class="asp-guia__serif"><?php echo esc_html( $asp_muestra ); ?></p>
					<p class="asp-guia__sans"><?php echo esc_html( $asp_muestra ); ?></p>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
<?php endif; ?>

<?php if ( $asp_roles ) : ?>
	<div class="asp-guia__bloque">
		<h3 class="asp-guia__h3"><?php esc_html_e( 'Roles', 'asp' ); ?></h3>
		<p class="asp-guia__nota"><?php esc_html_e( 'Cada pieza apunta a un rol, no a un tamaño: un retoque de jerarquía se hace en tokens.css, en una línea.', 'asp' ); ?></p>
		<ul class="asp-guia__roles" role="list">
			<?php foreach ( $asp_roles as $asp_t ) : ?>
				<li class="asp-guia__rol" style="--guia-fs: var(<?php echo esc_attr( $asp_t['nombre'] ); ?>)">
					<p class="asp-guia__ficha">
						<code class="asp-guia__nombre"><?php echo esc_html( $asp_t['nombre'] ); ?></code>
						<span class="asp-guia__valor"><?php echo esc_html( $asp_t['valor'] ); ?></span>
						<?php if ( '' !== $asp_t['comentario'] ) : ?><span class="asp-guia__comentario"><?php echo esc_html( $asp_t['comentario'] ); ?></span><?php endif; ?>
					</p>
					<p class="asp-guia__serif"><?php echo esc_html( $asp_muestra ); ?></p>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
<?php endif; ?>

<div class="asp-guia__bloque asp-guia__tablas">
	<?php foreach ( $asp_tablas as $asp_clave => [ $asp_titulo, $asp_lista, $asp_prop ] ) : ?>
		<?php if ( ! $asp_lista ) { continue; } ?>
		<div class="asp-guia__tabla asp-guia__tabla--<?php echo esc_attr( $asp_clave ); ?>">
			<h3 class="asp-guia__h3"><?php echo esc_html( $asp_titulo ); ?></h3>
			<ul class="asp-guia__filas" role="list">
				<?php foreach ( $asp_lista as $asp_t ) : ?>
					<li class="asp-guia__fila">
						<span class="asp-guia__demo asp-guia__demo--<?php echo esc_attr( $asp_clave ); ?>" style="<?php echo esc_attr( $asp_prop . ': var(' . $asp_t['nombre'] . ')' ); ?>"><?php echo esc_html( $asp_muestra ); ?></span>
						<code class="asp-guia__nombre"><?php echo esc_html( $asp_t['nombre'] ); ?></code>
						<span class="asp-guia__valor"><?php echo esc_html( $asp_t['valor'] ); ?></span>
						<?php if ( '' !== $asp_t['comentario'] ) : ?><span class="asp-guia__comentario"><?php echo esc_html( $asp_t['comentario'] ); ?></span><?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	<?php endforeach; ?>
</div>
