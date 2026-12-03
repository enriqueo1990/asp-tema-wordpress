<?php
/**
 * Página de Artículos (/recursos/articulos/) y ficha del artículo,
 * rediseño del 3-12-2026: datos compartidos por las secciones.
 *
 * @package asp
 */

defined( 'ABSPATH' ) || exit;

const ASP_ARTICULOS_POR_PAGINA = 24;

/**
 * Minutos de lectura (220 palabras por minuto), redondeados. 0 si da
 * menos de uno: entonces no se muestra.
 *
 * @param int $post_id Artículo.
 * @return int
 */
function asp_articulo_minutos( int $post_id ): int {
	$palabras = str_word_count( wp_strip_all_tags( (string) get_post_field( 'post_content', $post_id ) ), 0, 'áéíóúüñÁÉÍÓÚÜÑ' );
	return (int) round( $palabras / 220 );
}

/**
 * «diciembre de 2023»: la fecha del listado, en voz baja.
 *
 * @param int $post_id Artículo.
 * @return string
 */
function asp_articulo_mes_anio( int $post_id ): string {
	/* translators: 1: mes, 2: año */
	return sprintf( __( '%1$s de %2$s', 'asp' ), asp_nombre_mes( (int) get_the_date( 'n', $post_id ) ), get_the_date( 'Y', $post_id ) );
}

/**
 * ¿La persona tiene foto propia? Donde no la tiene, no se dibuja avatar
 * genérico ni iniciales: va solo el nombre.
 *
 * @param int $persona_id Persona.
 * @return bool
 */
function asp_persona_tiene_foto( int $persona_id ): bool {
	return $persona_id > 0 && ( absint( get_post_meta( $persona_id, 'persona_foto', true ) ) || has_post_thumbnail( $persona_id ) );
}

/**
 * Serie que se destaca: la más reciente con dos partes o más.
 *
 * @return WP_Term|null
 */
function asp_articulos_serie_destacada(): ?WP_Term {
	foreach ( asp_recursos_series() as $t ) {
		if ( count( asp_articulos_de_serie( $t->term_id ) ) >= 2 ) {
			return $t;
		}
	}
	return null;
}

/**
 * Portada e índice, sin repetir nada. La portada es el artículo fijado o,
 * si no hay, el más reciente que no es de una serie. El índice es todo lo
 * demás, del más nuevo al más viejo, con las partes de la serie destacada
 * juntas en un solo ítem, en el lugar de su parte más reciente.
 *
 * @return array{portada:int,serie:?WP_Term,indice:array<int, array{tipo:string,id?:int,term?:WP_Term,partes?:int[]}>}
 */
function asp_articulos_portada_e_indice(): array {
	static $r = null;
	if ( null !== $r ) {
		return $r;
	}
	$todos = get_posts(
		[
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'posts_per_page'      => -1,
			'ignore_sticky_posts' => true,
			'fields'              => 'ids',
		]
	);
	$fijados = array_values( array_intersect( array_map( 'intval', (array) get_option( 'sticky_posts' ) ), $todos ) );
	$sueltos = wp_list_pluck( asp_articulos_sueltos( 1 ), 'ID' );
	$portada = (int) ( $fijados[0] ?? $sueltos[0] ?? $todos[0] ?? 0 );

	$serie  = asp_articulos_serie_destacada();
	$partes = $serie ? array_map( 'intval', wp_list_pluck( asp_articulos_de_serie( $serie->term_id ), 'ID' ) ) : [];

	$indice     = [];
	$serie_puesta = false;
	foreach ( $todos as $id ) {
		$id = (int) $id;
		if ( $id === $portada ) {
			continue;
		}
		if ( in_array( $id, $partes, true ) ) {
			if ( ! $serie_puesta ) {
				$indice[]     = [ 'tipo' => 'serie', 'term' => $serie, 'partes' => $partes ];
				$serie_puesta = true;
			}
			continue;
		}
		$indice[] = [ 'tipo' => 'articulo', 'id' => $id ];
	}
	$r = [ 'portada' => $portada, 'serie' => $serie, 'indice' => $indice ];
	return $r;
}

/**
 * Autores de artículos con ficha de persona, del que más escribió al que
 * menos.
 *
 * @return array<int, array{persona:WP_Post,n:int,url:string}> url: la ficha de la persona.
 */
function asp_articulos_autores(): array {
	$salida = [];
	foreach ( get_users( [ 'has_published_posts' => [ 'post' ], 'fields' => 'ID' ] ) as $user_id ) {
		$persona = asp_persona_de_usuario( (int) $user_id );
		if ( ! $persona ) {
			continue;
		}
		$salida[] = [
			'persona' => $persona,
			'n'       => (int) count_user_posts( (int) $user_id, 'post', true ),
			/* El archivo de autor redirige a la ficha de la persona: se
			   enlaza directo. */
			'url'     => (string) get_permalink( $persona ),
		];
	}
	usort( $salida, static fn( $a, $b ) => $b['n'] <=> $a['n'] );
	return $salida;
}

/**
 * En /recursos/articulos/, 24 por página: con 11 nunca pagina (a 10 dejaba
 * uno solo en la página 2).
 *
 * @param WP_Query $q Consulta.
 * @return void
 */
