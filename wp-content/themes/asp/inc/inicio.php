<?php
/**
 * Inicio (front-page.php). Desde el 3-12-2026 es el único: el inicio de
 * septiembre y su interruptor en Ajustes → Lectura se retiraron.
 *
 * Acá están las consultas y los datos; las plantillas de parts/inicio/ solo
 * imprimen.
 *
 * @package asp
 */

defined( 'ABSPATH' ) || exit;

const ASP_PLANTILLA_INICIO = 'templates/page-inicio.php';

/**
 * ¿Se está mostrando el inicio (la portada o la página de la plantilla en
 * su propia dirección)?
 *
 * @return bool
 */
function asp_inicio_nuevo_en_vista(): bool {
	return is_front_page() || is_page_template( ASP_PLANTILLA_INICIO );
}

/**
 * La página de la plantilla vista en su propia dirección no se indexa: es
 * el mismo contenido que la portada.
 *
 * @param array<string,bool|string> $robots Directivas.
 * @return array<string,bool|string>
 */
function asp_inicio_robots( array $robots ): array {
	if ( is_page_template( ASP_PLANTILLA_INICIO ) && ! is_front_page() ) {
		$robots['noindex'] = true;
		$robots['follow']  = true;
	}
	return $robots;
}
add_filter( 'wp_robots', 'asp_inicio_robots' );

/**
 * Cabecera transparente sobre la foto del hero.
 *
 * @param string[] $clases Clases.
 * @return string[]
 */
function asp_inicio_body_class( array $clases ): array {
	if ( ! asp_inicio_nuevo_en_vista() ) {
		return $clases;
	}
	if ( asp_inicio_foto_id() ) {
		$clases[] = 'asp-con-portada';
	}
	$clases[] = 'asp-inicio-nuevo';
	return $clases;
}
add_filter( 'body_class', 'asp_inicio_body_class', 20 );

/**
 * Hoja de estilos del inicio. Se carga en todo el sitio: trae también el
 * botón «Próximo evento» de la cabecera.
 *
 * @return void
 */
function asp_inicio_estilos(): void {
	wp_enqueue_style( 'asp-inicio', asp_asset_url( 'assets/css/inicio.css' ), [ 'asp-components' ], asp_asset_version( 'assets/css/inicio.css' ) );
}
add_action( 'wp_enqueue_scripts', 'asp_inicio_estilos', 20 );

/* ------------------------------------------------------------------------
   Aviso para quien administra
   --------------------------------------------------------------------- */

/**
 * Aviso de dato faltante: lo ve solo quien puede cargarlo. Para quien
 * visita, el bloque sin datos no existe (regla 4).
 *
 * @param string $falta Qué falta.
 * @param string $donde Dónde se carga.
 * @return void
 */
function asp_inicio_falta( string $falta, string $donde ): void {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	printf(
		'<p class="asp-inicio-falta"><strong>%1$s</strong> %2$s <span>%3$s</span></p>',
		esc_html__( 'Falta cargar:', 'asp' ),
		esc_html( $falta ),
		/* translators: %s: dónde se carga el dato */
		esc_html( sprintf( __( '(%s). Solo lo ves vos porque administrás el sitio.', 'asp' ), $donde ) )
	);
}

/* ------------------------------------------------------------------------
   Hero
   --------------------------------------------------------------------- */

/**
 * Evento del hero nuevo: el primero con inscripción abierta que esté
 * marcado como principal; si ninguno lo está, el próximo abierto por fecha.
 * Null si no hay ninguno abierto: el hero muestra solo la identidad.
 *
 * @return WP_Post|null
 */
function asp_evento_hero(): ?WP_Post {
	static $hero = false;
	if ( false !== $hero ) {
		return $hero;
	}
	$abiertos = array_values(
		array_filter(
			asp_eventos_proximos()->posts,
			static fn( WP_Post $p ): bool => 'abierta' === asp_evento_estado( $p->ID ) && asp_evento_tiene_boton( $p->ID )
		)
	);
	$hero = null;
	foreach ( $abiertos as $post ) {
		if ( get_post_meta( $post->ID, 'evento_destacado', true ) ) {
			$hero = $post;
			break;
		}
	}
	if ( ! $hero && ! empty( $abiertos ) ) {
		$hero = $abiertos[0];
	}
	return $hero;
}

