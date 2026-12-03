<?php
/**
 * Filtros del archivo de predicaciones (3-12-2026): conferencia, orador,
 * libro de la Biblia y año, combinables entre sí y con el buscador de texto.
 *
 * Es un formulario GET que se resuelve en el servidor: funciona sin
 * JavaScript y cada combinación es un link que se puede compartir. Las
 * opciones salen de los datos (nadie carga una lista a mano):
 *
 * - Conferencia: el evento vinculado (predicacion_evento).
 * - Orador: la persona vinculada o, si no hay, el nombre que trae el
 *   título de YouTube (asp_predicacion_titulo_partes).
 * - Libro: solo si el pasaje está escrito, en el campo «Pasaje» o al
 *   principio de un tramo del título («Eclesiastés 3:1-15 - …»). No se
 *   deduce del tema: una predicación sin pasaje escrito no tiene libro.
 * - Año: la fecha efectiva (asp_predicacion_fecha_ymd).
 *
 * Son ~120 predicaciones: se filtran en memoria sobre asp_predicaciones().
 *
 * @package asp
 */

defined( 'ABSPATH' ) || exit;

const ASP_PREDICACIONES_POR_PAGINA = 24;

/**
 * Los 66 libros en orden canónico, con el nombre que se muestra. La clave
 * es la forma de buscarlo en un texto (sin tildes, en minúscula).
 *
 * @return array<string,string>
 */
function asp_biblia_libros(): array {
	$libros = [ 'Génesis', 'Éxodo', 'Levítico', 'Números', 'Deuteronomio', 'Josué', 'Jueces', 'Rut', '1 Samuel', '2 Samuel', '1 Reyes', '2 Reyes', '1 Crónicas', '2 Crónicas', 'Esdras', 'Nehemías', 'Ester', 'Job', 'Salmos', 'Proverbios', 'Eclesiastés', 'Cantares', 'Isaías', 'Jeremías', 'Lamentaciones', 'Ezequiel', 'Daniel', 'Oseas', 'Joel', 'Amós', 'Abdías', 'Jonás', 'Miqueas', 'Nahúm', 'Habacuc', 'Sofonías', 'Hageo', 'Zacarías', 'Malaquías', 'Mateo', 'Marcos', 'Lucas', 'Juan', 'Hechos', 'Romanos', '1 Corintios', '2 Corintios', 'Gálatas', 'Efesios', 'Filipenses', 'Colosenses', '1 Tesalonicenses', '2 Tesalonicenses', '1 Timoteo', '2 Timoteo', 'Tito', 'Filemón', 'Hebreos', 'Santiago', '1 Pedro', '2 Pedro', '1 Juan', '2 Juan', '3 Juan', 'Judas', 'Apocalipsis' ];
	$salida = [];
	foreach ( $libros as $libro ) {
		$salida[ asp_clave_libro( $libro ) ] = $libro;
	}
	return $salida;
}

/**
 * Forma comparable de un nombre de libro: sin tildes, minúscula, «Salmo» y
 * «Salmos» iguales.
 *
 * @param string $texto Texto.
 * @return string
 */
function asp_clave_libro( string $texto ): string {
	$t = mb_strtolower( remove_accents( trim( $texto ) ) );
	$t = (string) preg_replace( '/\s+/u', ' ', $t );
	return 'salmo' === $t ? 'salmos' : $t;
}

/**
 * Libro de una predicación, o '' si el pasaje no está escrito. Primero el
 * campo «Pasaje»; si está vacío, un tramo del título que empiece con
 * «Libro capítulo» (ej. «1 Pedro 3:13-16», «Salmo 114», «Isaías 6»).
 *
 * @param int $post_id Predicación.
 * @return string Nombre del libro tal como se muestra.
 */
function asp_predicacion_libro( int $post_id ): string {
	$libros  = asp_biblia_libros();
	$fuentes = [ (string) get_post_meta( $post_id, 'predicacion_pasaje', true ) ];
	$titulo  = html_entity_decode( (string) get_post_field( 'post_title', $post_id ), ENT_QUOTES, 'UTF-8' );
	if ( function_exists( 'normalizer_normalize' ) ) {
		$titulo = (string) ( normalizer_normalize( $titulo, Normalizer::FORM_C ) ?: $titulo );
	}
	foreach ( preg_split( '/\s+[-–|]\s*|\s*[-–|]\s+/u', $titulo ) ?: [] as $tramo ) {
		$fuentes[] = $tramo;
	}
	foreach ( $fuentes as $texto ) {
		/* «[1-3] Nombre capítulo»: el número de capítulo es lo que separa
		   «Juan 17» (un pasaje) de «Juan Sánchez» (un orador). */
		if ( preg_match( '/^\s*["“«]?\s*((?:[1-3]\s+)?[\p{L}]+)\s+\d{1,3}\b/u', $texto, $m ) ) {
			$clave = asp_clave_libro( $m[1] );
			if ( isset( $libros[ $clave ] ) ) {
				return $libros[ $clave ];
			}
		}
	}
	return '';
}