function asp_articulos_por_pagina( WP_Query $q ): void {
	if ( ! is_admin() && $q->is_main_query() && $q->is_home() && $q->get( 'asp_articulos' ) ) {
		$q->set( 'posts_per_page', ASP_ARTICULOS_POR_PAGINA );
	}
}
add_action( 'pre_get_posts', 'asp_articulos_por_pagina' );

/**
 * Cómo se nombra una parte dentro de su serie. Los títulos migrados son
 * «El pastor frente a los falsos maestros (2)»: sin el nombre de la serie
 * y el número no queda nada, y entonces la parte se llama «Parte 2». La
 * bajada es el primer subtítulo del texto, si hay; nunca el extracto (es
 * una copia del primer párrafo). Lo usan la banda de la serie, la ficha y
 * «Seguí leyendo», para que las tres digan lo mismo.
 *
 * TODO: que el ministerio cargue títulos o bajadas propias para cada parte.
 *
 * @param int     $post_id Parte.
 * @param WP_Term $serie   Serie.
 * @param int     $numero  Número de la parte (1…).
 * @return array{titulo:string,bajada:string}
 */
function asp_serie_parte_nombre( int $post_id, WP_Term $serie, int $numero ): array {
	$titulo = trim( (string) get_the_title( $post_id ) );
	$titulo = trim( (string) preg_replace( '/^' . preg_quote( $serie->name, '/' ) . '\s*[:—–-]?\s*/iu', '', $titulo ) );
	$titulo = trim( (string) preg_replace( '/\(\s*\d+\s*\)$/u', '', $titulo ) );
	if ( '' === $titulo ) {
		/* translators: %d: número de parte */
		$titulo = sprintf( __( 'Parte %d', 'asp' ), $numero );
	}
	/* El primer subtítulo que dice algo: «Introducción» o «Conclusión» no
	   distinguen una parte de otra. */
	$bajada = '';
	preg_match_all( '#<h[2-4][^>]*>(.*?)</h[2-4]>#is', (string) get_post_field( 'post_content', $post_id ), $m );
	foreach ( $m[1] as $sub ) {
		$sub = trim( (string) preg_replace( '/[\s\x{00A0}]+/u', ' ', html_entity_decode( wp_strip_all_tags( $sub ), ENT_QUOTES, 'UTF-8' ) ) );
		if ( '' !== $sub && ! preg_match( '/^(introducci[oó]n|conclusi[oó]n|pr[oó]logo|ep[ií]logo)\.?$/iu', $sub ) ) {
			$bajada = $sub;
			break;
		}
	}
	return [ 'titulo' => $titulo, 'bajada' => $bajada ];
}

/* ------------------------------------------------------------------------
   Cabecera y portada
   --------------------------------------------------------------------- */

/**
 * Bajada de la página de Artículos: el texto de la página de entradas.
 * Vacía si no hay página o no tiene texto: entonces no se imprime.
 *
 * @return string
 */
function asp_artp_bajada(): string {
	$pagina = (int) get_option( 'page_for_posts' );
	if ( ! $pagina ) {
		return '';
	}
	$texto = trim( preg_replace( '/\s+/u', ' ', wp_strip_all_tags( (string) get_post_field( 'post_content', $pagina ) ) ) );
	return $texto;
}

/**
 * Rótulo de tema del artículo de portada: la primera categoría que no sea
 * la de por defecto; si no tiene, el nombre de su serie; si tampoco, nada.
 *
 * @param int $post_id Artículo.
 * @return string
 */
function asp_artp_tema( int $post_id ): string {
	$defecto = (int) get_option( 'default_category' );
	foreach ( get_the_category( $post_id ) as $cat ) {
		if ( (int) $cat->term_id !== $defecto ) {
			return $cat->name;
		}
	}
	$serie = function_exists( 'asp_serie_de_articulo' ) ? asp_serie_de_articulo( $post_id ) : null;
	return $serie instanceof WP_Term ? $serie->name : '';
}

/**
 * Resumen de la portada: el extracto manual (sin el «[…]» que deja el
 * editor al final) o, si no hay, el comienzo del texto. Unas 32 palabras;
 * en el teléfono el CSS lo corta a tres líneas.
 *
 * @param int $post_id Artículo.
 * @return string
 */
function asp_artp_resumen( int $post_id ): string {
	$extracto = trim( wp_strip_all_tags( (string) get_post_field( 'post_excerpt', $post_id ) ) );
	if ( '' === $extracto ) {
		return asp_resumen_articulo( $post_id, 32 );
	}
	$limpio  = (string) preg_replace( '/\s*\[(?:…|\.\.\.|&hellip;)\]\s*$/u', '', $extracto );
	$recorte = wp_trim_words( $limpio, 32, '…' );
	if ( $limpio !== $extracto && ! str_ends_with( $recorte, '…' ) ) {
		// Se le sacó el «[…]»: el texto sigue en el artículo.
		$recorte = rtrim( $recorte, ' .,;:' ) . '…';
	}
	return $recorte;
}

/**
 * Imagen de la portada. Es la primera imagen de la página (el LCP): carga
 * enseguida y con prioridad. Foto editorial, no flyer: se encuadra en 3:2.
 * Cadena vacía si el artículo no tiene imagen destacada.
 *
 * @param int $post_id Artículo.
 * @return string
 */