/**
 * Evento del botón «Próximo evento» de la cabecera (inicio nuevo): el del
 * hero si hay uno con la inscripción abierta; si no, el próximo. Null donde
 * ese evento ya está a la vista (inicio, /eventos/ y su propia ficha): ahí
 * el botón repetía al de la página y no decía a qué llevaba (2-10-2026).
 * Lleva a la ficha, no directo a la plataforma de inscripción.
 */
function asp_cabecera_evento(): ?WP_Post {
	$evento = asp_evento_hero() ?? ( asp_eventos_proximos()->posts[0] ?? null );
	if ( ! $evento || is_front_page() || is_post_type_archive( 'evento' ) || is_single( $evento->ID ) ) {
		return null;
	}
	return $evento;
}

/**
 * Línea de identidad del ministerio: la de Personalizar → Inicio y, si está
 * vacía, la descripción del sitio (Ajustes → Generales).
 *
 * @return string
 */
function asp_inicio_identidad(): string {
	$linea = trim( (string) get_theme_mod( 'asp_identidad', '' ) );
	return '' !== $linea ? $linea : trim( (string) get_bloginfo( 'description' ) );
}

/**
 * Foto de fondo del hero nuevo: la del evento abierto si tiene, si no la
 * general de Personalizar. 0 si no hay.
 *
 * @return int
 */
function asp_inicio_foto_id(): int {
	static $id = null;
	if ( null === $id ) {
		$evento = asp_evento_hero();
		$id     = $evento ? absint( get_post_meta( $evento->ID, 'evento_foto', true ) ) : 0;
		if ( ! $id || ! wp_attachment_is_image( $id ) ) {
			$id = absint( get_theme_mod( 'asp_hero_imagen', 0 ) );
		}
	}
	return $id;
}

/**
 * Datos del evento para el hero, ya priorizados (29-9-2026): lo que decide
 * la inscripción va arriba y grande (tipo, título, fecha y lugar); quiénes
 * enseñan, con foto chica; para quién es y el cupo en una línea
 * secundaria; el precio queda en la ficha del evento. Todo lo opcional llega vacío si
 * no se cargó, y la plantilla lo omite.
 *
 * @param int $id Evento.
 * @return array{tipo:string,titulo:string,publico:string,cupo:string,fecha:string,iso:string,lugar:string,estado:string,faltan:string,oradores:WP_Post[],url:string,registro:string}
 */
function asp_inicio_hero_datos( int $id ): array {
	$iniciativa = asp_evento_iniciativa( $id );
	$inicio     = (string) get_post_meta( $id, 'evento_fecha_inicio', true );
	return [
		'tipo'     => $iniciativa ? get_the_title( $iniciativa ) : '',
		'titulo'   => get_the_title( $id ),
		'publico'  => $iniciativa ? trim( (string) get_post_meta( $iniciativa->ID, 'iniciativa_publico', true ) ) : '',
		'cupo'     => trim( (string) get_post_meta( $id, 'evento_cupo', true ) ),
		/* El año solo si no es el actual: en noviembre, «de 2026» sobra. */
		'fecha'    => asp_evento_fecha_texto( $id, asp_evento_anio( $id ) !== (int) current_time( 'Y' ) ),
		'iso'      => asp_fecha_iso( $inicio ),
		'lugar'    => asp_evento_sede_y_lugar( $id ),
		'estado'   => asp_evento_estado_etiqueta( asp_evento_estado( $id ), $id ),
		'faltan'   => asp_evento_faltan_texto( $id ),
		'oradores' => asp_evento_relacionados( $id, 'evento_oradores', 'persona' ),
		'url'      => (string) get_permalink( $id ),
		'registro' => asp_evento_url_registro( $id ),
	];
}

/* ------------------------------------------------------------------------
   Quiénes somos y confianza
   --------------------------------------------------------------------- */

/**
 * Cifras de trayectoria cargadas en Personalizar → Inicio. Un par sin
 * número o sin texto no se muestra.
 *
 * @return array<int, array{numero:string,texto:string}>
 */
function asp_inicio_cifras(): array {
	$cifras = [];
	foreach ( [ 1, 2, 3 ] as $n ) {
		$numero = trim( (string) get_theme_mod( "asp_cifra_{$n}_numero", '' ) );
		$texto  = trim( (string) get_theme_mod( "asp_cifra_{$n}_texto", '' ) );
		if ( '' !== $numero && '' !== $texto ) {
			$cifras[] = [ 'numero' => $numero, 'texto' => $texto ];
		}
	}
	return $cifras;
}

