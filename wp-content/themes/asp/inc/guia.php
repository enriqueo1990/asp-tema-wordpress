<?php
/**
 * Guía viva del sistema de diseño: /?asp-guia (o /?asp_guia=1).
 *
 * Una vista del front, privada, para quien administra el tema: los tokens
 * de assets/css/tokens.css leídos en el momento (así la guía no queda
 * desactualizada), los rótulos y botones del sistema y las piezas reales
 * del sitio armadas con contenido de la base.
 *
 * No es una página del panel ni tiene entrada en la base: la sirve el tema,
 * no hay nada que replicar en producción. Sin la capacidad
 * edit_theme_options (administrador) es un 404 común. No se indexa, no
 * entra al sitemap y nada del sitio público enlaza acá; se llega desde
 * Apariencia → «Guía de diseño».
 *
 * @package asp
 */

defined( 'ABSPATH' ) || exit;

/** Capacidad para ver la guía: la del administrador, no la de editor_eventos. */
const ASP_GUIA_CAPACIDAD = 'edit_theme_options';

/**
 * ¿La petición pide la guía? Acepta ?asp-guia (sin valor) y ?asp_guia=1,
 * solo en la raíz del sitio: en cualquier otra URL (REST, feeds, fichas) el
 * parámetro se ignora y la petición sigue su curso normal.
 *
 * @return bool
 */
function asp_guia_pedida(): bool {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- solo decide qué vista mostrar.
	if ( ! isset( $_GET['asp-guia'] ) && ! isset( $_GET['asp_guia'] ) ) {
		return false;
	}
	$ruta = (string) wp_parse_url( esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ?? '' ) ), PHP_URL_PATH );
	$raiz = (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH );
	return untrailingslashit( $ruta ) === untrailingslashit( $raiz );
}

/**
 * Traduce el pedido a una variable de consulta propia. Sin permiso, el
 * 404 de WordPress: estado 404 y la plantilla 404.php del tema.
 *
 * @param array<string,mixed> $vars Variables de la consulta.
 * @return array<string,mixed>
 */
function asp_guia_request( array $vars ): array {
	if ( ! asp_guia_pedida() ) {
		return $vars;
	}
	if ( ! current_user_can( ASP_GUIA_CAPACIDAD ) ) {
		return [ 'error' => '404' ];
	}
	return [ 'asp_guia' => '1' ];
}
add_filter( 'request', 'asp_guia_request' );

/**
 * Sin permiso, el 404 del tema se imprime acá mismo: si no, el mapa de
 * redirecciones del blog viejo (inc/redirects.php, «/» → /recursos/)
 * convertiría el 404 en un 301 y delataría que la ruta existe.
 *
 * @return void
 */
function asp_guia_404(): void {
	if ( ! asp_guia_pedida() || current_user_can( ASP_GUIA_CAPACIDAD ) ) {
		return;
	}
	global $wp_query;
	$wp_query->set_404();
	status_header( 404 );
	nocache_headers();
	$plantilla = get_404_template();
	if ( $plantilla ) {
		include $plantilla;
	}
	exit;
}
add_action( 'template_redirect', 'asp_guia_404', 0 );

/**
 * ¿Estamos en la guía (con permiso)?
 *
 * @return bool
 */
function asp_es_guia(): bool {
	return '1' === (string) get_query_var( 'asp_guia' ) && current_user_can( ASP_GUIA_CAPACIDAD );
}

/**
 * Sin otra variable WordPress la tomaría por la página de entradas: ni
 * menú marcado, ni canónica, ni consulta de artículos.
 *
 * @param WP_Query $q Consulta.
 * @return void
 */
function asp_guia_consulta( WP_Query $q ): void {
	if ( $q->is_main_query() && '1' === (string) $q->get( 'asp_guia' ) ) {
		$q->is_home = false;
		$q->set( 'posts_per_page', 1 );
		$q->set( 'no_found_rows', true );
	}
}
add_action( 'parse_query', 'asp_guia_consulta' );

/**
 * Que no termine en 404 por no tener entradas.
 *
 * @param bool $saltear Valor previo.
 * @return bool
 */
function asp_guia_sin_404( bool $saltear ): bool {
	return asp_es_guia() ? true : $saltear;
}
add_filter( 'pre_handle_404', 'asp_guia_sin_404' );

/**
 * Plantilla de la guía. Además, que ningún caché guarde la vista.
 *
 * @param string $plantilla Ruta que eligió WordPress.
 * @return string
 */