/**
 * Clave para agrupar a un orador en el filtro: la de asp_clave_nombre()
 * (sin tildes ni mayúsculas) y, además, sin iniciales sueltas ni «Jr»/«Sr».
 * Los títulos de YouTube escriben al mismo orador de varias formas
 * («Rodney Brown», «Rodney C Brown», «Rodney C Brown Jr»). Solo se usa
 * para agrupar: el nombre que se muestra es la grafía más usada.
 *
 * @param string $nombre Nombre.
 * @return string
 */
function asp_clave_orador( string $nombre ): string {
	$palabras = preg_split( '/\s+/u', asp_clave_nombre( str_replace( [ '.', ',' ], ' ', $nombre ) ) ) ?: [];
	$palabras = array_filter( $palabras, static fn( string $p ): bool => mb_strlen( $p ) > 1 && ! in_array( $p, [ 'jr', 'sr' ], true ) );
	return implode( ' ', $palabras );
}

/**
 * Filtros pedidos en la URL, ya saneados.
 *
 * @return array{conferencia:int,orador:string,libro:string,anio:int,buscar:string,pagina:int}
 */
function asp_predicaciones_filtros(): array {
	static $f = null;
	if ( null !== $f ) {
		return $f;
	}
	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- filtros públicos por GET, solo lectura.
	$leer = static fn( string $clave ): string => isset( $_GET[ $clave ] ) ? mb_substr( trim( sanitize_text_field( wp_unslash( (string) $_GET[ $clave ] ) ) ), 0, 80 ) : '';
	// phpcs:enable

	$conferencia = 0;
	$slug        = sanitize_title( $leer( 'conferencia' ) );
	if ( '' !== $slug ) {
		$evento      = get_page_by_path( $slug, OBJECT, 'evento' );
		$conferencia = $evento instanceof WP_Post ? $evento->ID : 0;
	}
	$libro  = $leer( 'libro' );
	$libros = asp_biblia_libros();
	$f      = [
		'conferencia' => $conferencia,
		'orador'      => $leer( 'orador' ),
		'libro'       => $libros[ asp_clave_libro( $libro ) ] ?? '',
		'anio'        => absint( $leer( 'anio' ) ),
		'buscar'      => asp_predicaciones_termino(),
		'pagina'      => max( 1, absint( $leer( 'pagina' ) ) ),
	];
	return $f;
}

/**
 * ¿Hay algún filtro o búsqueda activos?
 *
 * @return bool
 */
function asp_predicaciones_hay_filtros(): bool {
	$f = asp_predicaciones_filtros();
	return $f['conferencia'] || '' !== $f['orador'] || '' !== $f['libro'] || $f['anio'] || '' !== $f['buscar'];
}

/**
 * Datos de cada predicación que usan los filtros, calculados una vez por
 * pedido.
 *
 * @return array<int, array{evento:int,orador:string,libro:string,anio:int}>
 */
function asp_predicaciones_indice(): array {
	static $indice = null;
	if ( null !== $indice ) {
		return $indice;
	}
	$indice = [];
	foreach ( asp_predicaciones() as $p ) {
		$fecha             = asp_fecha_partes( asp_predicacion_fecha_ymd( $p->ID ) );
		$indice[ $p->ID ] = [
			'evento' => absint( get_post_meta( $p->ID, 'predicacion_evento', true ) ),
			'orador' => asp_predicacion_titulo_partes( $p->ID )['orador'],
			'libro'  => asp_predicacion_libro( $p->ID ),
			'anio'   => $fecha ? (int) $fecha['anio'] : 0,
		];
	}
	return $indice;
}

/**
 * Predicaciones que cumplen todos los filtros, de la más nueva a la más
 * vieja.
 *
 * @param array{conferencia:int,orador:string,libro:string,anio:int,buscar:string,pagina:int} $f Filtros.
 * @return WP_Post[]
 */
function asp_predicaciones_filtradas( array $f ): array {
	$base   = '' !== $f['buscar'] ? asp_predicaciones_buscar( $f['buscar'] ) : asp_predicaciones();
	$indice = asp_predicaciones_indice();
	$orador = asp_clave_orador( $f['orador'] );
	return array_values(
		array_filter(
			$base,
			static function ( WP_Post $p ) use ( $f, $indice, $orador ): bool {
				$d = $indice[ $p->ID ] ?? null;
				if ( ! $d ) {
					return false;
				}
				return ( ! $f['conferencia'] || $d['evento'] === $f['conferencia'] )
					&& ( '' === $orador || asp_clave_orador( $d['orador'] ) === $orador )
					&& ( '' === $f['libro'] || $d['libro'] === $f['libro'] )
					&& ( ! $f['anio'] || $d['anio'] === $f['anio'] );
			}
		)
	);
}