/**
 * Testimonio de Personalizar, o null si falta el texto o el nombre.
 *
 * @return array{texto:string,nombre:string,iglesia:string}|null
 */
function asp_inicio_testimonio(): ?array {
	$t = [
		'texto'   => trim( (string) get_theme_mod( 'asp_testimonio_texto', '' ) ),
		'nombre'  => trim( (string) get_theme_mod( 'asp_testimonio_nombre', '' ) ),
		'iglesia' => trim( (string) get_theme_mod( 'asp_testimonio_iglesia', '' ) ),
	];
	return ( '' !== $t['texto'] && '' !== $t['nombre'] ) ? $t : null;
}

/* ------------------------------------------------------------------------
   Cómo servimos
   --------------------------------------------------------------------- */

/**
 * Datos de una iniciativa para su tarjeta del inicio nuevo.
 *
 * El país sale del evento más reciente de la iniciativa (próximo o pasado):
 * así se distingue la conferencia de Argentina de la de Estados Unidos sin
 * un campo más.
 *
 * @param int $id Iniciativa.
 * @return array{foto:string,bajada:string,publico:string,pais:string,proxima:string}
 */
function asp_inicio_iniciativa( int $id ): array {
	$prox   = asp_iniciativa_proximo( $id );
	$ultimo = $prox ?: ( asp_eventos_de_iniciativa( $id, false )[0] ?? null );
	$foto   = absint( get_post_meta( $id, 'iniciativa_imagen', true ) );
	return [
		'foto'    => $foto ? (string) wp_get_attachment_image( $foto, 'asp-tarjeta', false, [ 'loading' => 'lazy', 'alt' => '', 'class' => 'asp-inicio-servir__foto' ] ) : '',
		'bajada'  => trim( (string) get_post_meta( $id, 'iniciativa_bajada', true ) ),
		'publico' => trim( (string) get_post_meta( $id, 'iniciativa_publico', true ) ),
		'pais'    => $ultimo ? asp_evento_pais( $ultimo->ID ) : '',
		'proxima' => $prox ? implode( ' · ', array_filter( [ asp_evento_fecha_texto( $prox->ID ), asp_evento_ciudad( $prox->ID ) ] ) ) : '',
	];
}

/* ------------------------------------------------------------------------
   Próximos eventos
   --------------------------------------------------------------------- */

/**
 * Próximos eventos por fecha, incluido el del hero (1-10-2026: la agenda
 * es el calendario completo; el hero solo destaca uno).
 *
 * @param int $cantidad Máximo.
 * @return WP_Post[]
 */
function asp_inicio_proximos( int $cantidad = 6 ): array {
	return asp_eventos_proximos( $cantidad )->posts;
}

/**
 * Eventos de «Próximos eventos» en el inicio (4-12-2026): los que vienen
 * sin el del hero, que ya está arriba, hasta $max, con la nota de los
 * encadenados («A continuación de…»), igual que en /eventos/.
 *
 * @param int $max Cuántos mostrar.
 * @return array{hay:bool,eventos:WP_Post[],notas:array<int,string>}
 */
function asp_inicio_agenda( int $max = 3 ): array {
	static $agenda = [];
	if ( isset( $agenda[ $max ] ) ) {
		return $agenda[ $max ];
	}
	$proximos = asp_inicio_proximos( -1 );
	$hero     = asp_evento_hero();
	$resto    = array_values( array_filter( $proximos, static fn( WP_Post $p ): bool => ! $hero || $p->ID !== $hero->ID ) );
	$agenda[ $max ] = [
		'hay'     => ! empty( $proximos ),
		'eventos' => array_slice( $resto, 0, $max ),
		'notas'   => asp_eventos_encadenados( $proximos ),
	];
	return $agenda[ $max ];
}

/* ------------------------------------------------------------------------
   Cómo sumarte
   --------------------------------------------------------------------- */

/**
 * Kit de medios del próximo evento que tenga uno: el del hero primero.
 *
 * @return array{url:string,evento:string}|null
 */
function asp_inicio_kit(): ?array {
	$hero      = asp_evento_hero();
	$candidatos = array_merge( $hero ? [ $hero ] : [], asp_eventos_proximos()->posts );
	foreach ( $candidatos as $evento ) {
		$url = (string) get_post_meta( $evento->ID, 'evento_kit', true );
		if ( '' !== $url ) {
			return [ 'url' => $url, 'evento' => get_the_title( $evento ) ];
		}
	}
	return null;
}