function asp_artp_imagen( int $post_id ): string {
	if ( ! has_post_thumbnail( $post_id ) ) {
		return '';
	}
	return (string) get_the_post_thumbnail(
		$post_id,
		'large',
		[
			'class'         => 'asp-artp__img',
			'alt'           => '',
			'loading'       => 'eager',
			'fetchpriority' => 'high',
			'decoding'      => 'async',
			'sizes'         => '(min-width: 1024px) 760px, 100vw',
		]
	);
}

/**
 * Todo lo que imprime parts/articulos/portada.php.
 *
 * @return array{bajada:string,portada:?array{id:int,url:string,titulo:string,tema:string,resumen:string,imagen:string}}
 */
function asp_artp_datos(): array {
	$id      = (int) ( asp_articulos_portada_e_indice()['portada'] ?? 0 );
	$portada = null;
	if ( $id && 'publish' === get_post_status( $id ) ) {
		$portada = [
			'id'      => $id,
			'url'     => (string) get_permalink( $id ),
			'titulo'  => get_the_title( $id ),
			'tema'    => asp_artp_tema( $id ),
			'resumen' => asp_artp_resumen( $id ),
			'imagen'  => asp_artp_imagen( $id ),
		];
	}
	return [
		'bajada'  => asp_artp_bajada(),
		'portada' => $portada,
	];
}

/* ------------------------------------------------------------------------
   La serie
   --------------------------------------------------------------------- */

/**
 * Datos de la banda de la serie destacada, o null si no hay serie con dos
 * partes o más (entonces la sección no se imprime).
 *
 * @return array{
 *   term: WP_Term, ancla: string, titulo_id: string, url: string,
 *   n: int, autores: string, minutos: int, desc: string, foto: string,
 *   primera: string,
 *   partes: array<int, array{numero:string, url:string, titulo:string, bajada:string, minutos:int}>,
 *   otras: array<int, array{nombre:string, url:string}>
 * }|null
 */
function asp_artserie_datos(): ?array {
	$term = asp_articulos_serie_destacada();
	if ( ! $term ) {
		return null;
	}
	$posts = asp_articulos_de_serie( $term->term_id ); // Orden de lectura: 1 → N.
	if ( count( $posts ) < 2 ) {
		return null;
	}

	$partes  = [];
	$minutos = 0;
	foreach ( array_values( $posts ) as $i => $p ) {
		$min      = asp_articulo_minutos( $p->ID );
		$minutos += $min;
		// Nombre de la parte: «Parte 2» (o su título propio) y, debajo, el
		// primer subtítulo del texto. Nunca el extracto en rol de título.
		$nombre   = asp_serie_parte_nombre( $p->ID, $term, $i + 1 );
		$partes[] = [
			'numero'  => str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ),
			'url'     => (string) get_permalink( $p ),
			'titulo'  => $nombre['titulo'],
			'bajada'  => $nombre['bajada'],
			'minutos' => $min,
		];
	}

	// La foto de la parte 1, una sola vez. Sin foto, la banda va sin foto.
	$foto = '';
	if ( has_post_thumbnail( $posts[0] ) ) {
		$foto = (string) get_the_post_thumbnail(
			$posts[0],
			'large',
			[
				'class'   => 'asp-artserie__img',
				'alt'     => '',
				'loading' => 'lazy',
				'sizes'   => '(min-width: 1280px) 30rem, (min-width: 1024px) 38vw, 100vw',
			]
		);
	}

	$otras = [];
	foreach ( asp_recursos_series() as $t ) {
		if ( $t->term_id === $term->term_id || count( asp_articulos_de_serie( $t->term_id ) ) < 2 ) {
			continue;
		}
		$url = get_term_link( $t );
		if ( ! is_wp_error( $url ) ) {
			$otras[] = [ 'nombre' => $t->name, 'url' => $url ];
		}
	}

	$url = get_term_link( $term );

	return [
		'term'      => $term,
		'ancla'     => 'serie-' . $term->slug,
		'titulo_id' => 'serie-' . $term->slug . '-titulo',
		'url'       => is_wp_error( $url ) ? '' : $url,
		'n'         => count( $partes ),
		'autores'   => asp_autores_de( $posts ),
		'minutos'   => $minutos,
		'desc'      => trim( (string) term_description( $term ) ),
		'foto'      => $foto,
		'primera'   => $partes[0]['url'],
		'partes'    => $partes,
		'otras'     => $otras,
	];
}

/* ------------------------------------------------------------------------
   Índice de artículos
   --------------------------------------------------------------------- */

/**
 * Mes abreviado y año: «dic. 2023». El margen de la fila en escritorio y
 * la línea de meta en el teléfono.
 *
 * @param int $post_id Artículo.
 * @return string
 */
function asp_artidx_mes_corto( int $post_id ): string {
	$mes = asp_nombre_mes( (int) get_the_date( 'n', $post_id ) );
	/* translators: 1: mes abreviado (tres letras), 2: año */
	return sprintf( __( '%1$s. %2$s', 'asp' ), mb_substr( $mes, 0, 3 ), get_the_date( 'Y', $post_id ) );
}

/**
 * Miniatura de la fila (decorativa: el título ya nombra el artículo).
 *
 * @param int $post_id Artículo con imagen destacada.
 * @return string
 */
function asp_artidx_miniatura( int $post_id ): string {
	return (string) get_the_post_thumbnail(
		$post_id,
		'asp-tarjeta',
		[
			'class'   => 'asp-fila__foto',
			'alt'     => '',
			'loading' => 'lazy',
			'sizes'   => '(min-width: 1024px) 12.5rem, 6rem',
		]
	);
}