function asp_guia_plantilla( string $plantilla ): string {
	if ( ! asp_es_guia() ) {
		return $plantilla;
	}
	nocache_headers();
	return locate_template( 'templates/guia.php' ) ?: $plantilla;
}
add_filter( 'template_include', 'asp_guia_plantilla' );

/**
 * Sin redirección canónica.
 *
 * @param string|false $url URL canónica propuesta.
 * @return string|false
 */
function asp_guia_canonica( $url ) {
	return asp_guia_pedida() ? false : $url;
}
add_filter( 'redirect_canonical', 'asp_guia_canonica' );

/**
 * No se indexa ni se siguen sus enlaces.
 *
 * @param array<string,bool|string> $robots Directivas.
 * @return array<string,bool|string>
 */
function asp_guia_robots( array $robots ): array {
	if ( asp_es_guia() ) {
		$robots['noindex']  = true;
		$robots['nofollow'] = true;
		unset( $robots['follow'], $robots['max-image-preview'] );
	}
	return $robots;
}
add_filter( 'wp_robots', 'asp_guia_robots', 20 );

/**
 * Título de la pestaña.
 *
 * @param array<string,string> $partes Partes del título.
 * @return array<string,string>
 */
function asp_guia_titulo( array $partes ): array {
	if ( asp_es_guia() ) {
		$partes['title'] = __( 'Guía de diseño', 'asp' );
	}
	return $partes;
}
add_filter( 'document_title_parts', 'asp_guia_titulo', 30 );

/**
 * Hoja de la guía, solo en esta vista. Trae también la de Artículos: la
 * fila de artículo se muestra con sus estilos reales.
 *
 * @return void
 */
function asp_guia_estilos(): void {
	if ( ! asp_es_guia() ) {
		return;
	}
	wp_enqueue_style( 'asp-articulos', asp_asset_url( 'assets/css/articulos.css' ), [ 'asp-components' ], asp_asset_version( 'assets/css/articulos.css' ) );
	wp_enqueue_style( 'asp-guia', asp_asset_url( 'assets/css/guia.css' ), [ 'asp-components', 'asp-articulos' ], asp_asset_version( 'assets/css/guia.css' ) );
}
add_action( 'wp_enqueue_scripts', 'asp_guia_estilos', 20 );

/**
 * URL de la guía.
 *
 * @return string
 */
function asp_guia_url(): string {
	return add_query_arg( 'asp-guia', '', home_url( '/' ) );
}

/**
 * Apariencia → «Guía de diseño». El slug es la URL del front: sin función
 * de página, WordPress lo usa tal cual como enlace.
 *
 * @return void
 */
function asp_guia_menu(): void {
	add_theme_page(
		__( 'Guía de diseño', 'asp' ),
		__( 'Guía de diseño', 'asp' ),
		ASP_GUIA_CAPACIDAD,
		asp_guia_url()
	);
}
add_action( 'admin_menu', 'asp_guia_menu', 20 );

/* -------------------------------------------------------------------------
   Lectura de tokens.css
   ---------------------------------------------------------------------- */

/**
 * Texto de un comentario CSS sin delimitadores ni filetes de guiones o
 * iguales, con los renglones unidos.
 *
 * @param string $comentario Comentario con sus delimitadores.
 * @return string
 */
function asp_guia_texto_comentario( string $comentario ): string {
	$texto = preg_replace( '#^/\*|\*/$#', '', $comentario ) ?? '';
	$lineas = [];
	foreach ( preg_split( '/\R/', $texto ) ?: [] as $linea ) {
		$linea = trim( (string) preg_replace( '/[-=]{3,}/', '', $linea ) );
		if ( '' !== $linea ) {
			$lineas[] = $linea;
		}
	}
	return implode( ' ', $lineas );
}

/**
 * Tokens del tema, leídos de assets/css/tokens.css en cada carga.
 *
 * Devuelve secciones (los comentarios con filete «--- Nombre ---» o un
 * bloque «---» de varios renglones); dentro de cada una, grupos que abre
 * cada comentario suelto; dentro de cada grupo, los tokens con su valor y
 * el comentario de su mismo renglón.
 *
 * @return array<int,array{titulo:string,nota:string,grupos:array<int,array{nota:string,tokens:array<int,array{nombre:string,valor:string,comentario:string}>}>}>
 */