/**
 * Motivos de oración cargados en Personalizar → Inicio.
 *
 * @return string[]
 */
function asp_inicio_motivos_oracion(): array {
	return array_values(
		array_filter(
			[
				trim( (string) get_theme_mod( 'asp_oracion_1', '' ) ),
				trim( (string) get_theme_mod( 'asp_oracion_2', '' ) ),
			]
		)
	);
}

/**
 * Tarjetas de "Cómo sumarte", en orden. Cada una trae su título,
 * su texto, una lista opcional y sus acciones; una tarjeta sin datos no
 * entra. Para sumar "Donar" más adelante alcanza con agregar una entrada
 * acá: la grilla se reacomoda sola.
 *
 * @return array<string, array{titulo:string,texto:string,lista:string[],acciones:array<int,array{texto:string,url:string,externo:bool}>}>
 */
function asp_inicio_participar(): array {
	static $memo = null;
	if ( null !== $memo ) {
		return $memo;
	}
	$tarjetas = [];

	$suscripcion = (string) get_theme_mod( 'asp_suscripcion_url', '' );
	$whatsapp    = (string) get_theme_mod( 'asp_red_whatsapp', '' );
	$acciones    = [];
	if ( $suscripcion ) {
		$acciones[] = [ 'texto' => __( 'Suscribite por mail', 'asp' ), 'url' => $suscripcion, 'externo' => true ];
	}
	if ( $whatsapp ) {
		$acciones[] = [ 'texto' => __( 'Unite al canal de WhatsApp', 'asp' ), 'url' => $whatsapp, 'externo' => true ];
	}
	if ( $acciones ) {
		$tarjetas['anuncios'] = [
			'titulo'   => __( 'Recibí los anuncios', 'asp' ),
			'texto'    => __( 'Enterate cuando se abre la inscripción de cada encuentro.', 'asp' ),
			'lista'    => [],
			'acciones' => $acciones,
		];
	}

	$kit = asp_inicio_kit();
	if ( $kit ) {
		$tarjetas['invitar'] = [
			'titulo'   => __( 'Invitá a otros', 'asp' ),
			/* translators: %s: nombre del evento */
			'texto'    => sprintf( __( 'Descargá las piezas de «%s» para compartir en tu iglesia y en redes.', 'asp' ), $kit['evento'] ),
			'lista'    => [],
			'acciones' => [ [ 'texto' => __( 'Descargar el kit', 'asp' ), 'url' => $kit['url'], 'externo' => false ] ],
		];
	}

	$motivos = asp_inicio_motivos_oracion();
	if ( $motivos ) {
		$tarjetas['orar'] = [
			'titulo'   => __( 'Orá por el ministerio', 'asp' ),
			'texto'    => '',
			'lista'    => $motivos,
			'acciones' => [],
		];
	}

	$contacto = asp_url_pagina_plantilla( 'templates/page-contacto.php' );
	if ( $contacto ) {
		$tarjetas['taller'] = [
			'titulo'   => __( 'Recibí un taller en tu iglesia', 'asp' ),
			'texto'    => __( 'Si tu iglesia quiere ser anfitriona de un taller, escribinos y lo conversamos.', 'asp' ),
			'lista'    => [],
			'acciones' => [ [ 'texto' => __( 'Escribinos', 'asp' ), 'url' => add_query_arg( 'motivo', 'taller', $contacto ) . '#escribinos', 'externo' => false ] ],
		];
	}

	$memo = $tarjetas;
	return $tarjetas;
}

/** Tarjetas mínimas para que «Cómo sumarte» tenga sección propia. */
const ASP_INICIO_PARTICIPAR_MIN = 2;

/**
 * Si «Cómo sumarte» va como sección (4-12-2026): con una sola
 * tarjeta era una pantalla entera para una línea; esa línea pasa a Quiénes
 * somos (ver asp_inicio_somos_extras()).
 *
 * @return bool
 */
function asp_inicio_participar_visible(): bool {
	return count( asp_inicio_participar() ) >= ASP_INICIO_PARTICIPAR_MIN;
}

/**
 * Iniciativas de «Cómo servimos»: solo las que tienen foto o bajada
 * (4-12-2026). Un nombre solo, sin qué es ni imagen, no justificaba una
 * sección; sin ninguna completa, la sección no aparece y los nombres van en
 * una línea dentro de Quiénes somos.
 *
 * @return WP_Post[]
 */