/**
 * Datos de una fila. Un artículo (post_id) o, con 'serie' y 'partes', la
 * fila que agrupa una serie. La serie va como una fila más (3-12-2026): su
 * nombre, la miniatura de la parte más reciente si tiene, y en la meta
 * «Serie · 3 partes · 12 min». Sin numeral grande. Enlaza al término; si
 * no hay archivo del término, a la primera parte.
 *
 * @param array $args post_id, tema (bool), serie (WP_Term), partes (int[]).
 * @return array|null
 */
function asp_artidx_fila( array $args ): ?array {
	$serie = $args['serie'] ?? null;

	if ( $serie instanceof WP_Term ) {
		$partes = array_map( 'intval', (array) ( $args['partes'] ?? [] ) );
		if ( ! $partes ) {
			return null;
		}
		// La parte más reciente da la fecha de la fila: es su lugar en el índice.
		$fechas  = array_map( static fn( $id ) => (int) get_post_timestamp( $id ), $partes );
		$ultima  = $partes[ array_search( max( $fechas ), $fechas, true ) ];
		$minutos = array_sum( array_map( 'asp_articulo_minutos', $partes ) );
		$link    = get_term_link( $serie );
		$url     = is_wp_error( $link ) ? (string) get_permalink( $partes[0] ) : $link;
		$img     = '';
		if ( has_post_thumbnail( $ultima ) ) {
			$img = asp_artidx_miniatura( $ultima );
		}
		$desc = trim( wp_strip_all_tags( (string) term_description( $serie ) ) );
		return [
			'tipo'     => 'serie',
			'url'      => $url,
			'titulo'   => $serie->name,
			'tema'     => '',
			'resumen'  => $desc,
			'autor'    => '',
			'fecha'    => asp_artidx_mes_corto( $ultima ),
			'fecha_c'  => (string) get_the_date( 'c', $ultima ),
			/* translators: %d: minutos de lectura de toda la serie */
			'minutos'  => $minutos ? sprintf( __( '%d min', 'asp' ), $minutos ) : '',
			'imagen'   => $img,
			'partes'   => count( $partes ),
		];
	}

	$id = (int) ( $args['post_id'] ?? get_the_ID() );
	if ( $id <= 0 ) {
		return null;
	}
	$tema = '';
	if ( $args['tema'] ?? true ) {
		$cats = get_the_category( $id );
		$def  = (int) get_option( 'default_category' );
		foreach ( $cats as $c ) {
			if ( (int) $c->term_id !== $def ) {
				$tema = $c->name;
				break;
			}
		}
	}
	$autor = asp_articulo_autor( $id );
	$min   = asp_articulo_minutos( $id );
	$img   = '';
	if ( has_post_thumbnail( $id ) ) {
		$img = asp_artidx_miniatura( $id );
	}
	return [
		'tipo'    => 'articulo',
		'url'     => (string) get_permalink( $id ),
		'titulo'  => get_the_title( $id ),
		'tema'    => $tema,
		'resumen' => asp_resumen_articulo( $id, 32 ),
		'autor'   => $autor ? $autor['nombre'] : '',
		'fecha'   => asp_artidx_mes_corto( $id ),
		'fecha_c' => (string) get_the_date( 'c', $id ),
		/* translators: %d: minutos de lectura */
		'minutos' => $min ? sprintf( __( '%d min', 'asp' ), $min ) : '',
		'imagen'  => $img,
		'partes'  => 0,
	];
}

/**
 * Mínimo de autores para que el grupo «Autores» entre en los filtros. Con
 * menos, «Quiénes escriben» (parts/articulos/autores.php) ya los nombra a
 * todos un poco más abajo y el grupo solo los repetía.
 */
const ASP_ARTIDX_MIN_AUTORES = 6;

/**
 * Filtros de texto: temas (todos con conteo) y autores. Los temas, si hay
 * más de uno; los autores, desde ASP_ARTIDX_MIN_AUTORES. Marca el activo
 * si la vista es de ese tema o la ficha de esa persona.
 *
 * @return array{todos:array,temas:array,autores:array}
 */
function asp_artidx_filtros(): array {
	$temas = [];
	foreach ( asp_recursos_temas() as $t ) {
		$url = get_category_link( $t );
		if ( ! $url ) {
			continue;
		}
		$temas[] = [
			'nombre' => $t->name,
			'n'      => (int) $t->count,
			'url'    => $url,
			'activo' => is_category( $t->term_id ),
		];
	}

	$autores = [];
	foreach ( asp_articulos_autores() as $a ) {
		if ( '' === $a['url'] || $a['n'] < 1 ) {
			continue;
		}
		$autores[] = [
			'nombre' => get_the_title( $a['persona'] ),
			'n'      => $a['n'],
			'url'    => $a['url'],
			'activo' => is_singular() && (int) get_queried_object_id() === (int) $a['persona']->ID,
		];
	}

	return [
		'todos'   => [
			'url'    => asp_url_articulos(),
			'activo' => ! is_category(),
		],
		'temas'   => count( $temas ) > 1 ? $temas : [],
		'autores' => count( $autores ) >= ASP_ARTIDX_MIN_AUTORES ? $autores : [],
	];
}

/**
 * Todo lo que imprime la sección. null si no hay filas en ninguna página.
 *
 * @return array|null
 */
