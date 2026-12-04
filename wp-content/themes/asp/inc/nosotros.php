<?php
/**
 * Nosotros (rediseño del 4-12-2026): los datos que la plantilla solo
 * imprime y su hoja de estilos, que se carga solo en esa página.
 *
 * La página está ordenada para quien llega a decidir si confía: quiénes
 * somos, quiénes nos guían, qué creemos y, al final, el próximo evento. Un
 * mapa debajo del hero avisa desde la primera pantalla que más abajo está
 * el documento de Afirmaciones y Negaciones.
 *
 * @package asp
 */

defined( 'ABSPATH' ) || exit;

/** Plantilla de la página. */
const ASP_PLANTILLA_NOSOTROS = 'templates/page-nosotros.php';

/**
 * Hoja de estilos de Nosotros, solo en Nosotros.
 *
 * @return void
 */
function asp_nosotros_estilos(): void {
	if ( ! is_page_template( ASP_PLANTILLA_NOSOTROS ) ) {
		return;
	}
	wp_enqueue_style( 'asp-nosotros', asp_asset_url( 'assets/css/nosotros.css' ), [ 'asp-components' ], asp_asset_version( 'assets/css/nosotros.css' ) );
}
add_action( 'wp_enqueue_scripts', 'asp_nosotros_estilos', 20 );

/**
 * Peso del PDF de Afirmaciones y Negaciones («180 KB»), para decirlo en el
 * botón. Vacío si no se puede saber (un link externo, por ejemplo).
 *
 * @return string
 */
function asp_afirmaciones_pdf_peso(): string {
	$subido = (string) get_theme_mod( 'asp_afirmaciones_pdf', '' );
	if ( '' !== $subido ) {
		$id   = attachment_url_to_postid( $subido );
		$ruta = $id ? (string) get_attached_file( $id ) : '';
	} else {
		$ruta = ASP_THEME_DIR . '/assets/docs/afirmaciones-y-negaciones.pdf';
	}
	if ( '' === $ruta || ! is_readable( $ruta ) ) {
		return '';
	}
	return (string) size_format( (int) filesize( $ruta ) );
}

/**
 * Texto del botón del PDF: «Descargar el documento (PDF, 180 KB)».
 *
 * @return string
 */
function asp_afirmaciones_pdf_texto(): string {
	$peso = asp_afirmaciones_pdf_peso();
	return '' !== $peso
		/* translators: %s: peso del archivo, p. ej. 180 KB */
		? sprintf( __( 'Descargar el documento (PDF, %s)', 'asp' ), $peso )
		: __( 'Descargar el documento (PDF)', 'asp' );
}

/**
 * Si la página tiene texto propio («Qué nos une»). Dentro del loop.
 *
 * @return bool
 */
function asp_nosotros_hay_texto(): bool {
	return '' !== trim( (string) get_the_content() );
}

/**
 * Introducción de Afirmaciones y Negaciones partida para mostrarla: el
 * primer párrafo a la vista y el resto plegado. Entera, sin cortar.
 *
 * @return array{primero:string,resto:string[]}
 */
function asp_afirmaciones_intro_partida(): array {
	$intro = asp_afirmaciones()['introduccion'];
	return [
		'primero' => (string) array_shift( $intro ),
		'resto'   => $intro,
	];
}

/**
 * Mapa de la página, debajo del hero: un enlace por bloque que existe.
 * El PDF va directo al archivo.
 *
 * @param bool   $hay_texto Si la página tiene «Qué nos une».
 * @param array  $consejo   Grupos de asp_consejo_por_pais().
 * @param string $pdf       URL del PDF, o vacío.
 * @return array<int, array{texto:string,url:string,pdf:bool}>
 */
function asp_nosotros_mapa( bool $hay_texto, array $consejo, string $pdf ): array {
	$mapa = [];
	if ( $hay_texto ) {
		$mapa[] = [ 'texto' => __( 'Qué nos une', 'asp' ), 'url' => '#que-nos-une', 'pdf' => false ];
	}
	if ( ! empty( $consejo ) ) {
		$mapa[] = [ 'texto' => __( 'Consejo Pastoral', 'asp' ), 'url' => '#consejo-pastoral', 'pdf' => false ];
	}
	$mapa[] = [ 'texto' => __( 'Lo que creemos', 'asp' ), 'url' => '#afirmaciones-y-negaciones', 'pdf' => false ];
	if ( '' !== $pdf ) {
		$mapa[] = [ 'texto' => __( 'Descargar el PDF', 'asp' ), 'url' => $pdf, 'pdf' => true ];
	}
	return $mapa;
}