function asp_inicio_servir(): array {
	static $servir = null;
	if ( null !== $servir ) {
		return $servir;
	}
	$servir = array_values(
		array_filter(
			asp_iniciativas_portada( 6 ),
			static function ( WP_Post $p ): bool {
				$i = asp_inicio_iniciativa( $p->ID );
				return ! empty( $i['foto'] ) || ! empty( $i['bajada'] );
			}
		)
	);
	return $servir;
}

/**
 * Lo que Quiénes somos absorbe cuando las secciones propias no aparecen:
 * los nombres de las iniciativas (sin «Cómo servimos») y el pedido de
 * taller (sin «Cómo sumarte»).
 *
 * @return array{iniciativas:WP_Post[],taller:string,lateral:bool}
 */
function asp_inicio_somos_extras(): array {
	$tarjetas = asp_inicio_participar();
	$aliados  = asp_aliados_franja();
	return [
		'iniciativas' => empty( asp_inicio_servir() ) ? asp_iniciativas_portada( 6 ) : [],
		'taller'      => ( ! asp_inicio_participar_visible() && isset( $tarjetas['taller'] ) ) ? $tarjetas['taller']['acciones'][0]['url'] : '',
		/* La columna de la derecha solo si tiene algo (cifras, aliados o, para
		   quien administra, el aviso de lo que falta). */
		'lateral'     => ! empty( asp_inicio_cifras() ) || ! empty( $aliados['con_logo'] ) || ! empty( $aliados['sin_logo'] ) || current_user_can( 'edit_theme_options' ),
	];
}

/**
 * Artículos del inicio: el último aparte si es reciente (va en grande) y
 * la lista con el resto, cinco en total.
 *
 * @return array{primero:?WP_Post,lista:WP_Post[]}
 */
function asp_inicio_articulos(): array {
	$articulos = asp_articulos_portada( 5 );
	$primero   = ( $articulos && asp_inicio_articulo_reciente( $articulos[0]->ID ) ) ? array_shift( $articulos ) : null;
	return [ 'primero' => $primero, 'lista' => $articulos ];
}

/**
 * Qué tarjetas de "Cómo sumarte" faltan cargar, para el aviso de
 * quien administra.
 *
 * @return array<int, array{falta:string,donde:string}>
 */
function asp_inicio_participar_faltan(): array {
	$tarjetas = asp_inicio_participar();
	$faltan   = [];
	if ( ! isset( $tarjetas['anuncios'] ) ) {
		$faltan[] = [ 'falta' => __( 'link de suscripción por mail o del canal de WhatsApp', 'asp' ), 'donde' => __( 'Personalizar → Inicio', 'asp' ) ];
	}
	if ( ! isset( $tarjetas['invitar'] ) ) {
		$faltan[] = [ 'falta' => __( 'kit de medios del próximo evento', 'asp' ), 'donde' => __( 'Eventos → el evento → Más detalles → Kit de medios', 'asp' ) ];
	}
	if ( ! isset( $tarjetas['orar'] ) ) {
		$faltan[] = [ 'falta' => __( 'motivos de oración', 'asp' ), 'donde' => __( 'Personalizar → Inicio', 'asp' ) ];
	}
	return $faltan;
}

/* ------------------------------------------------------------------------
   Artículos
   --------------------------------------------------------------------- */

/** Meses en que un artículo todavía se muestra en grande en el inicio. */
const ASP_INICIO_ARTICULO_RECIENTE_MESES = 3;

/**
 * Si el último artículo va en grande (4-12-2026): solo si es reciente. Uno
 * viejo con el rótulo «Último artículo» y foto grande hacía parecer
 * abandonado el sitio; en ese caso todos van en la lista.
 *
 * @param int $id Artículo.
 * @return bool
 */
function asp_inicio_articulo_reciente( int $id ): bool {
	$fecha = get_post_datetime( $id );
	return $fecha && $fecha > current_datetime()->modify( '-' . ASP_INICIO_ARTICULO_RECIENTE_MESES . ' months' );
}

/**
 * Rótulo de un artículo: la serie si es parte de una, si no la categoría.
 * Vacío si solo tiene «Sin categoría».
 *
 * @param int $id Artículo.
 * @return string
 */
function asp_inicio_articulo_rotulo( int $id ): string {
	$serie = asp_serie_de_articulo( $id );
	if ( $serie ) {
		return $serie->name;
	}
	$cat = get_the_category( $id );
	return ( ! empty( $cat ) && 'uncategorized' !== $cat[0]->slug ) ? $cat[0]->name : '';
}