function asp_artidx_datos(): ?array {
	$base   = asp_articulos_portada_e_indice();
	$indice = $base['indice'];
	if ( ! $indice ) {
		return null;
	}
	$por    = max( 1, (int) ASP_ARTICULOS_POR_PAGINA );
	$total  = (int) ( wp_count_posts( 'post' )->publish ?? 0 );
	$paginas = (int) ceil( count( $indice ) / $por );
	$actual = max( 1, (int) get_query_var( 'paged' ) );
	$tramo  = array_slice( $indice, ( $actual - 1 ) * $por, $por );

	// En la página 1 la banda de la serie está justo arriba: la fila la repetiría.
	$con_banda = 1 === $actual && null !== asp_articulos_serie_destacada();

	$filas = [];
	foreach ( $tramo as $item ) {
		if ( 'serie' === $item['tipo'] ) {
			if ( $con_banda ) {
				continue;
			}
			$f = asp_artidx_fila( [ 'serie' => $item['term'], 'partes' => $item['partes'] ] );
		} else {
			$f = asp_artidx_fila( [ 'post_id' => $item['id'], 'tema' => true ] );
		}
		if ( $f ) {
			$filas[] = $f;
		}
	}

	$paginacion = '';
	if ( $paginas > 1 ) {
		$paginacion = (string) paginate_links(
			[
				'base'      => str_replace( 999999999, '%#%', esc_url( get_pagenum_link( 999999999 ) ) ),
				'format'    => '',
				'current'   => min( $actual, $paginas ),
				'total'     => $paginas,
				'mid_size'  => 1,
				'prev_text' => __( '← Anteriores', 'asp' ),
				'next_text' => __( 'Siguientes →', 'asp' ),
				'type'      => 'plain',
			]
		);
	}

	return [
		'total'      => $total,
		'filas'      => $filas,
		'actual'     => $actual,
		'paginas'    => $paginas,
		'fuera'      => $actual > $paginas,
		'filtros'    => asp_artidx_filtros(),
		'paginacion' => $paginacion,
		'url_inicio' => asp_url_articulos(),
	];
}

/* ------------------------------------------------------------------------
   Quiénes escriben y puerta
   --------------------------------------------------------------------- */

/**
 * Autores listos para imprimir, del que más escribió al que menos. Con uno
 * solo devuelve vacío: la sección repetiría la firma de la portada.
 *
 * El enlace es el de asp_articulos_autores(): ya es la ficha de la persona
 * (donde están su bio y sus artículos).
 *
 * @return array{autores: array<int, array{id:int,nombre:string,cargo:string,n:int,url:string,foto:bool}>, con_fotos:bool}
 */
function asp_arta_autores(): array {
	$autores = [];
	foreach ( asp_articulos_autores() as $a ) {
		$persona = $a['persona'];
		if ( $a['n'] < 1 ) {
			continue;
		}
		$autores[] = [
			'id'     => (int) $persona->ID,
			'nombre' => get_the_title( $persona ),
			'cargo'  => asp_persona_cargo_iglesia( (int) $persona->ID ),
			'n'      => (int) $a['n'],
			'url'    => (string) $a['url'],
			'foto'   => asp_persona_tiene_foto( (int) $persona->ID ),
		];
	}
	if ( count( $autores ) < 2 ) {
		return [ 'autores' => [], 'con_fotos' => false ];
	}
	return [
		'autores'   => $autores,
		'con_fotos' => in_array( true, wp_list_pluck( $autores, 'foto' ), true ),
	];
}

/**
 * La puerta a Predicaciones: cantidad publicada y enlace al archivo. Vacío
 * si no hay ninguna o el archivo no tiene URL.
 *
 * @return array{n:int,url:string}|array{}
 */
function asp_artpu_puerta(): array {
	if ( ! post_type_exists( 'predicacion' ) ) {
		return [];
	}
	$n   = (int) ( wp_count_posts( 'predicacion' )->publish ?? 0 );
	$url = (string) get_post_type_archive_link( 'predicacion' );
	if ( $n < 1 || '' === $url ) {
		return [];
	}
	return [ 'n' => $n, 'url' => $url ];
}

/* ------------------------------------------------------------------------
   Ficha del artículo
   --------------------------------------------------------------------- */

/**
 * Bajada de la ficha: el extracto escrito a mano, si es una bajada de
 * verdad. Muchos extractos migrados son el primer párrafo copiado (o el
 * resumen automático del WordPress viejo, terminado en «[…]»): impresos
 * arriba, el lector leería dos veces lo mismo. En esos casos no hay bajada
 * y nadie la inventa.
 *
 * @param int $post_id Artículo.
 * @return string Texto plano, o cadena vacía.
 */
function asp_ficha_art_bajada( int $post_id ): string {
	if ( ! has_excerpt( $post_id ) ) {
		return '';
	}
	$extracto = trim( wp_strip_all_tags( (string) get_post_field( 'post_excerpt', $post_id ) ) );
	if ( '' === $extracto || preg_match( '/\[(?:…|&hellip;|\.\.\.)\]\s*$/u', $extracto ) ) {
		return '';
	}
	$normalizar = static function ( string $t ): string {
		$t = html_entity_decode( wp_strip_all_tags( $t ), ENT_QUOTES, 'UTF-8' );
		$t = preg_replace( '/[^\p{L}\p{N}]+/u', ' ', $t );
		return trim( mb_strtolower( (string) $t ) );
	};
	$muestra = mb_substr( $normalizar( $extracto ), 0, 80 );
	if ( '' !== $muestra && str_contains( $normalizar( (string) get_post_field( 'post_content', $post_id ) ), $muestra ) ) {
		return '';
	}
	return $extracto;
}