function asp_guia_tokens(): array {
	static $cache = null;
	if ( null !== $cache ) {
		return $cache;
	}
	$cache = [];
	$css   = (string) @file_get_contents( ASP_THEME_DIR . '/assets/css/tokens.css' ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
	if ( '' === $css ) {
		return $cache;
	}

	preg_match_all( '#/\*.*?\*/|(--[a-zA-Z0-9_-]+)\s*:\s*([^;{}]+);#s', $css, $m, PREG_SET_ORDER | PREG_OFFSET_CAPTURE );

	$secciones = [];
	$seccion   = -1;
	$grupo     = -1;
	$fin_decl  = -1;   // Fin de la última declaración, para el comentario del mismo renglón.
	$hubo_decl = false;

	$abrir_seccion = static function ( string $titulo, string $nota ) use ( &$secciones, &$seccion, &$grupo ): void {
		$secciones[] = [ 'titulo' => $titulo, 'nota' => $nota, 'grupos' => [ [ 'nota' => '', 'tokens' => [] ] ] ];
		$seccion     = count( $secciones ) - 1;
		$grupo       = 0;
	};

	foreach ( $m as $x ) {
		$texto  = $x[0][0];
		$inicio = $x[0][1];

		if ( str_starts_with( $texto, '/*' ) ) {
			// Comentario del mismo renglón que la última declaración.
			if ( $fin_decl >= 0 && ! str_contains( substr( $css, $fin_decl, $inicio - $fin_decl ), "\n" ) && $seccion >= 0 ) {
				$t = &$secciones[ $seccion ]['grupos'][ $grupo ]['tokens'];
				$t[ count( $t ) - 1 ]['comentario'] = asp_guia_texto_comentario( $texto );
				unset( $t );
				$fin_decl = -1;
				continue;
			}
			$fin_decl = -1;
			$limpio   = asp_guia_texto_comentario( $texto );
			if ( ! $hubo_decl && $seccion < 0 && str_contains( $texto, '===' ) ) {
				continue; // Encabezado del archivo.
			}
			if ( preg_match( '#^/\*\s*-{3}\s*(.+?)\s*-{3,}#', $texto, $h ) ) {
				$abrir_seccion( asp_guia_texto_comentario( '/*' . $h[1] . '*/' ), '' );
				continue;
			}
			if ( preg_match( '#^/\*\s*[-=]{3,}\s*\R#', $texto ) ) {
				// Encabezado de varios renglones: el título es la primera oración.
				$partes = preg_split( '/(?<=\))\.\s+|\.\s+/u', $limpio, 2 ) ?: [ $limpio ];
				$abrir_seccion( rtrim( $partes[0], '.' ), $partes[1] ?? '' );
				continue;
			}
			if ( $seccion < 0 ) {
				$abrir_seccion( '', '' );
			}
			if ( '' === $limpio ) {
				continue;
			}
			// Comentario suelto: abre un grupo dentro de la sección.
			$grupos = &$secciones[ $seccion ]['grupos'];
			if ( $grupos[ $grupo ]['tokens'] ) {
				$grupos[] = [ 'nota' => $limpio, 'tokens' => [] ];
				$grupo    = count( $grupos ) - 1;
			} else {
				$grupos[ $grupo ]['nota'] = trim( $grupos[ $grupo ]['nota'] . ' ' . $limpio );
			}
			unset( $grupos );
			continue;
		}

		if ( $seccion < 0 ) {
			$abrir_seccion( '', '' );
		}
		$hubo_decl = true;
		$secciones[ $seccion ]['grupos'][ $grupo ]['tokens'][] = [
			'nombre'     => $x[1][0],
			'valor'      => trim( (string) preg_replace( '/\s+/', ' ', $x[2][0] ) ),
			'comentario' => '',
		];
		$fin_decl = $inicio + strlen( $texto );
	}

	// Fuera los grupos y las secciones sin tokens.
	foreach ( $secciones as $s ) {
		$s['grupos'] = array_values( array_filter( $s['grupos'], static fn( $g ) => (bool) $g['tokens'] ) );
		if ( $s['grupos'] ) {
			$cache[] = $s;
		}
	}
	return $cache;
}

/**
 * Todos los tokens en un mapa nombre => valor.
 *
 * @return array<string,string>
 */
function asp_guia_mapa(): array {
	$mapa = [];
	foreach ( asp_guia_tokens() as $s ) {
		foreach ( $s['grupos'] as $g ) {
			foreach ( $g['tokens'] as $t ) {
				$mapa[ $t['nombre'] ] = $t['valor'];
			}
		}
	}
	return $mapa;
}

/**
 * Valor de un token con los var() resueltos (un alias muestra su valor real).
 *
 * @param string $nombre Token, ej. '--artserie-bg'.
 * @param int    $vueltas Límite de alias encadenados.
 * @return string
 */
function asp_guia_resolver( string $nombre, int $vueltas = 6 ): string {
	$mapa  = asp_guia_mapa();
	$valor = $mapa[ $nombre ] ?? '';
	while ( $vueltas-- > 0 && preg_match( '/^var\(\s*(--[a-zA-Z0-9_-]+)\s*\)$/', $valor, $v ) ) {
		$valor = $mapa[ $v[1] ] ?? '';
	}
	return $valor;
}

/**
 * Secciones filtradas a los tokens cuyo nombre cumple un patrón. Las
 * secciones y los grupos que se quedan sin tokens no se devuelven.
 *
 * @param string $patron Expresión regular sobre el nombre.
 * @return array<int,array{titulo:string,nota:string,grupos:array}>
 */
function asp_guia_filtrar( string $patron ): array {
	$salida = [];
	foreach ( asp_guia_tokens() as $s ) {
		$grupos = [];
		foreach ( $s['grupos'] as $g ) {
			$g['tokens'] = array_values( array_filter( $g['tokens'], static fn( $t ) => (bool) preg_match( $patron, $t['nombre'] ) ) );
			if ( $g['tokens'] ) {
				$grupos[] = $g;
			}
		}
		if ( $grupos ) {
			$s['grupos'] = $grupos;
			$salida[]    = $s;
		}
	}
	return $salida;
}

/**
 * Tokens que cumplen un patrón, en una lista plana y en el orden del archivo.
 *
 * @param string $patron Expresión regular sobre el nombre.
 * @return array<int,array{nombre:string,valor:string,comentario:string}>
 */
function asp_guia_lista( string $patron ): array {
	$salida = [];
	foreach ( asp_guia_filtrar( $patron ) as $s ) {
		foreach ( $s['grupos'] as $g ) {
			foreach ( $g['tokens'] as $t ) {
				$salida[] = $t;
			}
		}
	}
	return $salida;
}

/**
 * Rango legible de un clamp() en rem: «22 → 28 px». Un valor fijo, su
 * medida en px. Otra cosa, vacío.
 *
 * @param string $valor Valor ya resuelto.
 * @return string
 */
function asp_guia_rango( string $valor ): string {
	$px = static fn( string $n ): string => rtrim( rtrim( number_format( (float) $n * 16, 1, ',', '' ), '0' ), ',' );
	if ( preg_match( '/^clamp\(\s*([\d.]+)rem\s*,.*,\s*([\d.]+)rem\s*\)$/', $valor, $c ) ) {
		return sprintf( '%s → %s px', $px( $c[1] ), $px( $c[2] ) );
	}
	if ( preg_match( '/^([\d.]+)rem$/', $valor, $c ) ) {
		return $px( $c[1] ) . ' px';
	}
	return '';
}

/* -------------------------------------------------------------------------
   Contraste: la misma cuenta que tools/contraste.php
   ---------------------------------------------------------------------- */

/**
 * Color de un token como #RRGGBB. Un rgba() se compone sobre blanco puro
 * (el peor caso de una foto clara), igual que en tools/contraste.php.
 *
 * @param string $nombre Token; el sufijo «@blanco» se acepta y se ignora.
 * @return string Vacío si no es un color.
 */
function asp_guia_hex( string $nombre ): string {
	$valor = asp_guia_resolver( str_replace( '@blanco', '', $nombre ) );
	if ( preg_match( '/^#[0-9A-Fa-f]{6}$/', $valor ) ) {
		return strtoupper( $valor );
	}
	if ( preg_match( '/^rgba\(\s*(\d+),\s*(\d+),\s*(\d+),\s*([0-9.]+)\s*\)$/', $valor, $r ) ) {
		$a   = (float) $r[4];
		$hex = '#';
		foreach ( [ 1, 2, 3 ] as $i ) {
			$hex .= sprintf( '%02X', (int) round( (int) $r[ $i ] * $a + 255 * ( 1 - $a ) ) );
		}
		return $hex;
	}
	return '';
}

/**
 * Relación de contraste WCAG entre dos #RRGGBB.
 *
 * @param string $a Color.
 * @param string $b Color.
 * @return float
 */
function asp_guia_ratio( string $a, string $b ): float {
	$lum = static function ( string $hex ): float {
		$c = [];
		foreach ( [ 1, 3, 5 ] as $i ) {
			$v   = hexdec( substr( $hex, $i, 2 ) ) / 255;
			$c[] = $v <= 0.03928 ? $v / 12.92 : ( ( $v + 0.055 ) / 1.055 ) ** 2.4;
		}
		return 0.2126 * $c[0] + 0.7152 * $c[1] + 0.0722 * $c[2];
	};
	$la = $lum( $a );
	$lb = $lum( $b );
	return ( max( $la, $lb ) + 0.05 ) / ( min( $la, $lb ) + 0.05 );
}

/**
 * Pares de color que verifica tools/contraste.php, leídos de ese archivo
 * (sin ejecutarlo) para no tener una segunda lista. El script vive fuera
 * del tema: donde no está (producción) la tabla no aparece.
 *
 * @return array<int,array{fg:string,bg:string,donde:string,minimo:float,ratio:float,pasa:bool,fg_hex:string,bg_hex:string}>
 */
function asp_guia_pares(): array {
	$script = dirname( (string) realpath( ASP_THEME_DIR ), 3 ) . '/tools/contraste.php';
	if ( ! is_readable( $script ) ) {
		return [];
	}
	$fuente = (string) file_get_contents( $script );
	preg_match_all( "/\[\s*'(--c-[a-z0-9@-]+)',\s*'(--c-[a-z0-9@-]+)',\s*'([^']*)',\s*([0-9.]+)\s*\]/", $fuente, $m, PREG_SET_ORDER );

	$pares = [];
	foreach ( $m as $x ) {
		$fg = asp_guia_hex( $x[1] );
		$bg = asp_guia_hex( $x[2] );
		if ( '' === $fg || '' === $bg ) {
			continue;
		}
		$ratio   = asp_guia_ratio( $fg, $bg );
		$pares[] = [
			'fg'     => $x[1],
			'bg'     => str_replace( '@blanco', '', $x[2] ),
			'donde'  => $x[3],
			'minimo' => (float) $x[4],
			'ratio'  => $ratio,
			'pasa'   => $ratio >= (float) $x[4],
			'fg_hex' => $fg,
			'bg_hex' => $bg,
		];
	}
	return $pares;
}

/* -------------------------------------------------------------------------
   Piezas reales
   ---------------------------------------------------------------------- */

/**
 * Contenido real para las piezas de la guía. Cada clave vacía hace que esa
 * muestra no aparezca.
 *
 * @return array{proximo:int,estados:array<string,int>,predicacion:int,articulo:?array,persona:int}
 */
function asp_guia_piezas(): array {
	$proximos = asp_eventos_proximos( 1 );
	$proximo  = $proximos->have_posts() ? (int) $proximos->posts[0]->ID : 0;

	// Un evento por cada estado que exista hoy en la base.
	$estados = [];
	$ids     = get_posts(
		[
			'post_type'      => 'evento',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
		]
	);
	foreach ( $ids as $id ) {
		$estado = asp_evento_estado( (int) $id );
		if ( ! isset( $estados[ $estado ] ) ) {
			$estados[ $estado ] = (int) $id;
		}
	}
	$orden   = [ 'reserva', 'abierta', 'en_curso', 'cerrada', 'agotado', 'realizado' ];
	$estados = array_replace( array_intersect_key( array_flip( $orden ), $estados ), $estados );

	$predicaciones = asp_predicaciones( [], 1 );
	$predicacion   = $predicaciones ? (int) $predicaciones[0]->ID : 0;

	$articulos = get_posts(
		[
			'post_type'      => 'post',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'no_found_rows'  => true,
		]
	);
	$articulo = $articulos ? asp_artidx_fila( [ 'post_id' => (int) $articulos[0]->ID, 'tema' => true ] ) : null;

	// Una persona del consejo, mejor con foto.
	$persona = 0;
	foreach ( asp_consejo_por_pais() as $grupo ) {
		foreach ( $grupo['personas'] as $p ) {
			if ( ! $persona ) {
				$persona = (int) $p->ID;
			}
			if ( asp_persona_tiene_foto( (int) $p->ID ) ) {
				$persona = (int) $p->ID;
				break 2;
			}
		}
	}

	return [
		'proximo'     => $proximo,
		'estados'     => $estados,
		'predicacion' => $predicacion,
		'articulo'    => $articulo,
		'persona'     => $persona,
	];
}
