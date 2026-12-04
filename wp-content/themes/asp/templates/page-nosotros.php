<?php
/**
 * Template Name: Nosotros
 * Template Post Type: page
 *
 * Rediseño del 4-12-2026, para quien llega a decidir si confía: hero, un
 * mapa de la página, qué nos une, el Consejo Pastoral, Afirmaciones y
 * Negaciones (texto verbatim: se pliega, nunca se acorta) y, al final, el
 * próximo evento y los aliados. Datos y estilos en inc/nosotros.php y
 * assets/css/nosotros.css.
 *
 * @package asp
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$asp_consejo   = asp_consejo_por_pais();
	$asp_af        = asp_afirmaciones();
	$asp_pdf       = asp_afirmaciones_pdf();
	$asp_destacado = asp_evento_destacado();
	$asp_mision    = (string) get_theme_mod( 'asp_mision_texto', asp_mision_default() );
	$asp_hay_texto = asp_nosotros_hay_texto();
	$asp_mapa      = asp_nosotros_mapa( $asp_hay_texto, $asp_consejo, $asp_pdf );
	$asp_intro     = asp_afirmaciones_intro_partida();
	$asp_intro_1   = $asp_intro['primero'];
	$asp_intro     = $asp_intro['resto'];
	?>
	<section class="asp-hero asp-hero--nosotros">
		<?php echo asp_imagen_mod( 'asp_nosotros_imagen', 'asp-hero__foto', 'full', 'eager' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<div class="asp-container asp-hero__velo">
			<div class="asp-column asp-stack asp-stack--5">
				<span class="asp-label"><?php esc_html_e( 'Nosotros', 'asp' ); ?></span>
				<h1 class="asp-hero__titulo"><?php the_title(); ?></h1>
				<?php if ( $asp_mision ) : ?><p class="asp-hero__texto"><?php echo esc_html( $asp_mision ); ?></p><?php endif; ?>
			</div>
		</div>
	</section>

	<?php /* Mapa de la página: avisa desde la primera pantalla qué hay más abajo. */ ?>
	<nav class="asp-nosotros-mapa" aria-label="<?php esc_attr_e( 'En esta página', 'asp' ); ?>">
		<div class="asp-container">
			<ul>
				<?php foreach ( $asp_mapa as $asp_item ) : ?>
					<li><a class="asp-label<?php echo $asp_item['pdf'] ? ' asp-nosotros-mapa__pdf' : ''; ?>" href="<?php echo esc_url( $asp_item['url'] ); ?>"<?php echo $asp_item['pdf'] ? ' download' : ''; ?>><?php echo $asp_item['pdf'] ? asp_icono_descarga() : ''; // phpcs:ignore WordPress.Security.EscapeOutput ?><?php echo esc_html( $asp_item['texto'] ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</div>
	</nav>

	<?php if ( $asp_hay_texto ) : ?>
		<section class="asp-section asp-nosotros-une" id="que-nos-une" aria-labelledby="titulo-que-nos-une">
			<div class="asp-container"><div class="asp-column asp-stack asp-stack--5">
				<h2 id="titulo-que-nos-une" class="asp-label"><?php esc_html_e( 'Qué nos une', 'asp' ); ?></h2>
				<div class="asp-prose"><?php the_content(); ?></div>
				<figure class="asp-cita">
					<blockquote><?php esc_html_e( '«Él me amó, y se entregó a sí mismo por mí»', 'asp' ); ?></blockquote>
					<figcaption class="asp-label asp-label--muted"><?php esc_html_e( 'Gálatas 2:20', 'asp' ); ?></figcaption>
				</figure>
			</div></div>
		</section>
	<?php endif; ?>

	<?php if ( ! empty( $asp_consejo ) ) : ?>
		<section class="asp-section asp-section--rule asp-nosotros-consejo" id="consejo-pastoral" aria-labelledby="titulo-consejo">
			<div class="asp-container asp-stack asp-stack--5">
				<div class="asp-column asp-stack asp-stack--4">
					<h2 id="titulo-consejo" class="asp-label"><?php esc_html_e( 'Consejo Pastoral', 'asp' ); ?></h2>
					<p class="asp-prose"><?php esc_html_e( 'El Consejo Pastoral da dirección y cuidado al ministerio y las iniciativas del mismo.', 'asp' ); ?></p>
				</div>
				<?php /* Un consejo en Argentina y otro en Estados Unidos, según el campo «País» de cada persona (29-9-2026). */ ?>
				<?php foreach ( $asp_consejo as $asp_i => $asp_grupo ) : ?>
					<div class="asp-consejo-grupo">
						<?php if ( '' !== $asp_grupo['pais'] ) : ?>
							<h3 class="asp-consejo-grupo__pais" id="consejo-<?php echo esc_attr( (string) $asp_i ); ?>"><?php echo esc_html( $asp_grupo['pais'] ); ?></h3>
						<?php endif; ?>
						<ul class="asp-grid-consejo" role="list"<?php echo '' !== $asp_grupo['pais'] ? ' aria-labelledby="consejo-' . esc_attr( (string) $asp_i ) . '"' : ''; ?>>
							<?php foreach ( $asp_grupo['personas'] as $asp_persona ) : ?>
								<li><?php get_template_part( 'parts/persona/card', null, [ 'post_id' => $asp_persona->ID, 'sin_pais' => '' !== $asp_grupo['pais'] ] ); ?></li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endforeach; ?>
			</div>
		</section>
	<?php endif; ?>

	<section class="asp-section asp-section--rule asp-af" id="afirmaciones-y-negaciones" aria-labelledby="titulo-afirmaciones">
		<div class="asp-container">
			<div class="asp-column asp-stack asp-stack--5 asp-af__cab">
				<h2 id="titulo-afirmaciones" class="asp-seccion__titulo"><?php esc_html_e( 'Afirmaciones y Negaciones', 'asp' ); ?></h2>
				<p class="asp-af__fuente"><?php echo esc_html( $asp_af['fuente'] ); ?></p>
				<?php if ( $asp_pdf ) : ?>
					<a class="asp-btn asp-btn--secundario asp-btn--inline asp-af__pdf" href="<?php echo esc_url( $asp_pdf ); ?>" download><?php echo asp_icono_descarga(); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html( asp_afirmaciones_pdf_texto() ); ?></span></a>
				<?php endif; ?>
				<figure class="asp-cita">
					<blockquote><?php echo esc_html( $asp_af['cita'] ); ?></blockquote>
					<figcaption class="asp-label asp-label--muted"><?php echo esc_html( $asp_af['cita_ref'] ); ?></figcaption>
				</figure>
				<?php if ( $asp_intro_1 ) : ?>
					<p class="asp-prose"><?php echo esc_html( $asp_intro_1 ); ?></p>
				<?php endif; ?>
				<?php /* El resto de la introducción, plegado: entero, sin cortar. */ ?>
				<?php if ( $asp_intro ) : ?>
					<details class="asp-af__intro">
						<summary><?php esc_html_e( 'Leer la introducción completa', 'asp' ); ?></summary>
						<div class="asp-stack">
							<?php foreach ( $asp_intro as $asp_parrafo ) : ?>
								<p class="asp-prose"><?php echo esc_html( $asp_parrafo ); ?></p>
							<?php endforeach; ?>
						</div>
					</details>
				<?php endif; ?>
			</div>

			<div class="asp-af__cuerpo">
				<nav class="asp-af__indice" id="indice-afirmaciones" aria-labelledby="titulo-indice-af">
					<h3 class="asp-label" id="titulo-indice-af"><?php esc_html_e( 'Ir a un artículo', 'asp' ); ?></h3>
					<ol class="asp-indice" role="list" data-asp-af-indice>
						<?php foreach ( $asp_af['articulos'] as $asp_i => $asp_art ) : ?>
							<li><a href="#<?php echo esc_attr( asp_afirmacion_ancla( $asp_i + 1 ) ); ?>"><span class="visually-hidden"><?php esc_html_e( 'Artículo', 'asp' ); ?> </span><?php echo esc_html( asp_romano( $asp_i + 1 ) ); ?></a></li>
						<?php endforeach; ?>
					</ol>
					<?php /* Abre o pliega todos los «Negamos» del teléfono. Nace oculto: sin JavaScript no hace nada. */ ?>
					<button type="button" class="asp-af__todo" data-asp-af-todo hidden data-abrir="<?php esc_attr_e( 'Mostrar todo lo que negamos', 'asp' ); ?>" data-plegar="<?php esc_attr_e( 'Plegar lo que negamos', 'asp' ); ?>"><?php esc_html_e( 'Mostrar todo lo que negamos', 'asp' ); ?></button>
				</nav>

				<div class="asp-articulos-af">
					<?php foreach ( $asp_af['articulos'] as $asp_i => $asp_art ) : ?>
						<article class="asp-articulo-af" id="<?php echo esc_attr( asp_afirmacion_ancla( $asp_i + 1 ) ); ?>" aria-labelledby="<?php echo esc_attr( asp_afirmacion_ancla( $asp_i + 1 ) ); ?>-titulo">
							<h3 class="asp-articulo-af__num" id="<?php echo esc_attr( asp_afirmacion_ancla( $asp_i + 1 ) ); ?>-titulo"><span class="asp-label"><?php esc_html_e( 'Artículo', 'asp' ); ?></span> <strong><?php echo esc_html( asp_romano( $asp_i + 1 ) ); ?></strong></h3>
							<div class="asp-articulo-af__parte">
								<span class="asp-chip asp-chip--accent"><?php esc_html_e( 'Afirmamos', 'asp' ); ?></span>
								<p><?php echo esc_html( $asp_art['afirmamos'] ); ?></p>
							</div>
							<details class="asp-articulo-af__parte asp-articulo-af__parte--niega" data-asp-af-niega>
								<summary>
									<span class="asp-articulo-af__ver"><?php esc_html_e( 'Ver qué negamos', 'asp' ); ?></span>
									<span class="asp-chip asp-articulo-af__chip"><?php esc_html_e( 'Negamos', 'asp' ); ?></span>
								</summary>
								<p><?php echo esc_html( $asp_art['negamos'] ); ?></p>
							</details>
							<a class="asp-articulo-af__volver" href="#indice-afirmaciones"><?php esc_html_e( 'Volver al índice', 'asp' ); ?></a>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</section>

	<?php if ( $asp_destacado ) : ?>
		<?php /* Al final del recorrido: quiénes somos, quiénes nos guían, qué creemos, vení. */ ?>
		<section class="asp-section asp-section--surface asp-nosotros-evento" aria-labelledby="titulo-proximo">
			<div class="asp-container asp-stack asp-stack--5">
				<div class="asp-nosotros-evento__cab">
					<h2 id="titulo-proximo" class="asp-label"><?php esc_html_e( 'Próximo evento', 'asp' ); ?></h2>
					<a class="asp-cta-link" href="<?php echo esc_url( asp_url_eventos() ); ?>"><?php esc_html_e( 'Ver todos los eventos', 'asp' ); ?></a>
				</div>
				<div class="asp-posters--fila">
					<?php get_template_part( 'parts/evento/poster', null, [ 'post_id' => $asp_destacado->ID ] ); ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php get_template_part( 'parts/aliados-franja' ); ?>

<?php
endwhile;
get_footer();