/**
 * Subtítulo con que abren algunos artículos migrados: un h5 o h6 antes de
 * todo («Una perspectiva desde las epístolas pastorales»). Es la bajada
 * que escribió el autor, en el lugar equivocado.
 *
 * @param int $post_id Artículo.
 * @return string Texto plano, o cadena vacía.
 */
function asp_ficha_art_subtitulo_inicial( int $post_id ): string {
	$html = (string) get_post_field( 'post_content', $post_id );
	if ( ! preg_match( '#^\s*(?:<!--.*?-->\s*)*<h([56])[^>]*>(.*?)</h\1>#is', $html, $m ) ) {
		return '';
	}
	return trim( html_entity_decode( wp_strip_all_tags( $m[2] ), ENT_QUOTES, 'UTF-8' ) );
}

/**
 * Bajada que imprime la ficha y de dónde sale: el extracto, si es una
 * bajada de verdad, o el subtítulo inicial del cuerpo (que entonces sale
 * del cuerpo para no leerse dos veces). Texto del autor, tal cual.
 *
 * @param int $post_id Artículo.
 * @return array{texto:string,del_cuerpo:bool}
 */
function asp_ficha_art_bajada_final( int $post_id ): array {
	$extracto = asp_ficha_art_bajada( $post_id );
	if ( '' !== $extracto ) {
		return [ 'texto' => $extracto, 'del_cuerpo' => false ];
	}
	$sub = asp_ficha_art_subtitulo_inicial( $post_id );
	return [ 'texto' => $sub, 'del_cuerpo' => '' !== $sub ];
}

/**
 * Limpieza del cuerpo en la ficha: saca el subtítulo inicial cuando subió
 * a la bajada, los párrafos vacíos que dejó la migración y el separador
 * suelto del final (el filete de «Compartir» ya cierra el texto).
 *
 * @param string $html Cuerpo ya filtrado.
 * @return string
 */
function asp_ficha_art_limpiar_cuerpo( string $html ): string {
	if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() ) {
		return $html;
	}
	if ( asp_ficha_art_bajada_final( (int) get_the_ID() )['del_cuerpo'] ) {
		$html = (string) preg_replace( '#^\s*<h([56])[^>]*>.*?</h\1>#is', '', $html, 1 );
	}
	$vacio = '(?:\s|&nbsp;|&#0*160;|\x{00A0}|<br\s*/?>)*';
	$html  = (string) preg_replace( '~<(p|h[1-6])\b[^>]*>' . $vacio . '</\1>~iu', '', $html );
	/* Párrafos abiertos y nunca cerrados, sin texto: el navegador los
	   convierte en renglones vacíos. */
	$html = (string) preg_replace( '~<p\b[^>]*>' . $vacio . '(?=<(?:p|hr|h[1-6]|div|/div)\b|$)~iu', '', $html );
	$html = (string) preg_replace( '#<hr[^>]*>\s*$#i', '', $html );
	return asp_ficha_art_notas( asp_ficha_art_niveles( $html ) );
}
add_filter( 'the_content', 'asp_ficha_art_limpiar_cuerpo', 30 );

/**
 * Niveles de subtítulo: el contenido importado abre secciones con h3 y
 * subsecciones con h4, sin ningún h2. En ese caso cada uno sube un nivel
 * (h3 → h2, h4 → h3), para que el esquema del documento empiece donde
 * corresponde y el CSS distinga sección de subsección. Atributos y anclas
 * quedan iguales.
 *
 * @param string $html Cuerpo.
 * @return string
 */
function asp_ficha_art_niveles( string $html ): string {
	if ( preg_match( '#<h2\b#i', $html ) || ! preg_match( '#<h3\b#i', $html ) ) {
		return $html;
	}
	return (string) preg_replace_callback(
		'#<(/?)h([34])\b#i',
		static fn( array $m ): string => '<' . $m[1] . 'h' . ( (int) $m[2] - 1 ),
		$html
	);
}

/**
 * Notas al pie migradas de Word: las llamadas «[1]» y las notas traen ids
 * repetidos (_ftn1 una y otra vez), así que ni la llamada lleva a su nota
 * ni la nota vuelve a su llamada. Se renumeran por el número visible:
 * la llamada N es #nota-ref-N y enlaza a #nota-N; la nota N lleva al final
 * un «↩» de vuelta a su llamada. El texto de las notas no cambia.
 *
 * @param string $html Cuerpo.
 * @return string
 */