/**
 * Opciones de cada filtro, con cuántas predicaciones tiene cada una. Un
 * filtro con una sola opción no ayuda a elegir y no se muestra (lo decide
 * la plantilla).
 *
 * @return array{conferencias:array<string,string>,oradores:array<string,int>,libros:array<string,int>,anios:array<int,int>}
 */
function asp_predicaciones_opciones(): array {
	$cache = get_transient( 'asp_predicaciones_opciones' );
	if ( is_array( $cache ) ) {
		return $cache;
	}
	$eventos  = [];
	$oradores = [];
	$grafias  = [];
	$libros   = [];
	$anios    = [];
	foreach ( asp_predicaciones_indice() as $d ) {
		if ( $d['evento'] ) {
			$eventos[ $d['evento'] ] = true;
		}
		if ( '' !== $d['orador'] ) {
			/* «Sugel Michelén» y «Sugél Michelén», o «Rodney Brown» y
			   «Rodney C Brown Jr», son la misma persona: se agrupan por la
			   clave y se muestra la grafía más usada. */
			$clave                          = asp_clave_orador( $d['orador'] );
			$grafias[ $clave ][ $d['orador'] ] = ( $grafias[ $clave ][ $d['orador'] ] ?? 0 ) + 1;
		}
		if ( '' !== $d['libro'] ) {
			$libros[ $d['libro'] ] = ( $libros[ $d['libro'] ] ?? 0 ) + 1;
		}
		if ( $d['anio'] ) {
			$anios[ $d['anio'] ] = ( $anios[ $d['anio'] ] ?? 0 ) + 1;
		}
	}

	foreach ( $grafias as $variantes ) {
		arsort( $variantes );
		$oradores[ (string) array_key_first( $variantes ) ] = array_sum( $variantes );
	}

	/* Conferencias de la más nueva a la más vieja, con el slug como valor
	   (la URL se lee: ?conferencia=el-alma-del-pastor). El rótulo suma el
	   año: hay títulos que se repiten de una edición a otra. */
	$conferencias = [];
	$ids          = array_keys( $eventos );
	usort( $ids, static fn( int $a, int $b ) => strcmp( (string) get_post_meta( $b, 'evento_fecha_inicio', true ), (string) get_post_meta( $a, 'evento_fecha_inicio', true ) ) );
	foreach ( $ids as $id ) {
		$anio = asp_evento_anio( $id );
		$conferencias[ (string) get_post_field( 'post_name', $id ) ] = get_the_title( $id ) . ( $anio ? ' · ' . $anio : '' );
	}

	/* Oradores por nombre, como se los conoce. */
	uksort( $oradores, static fn( string $a, string $b ) => strcmp( asp_clave_nombre( $a ), asp_clave_nombre( $b ) ) );

	/* Libros en orden canónico. */
	$orden = array_flip( array_values( asp_biblia_libros() ) );
	uksort( $libros, static fn( string $a, string $b ) => ( $orden[ $a ] ?? 99 ) <=> ( $orden[ $b ] ?? 99 ) );

	krsort( $anios );

	$cache = [
		'conferencias' => $conferencias,
		'oradores'     => $oradores,
		'libros'       => $libros,
		'anios'        => $anios,
	];
	set_transient( 'asp_predicaciones_opciones', $cache, DAY_IN_SECONDS );
	return $cache;
}

/**
 * Al guardar o borrar una predicación o un evento, las opciones se
 * recalculan.
 *
 * @return void
 */
function asp_limpiar_predicaciones_opciones(): void {
	delete_transient( 'asp_predicaciones_opciones' );
}
add_action( 'save_post_predicacion', 'asp_limpiar_predicaciones_opciones' );
add_action( 'save_post_evento', 'asp_limpiar_predicaciones_opciones' );
add_action( 'deleted_post', 'asp_limpiar_predicaciones_opciones' );

/**
 * URL del archivo con estos filtros (los vacíos no se escriben).
 *
 * @param array<string,string|int> $filtros Clave => valor.
 * @return string
 */
function asp_predicaciones_url( array $filtros = [] ): string {
	$filtros = array_filter( $filtros, static fn( $v ) => '' !== (string) $v && 0 !== $v );
	return add_query_arg( array_map( 'rawurlencode', array_map( 'strval', $filtros ) ), (string) get_post_type_archive_link( 'predicacion' ) );
}