function asp_ficha_art_notas( string $html ): string {
	if ( ! str_contains( $html, '_ftn' ) ) {
		return $html;
	}
	$ancla = '<a\b[^>]*href=["\']#_ftn(?:ref)?\d+["\'][^>]*>\s*\[(\d+)\]\s*</a>';

	/* Primero las notas: párrafos que empiezan con «[N]». */
	$notas = [];
	$html  = (string) preg_replace_callback(
		'~<p\b([^>]*)>\s*' . $ancla . '(.*?)</p>~is',
		static function ( array $m ) use ( &$notas ): string {
			$n = (int) $m[2];
			if ( isset( $notas[ $n ] ) ) {
				return $m[0];
			}
			$notas[ $n ] = true;
			$volver      = sprintf(
				' <a class="asp-ficha-art__nota-volver" href="#nota-ref-%1$d" aria-label="%2$s">↩&#xFE0E;</a>',
				$n,
				/* translators: %d: número de la nota */
				esc_attr( sprintf( __( 'Volver a la llamada %d', 'asp' ), $n ) )
			);
			$attrs = (string) preg_replace( '#\s(?:id|class)=["\'][^"\']*["\']#i', '', $m[1] );
			return '<p' . $attrs . ' id="nota-' . $n . '" class="asp-ficha-art__nota"><span class="asp-ficha-art__nota-num">[' . $n . ']</span>' . $m[3] . $volver . '</p>';
		},
		$html
	);

	/* Después las llamadas que tienen nota. */
	$usadas = [];
	return (string) preg_replace_callback(
		'~' . $ancla . '~i',
		static function ( array $m ) use ( $notas, &$usadas ): string {
			$n = (int) $m[1];
			if ( ! isset( $notas[ $n ] ) || isset( $usadas[ $n ] ) ) {
				return $m[0];
			}
			$usadas[ $n ] = true;
			return sprintf(
				'<a class="asp-ficha-art__llamada" id="nota-ref-%1$d" href="#nota-%1$d" aria-label="%2$s">[%1$d]</a>',
				$n,
				/* translators: %d: número de la nota */
				esc_attr( sprintf( __( 'Nota %d', 'asp' ), $n ) )
			);
		},
		$html
	);
}

/**
 * Foto de apertura en su proporción original (el recorte a 3:2 lo hace el
 * CSS) con su epígrafe, si la biblioteca tiene uno. Es el LCP: carga ya.
 *
 * @param int $post_id Artículo.
 * @return array{img:string,pie:string}|null
 */
function asp_ficha_art_foto( int $post_id ): ?array {
	if ( ! has_post_thumbnail( $post_id ) ) {
		return null;
	}
	$foto_id = (int) get_post_thumbnail_id( $post_id );
	$img     = wp_get_attachment_image(
		$foto_id,
		'large',
		false,
		[
			'class'         => 'asp-ficha-art__foto-img',
			'loading'       => 'eager',
			'fetchpriority' => 'high',
			'decoding'      => 'async',
			'sizes'         => '(min-width: 1024px) 64rem, 100vw',
			'alt'           => trim( (string) get_post_meta( $foto_id, '_wp_attachment_image_alt', true ) ),
		]
	);
	if ( ! $img ) {
		return null;
	}
	return [
		'img' => $img,
		'pie' => trim( (string) wp_get_attachment_caption( $foto_id ) ),
	];
}

/**
 * Línea de arriba del título, una sola: «Artículos» (vuelta al índice) y,
 * al lado, la serie con la parte («Serie, parte 2 de 3», enlaza a la
 * serie) o el tema. Cada paso es [texto, url].
 *
 * @param int   $post_id Artículo.
 * @param array $s       Resultado de asp_articulo_serie().
 * @return array<int, array{texto:string,url:string}>
 */
function asp_ficha_art_ruta( int $post_id, array $s ): array {
	$ruta = [ [ 'texto' => __( 'Artículos', 'asp' ), 'url' => asp_url_articulos() ] ];
	if ( $s['serie'] && count( $s['lista'] ) > 1 && $s['pos'] ) {
		$url    = get_term_link( $s['serie'] );
		$ruta[] = [
			/* translators: 1: parte, 2: total de partes */
			'texto' => sprintf( __( 'Serie, parte %1$d de %2$d', 'asp' ), $s['pos'], count( $s['lista'] ) ),
			'url'   => is_wp_error( $url ) ? '' : (string) $url,
		];
		return $ruta;
	}
	$def = (int) get_option( 'default_category' );
	foreach ( get_the_category( $post_id ) as $cat ) {
		if ( (int) $cat->term_id !== $def && 'uncategorized' !== $cat->slug ) {
			$ruta[] = [ 'texto' => $cat->name, 'url' => (string) get_category_link( $cat ) ];
			break;
		}
	}
	return $ruta;
}

/**
 * Autor al pie: foto solo si la tiene, cargo e iglesia, las dos primeras
 * oraciones de la bio (la entera está en su ficha) y cuántos artículos
 * más escribió.
 *
 * @param int $post_id Artículo.
 * @return array{nombre:string,url:string,persona:int,foto:bool,cargo:string,bio:string,otros:int}|null
 */
function asp_ficha_art_autor( int $post_id ): ?array {
	$a = asp_articulo_autor( $post_id );
	if ( ! $a ) {
		return null;
	}
	$persona = (int) $a['persona'];
	return [
		'nombre'  => $a['nombre'],
		'url'     => $a['url'],
		'persona' => $persona,
		'foto'    => asp_persona_tiene_foto( $persona ),
		'cargo'   => $persona ? asp_persona_cargo_iglesia( $persona ) : '',
		'bio'     => $persona ? asp_primeras_oraciones( (string) get_post_meta( $persona, 'persona_bio', true ), 2 ) : '',
		'otros'   => (int) $a['otros'],
	];
}

/**
 * «Seguí leyendo»: tres ítems con la misma agrupación que el índice de
 * Artículos. Una serie cuenta como un solo ítem («Serie · 3 partes») que
 * enlaza a la parte 1, y la serie que se está leyendo no se propone (ya
 * está entera en la banda de la serie). Lo que falte se completa con
 * artículos sueltos.
 *
 * @param int $post_id Artículo.
 * @return array<int, array<string, mixed>> Datos de asp_artidx_fila().
 */
function asp_ficha_art_relacionados( int $post_id ): array {
	$propia = asp_serie_de_articulo( $post_id );
	$vistos = [ $post_id ];
	$series = $propia ? [ (int) $propia->term_id ] : [];
	$filas  = [];

	$agregar = static function ( int $id ) use ( &$filas, &$vistos, &$series ): void {
		if ( count( $filas ) >= 3 || in_array( $id, $vistos, true ) ) {
			return;
		}
		$vistos[] = $id;
		$serie    = asp_serie_de_articulo( $id );
		$partes   = $serie ? array_map( 'intval', wp_list_pluck( asp_articulos_de_serie( $serie->term_id ), 'ID' ) ) : [];
		if ( count( $partes ) >= 2 ) {
			if ( in_array( (int) $serie->term_id, $series, true ) ) {
				return;
			}
			$series[] = (int) $serie->term_id;
			$fila     = asp_artidx_fila( [ 'serie' => $serie, 'partes' => $partes ] );
			if ( $fila ) {
				$fila['url'] = (string) get_permalink( $partes[0] );
				$filas[]     = $fila;
			}
			return;
		}
		$fila = asp_artidx_fila( [ 'post_id' => $id ] );
		if ( $fila ) {
			$filas[] = $fila;
		}
	};

	foreach ( asp_articulos_relacionados( $post_id, 12 ) as $p ) {
		$agregar( (int) $p->ID );
	}
	if ( count( $filas ) < 3 ) {
		foreach ( asp_articulos_sueltos( 3, $vistos ) as $p ) {
			$agregar( (int) $p->ID );
		}
	}
	return $filas;
}

/**
 * Índice «En este artículo» con el nivel de cada subtítulo: 1 para el
 * primer nivel que usa el texto y 2 para los de abajo (los importados
 * abren secciones con h3 y subsecciones con h4).
 *
 * @param int $post_id Artículo.
 * @return array<int, array{id:string,texto:string,nivel:int}>
 */
function asp_ficha_art_indice( int $post_id ): array {
	$items = asp_articulo_indice( $post_id );
	if ( ! $items ) {
		return [];
	}
	$niveles = [];
	if ( preg_match_all( '#<h([2-4])[^>]*>(.*?)</h\1>#is', (string) get_post_field( 'post_content', $post_id ), $m, PREG_SET_ORDER ) ) {
		foreach ( $m as $h ) {
			if ( '' !== trim( html_entity_decode( wp_strip_all_tags( $h[2] ), ENT_QUOTES, 'UTF-8' ) ) ) {
				$niveles[] = (int) $h[1];
			}
		}
	}
	$minimo = $niveles ? min( $niveles ) : 2;
	foreach ( $items as $i => $item ) {
		$items[ $i ]['nivel'] = ( $niveles[ $i ] ?? $minimo ) > $minimo ? 2 : 1;
	}
	return $items;
}

/**
 * Todo lo que imprime la ficha.
 *
 * @param int $post_id Artículo.
 * @return array<string, mixed>
 */
function asp_ficha_art_datos( int $post_id ): array {
	$s         = asp_articulo_serie( $post_id );
	$con_serie = $s['serie'] && count( $s['lista'] ) > 1 && $s['pos'];
	$indice    = asp_ficha_art_indice( $post_id );
	$serie_url = $con_serie ? get_term_link( $s['serie'] ) : '';

	$serie = null;
	if ( $con_serie ) {
		$items = [];
		foreach ( $s['lista'] as $i => $p ) {
			$nombre  = asp_serie_parte_nombre( $p->ID, $s['serie'], $i + 1 );
			$items[] = [
				'num'    => str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ),
				'titulo' => $nombre['titulo'],
				'bajada' => $nombre['bajada'],
				'url'    => (string) get_permalink( $p ),
				'actual' => $p->ID === $post_id,
			];
		}
		$serie = [
			'nombre'    => $s['serie']->name,
			'url'       => is_wp_error( $serie_url ) ? '' : (string) $serie_url,
			'total'     => count( $s['lista'] ),
			'pos'       => (int) $s['pos'],
			'items'     => $items,
			'siguiente' => $s['siguiente'] ? [ 'url' => (string) get_permalink( $s['siguiente'] ), 'n' => $s['pos'] + 1 ] : null,
		];
	}

	return [
		'ruta'        => asp_ficha_art_ruta( $post_id, $s ),
		'bajada'      => asp_ficha_art_bajada_final( $post_id )['texto'],
		'foto'        => asp_ficha_art_foto( $post_id ),
		'indice'      => $indice,
		'serie'       => $serie,
		/* El margen es solo del índice: la serie ya está arriba (la ruta) y
		   al pie (la banda con «Seguir con la parte N»). */
		'con_margen'  => ! empty( $indice ),
		'compartir'   => asp_articulo_compartir( $post_id ),
		'titulo'      => html_entity_decode( get_the_title( $post_id ), ENT_QUOTES, 'UTF-8' ),
		'autor'       => asp_ficha_art_autor( $post_id ),
		'relacionados' => asp_ficha_art_relacionados( $post_id ),
	];
}