/**
 * Link al archivo filtrado por la conferencia de un evento.
 *
 * @param int $evento_id Evento.
 * @return string
 */
function asp_predicaciones_url_evento( int $evento_id ): string {
	return asp_predicaciones_url( [ 'conferencia' => (string) get_post_field( 'post_name', $evento_id ) ] );
}

/**
 * Los filtros activos como texto, para el título de los resultados
 * («El alma del pastor · Brian Croft»).
 *
 * @param array{conferencia:int,orador:string,libro:string,anio:int,buscar:string,pagina:int} $f Filtros.
 * @return string[]
 */
function asp_predicaciones_filtros_texto( array $f ): array {
	return array_values(
		array_filter(
			[
				'' !== $f['buscar'] ? '«' . $f['buscar'] . '»' : '',
				$f['conferencia'] ? get_the_title( $f['conferencia'] ) : '',
				$f['orador'],
				$f['libro'],
				$f['anio'] ? (string) $f['anio'] : '',
			]
		)
	);
}

/**
 * Formulario del archivo: texto y selectores. Cada selector aparece solo
 * si tiene dos opciones o más.
 *
 * @return void
 */
function asp_filtros_predicaciones(): void {
	$f   = asp_predicaciones_filtros();
	$o   = asp_predicaciones_opciones();
	$sel = static function ( string $nombre, string $etiqueta, string $todos, array $opciones, string $actual ): void {
		if ( count( $opciones ) < 2 ) {
			return;
		}
		$id = 'filtro-' . $nombre;
		?>
		<div class="asp-filtro">
			<label class="asp-filtro__etiqueta" for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $etiqueta ); ?></label>
			<select class="asp-filtro__campo" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $nombre ); ?>">
				<option value=""><?php echo esc_html( $todos ); ?></option>
				<?php foreach ( $opciones as $valor => $texto ) : ?>
					<option value="<?php echo esc_attr( (string) $valor ); ?>"<?php selected( (string) $valor, $actual ); ?>><?php echo esc_html( $texto ); ?></option>
				<?php endforeach; ?>
			</select>
		</div>
		<?php
	};
	$con_cuenta = static function ( array $opciones ): array {
		$salida = [];
		foreach ( $opciones as $nombre => $n ) {
			$salida[ (string) $nombre ] = sprintf( '%1$s (%2$d)', $nombre, $n );
		}
		return $salida;
	};
	$conf_actual = $f['conferencia'] ? (string) get_post_field( 'post_name', $f['conferencia'] ) : '';
	?>
	<form class="asp-filtros" role="search" method="get" action="<?php echo esc_url( (string) get_post_type_archive_link( 'predicacion' ) ); ?>">
		<div class="asp-filtro asp-filtro--texto">
			<label class="asp-filtro__etiqueta" for="filtro-buscar"><?php esc_html_e( 'Buscar', 'asp' ); ?></label>
			<input class="asp-filtro__campo" id="filtro-buscar" type="search" name="buscar" value="<?php echo esc_attr( $f['buscar'] ); ?>" placeholder="<?php esc_attr_e( 'Pasaje, orador o tema', 'asp' ); ?>" autocomplete="off" enterkeyhint="search">
		</div>
		<?php
		$sel( 'conferencia', __( 'Conferencia', 'asp' ), __( 'Todas', 'asp' ), $o['conferencias'], $conf_actual );
		$sel( 'orador', __( 'Orador', 'asp' ), __( 'Todos', 'asp' ), $con_cuenta( $o['oradores'] ), $f['orador'] );
		$sel( 'libro', __( 'Libro de la Biblia', 'asp' ), __( 'Todos', 'asp' ), $con_cuenta( $o['libros'] ), $f['libro'] );
		$sel( 'anio', __( 'Año', 'asp' ), __( 'Todos', 'asp' ), $con_cuenta( $o['anios'] ), $f['anio'] ? (string) $f['anio'] : '' );
		?>
		<div class="asp-filtros__acciones">
			<button class="asp-btn" type="submit"><?php esc_html_e( 'Filtrar', 'asp' ); ?></button>
			<?php if ( asp_predicaciones_hay_filtros() ) : ?>
				<a class="asp-cta-link" href="<?php echo esc_url( asp_predicaciones_url() ); ?>"><?php esc_html_e( 'Limpiar filtros', 'asp' ); ?></a>
			<?php endif; ?>
		</div>
	</form>
	<?php
}

/**
 * Cuántas predicaciones tiene un evento (para el archivo de eventos).
 *
 * @param int $evento_id Evento.
 * @return int
 */
function asp_evento_cantidad_predicaciones( int $evento_id ): int {
	return count( array_filter( asp_predicaciones_indice(), static fn( array $d ): bool => $d['evento'] === $evento_id ) );
}
