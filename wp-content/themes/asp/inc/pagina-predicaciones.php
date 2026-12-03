<?php
/**
 * Página de Predicaciones (/recursos/predicaciones/), rediseño del
 * 3-12-2026: datos compartidos por las secciones.
 *
 * @package asp
 */

defined( 'ABSPATH' ) || exit;

/**
 * Las conferencias que tienen predicaciones, de la más nueva a la más vieja,
 * con sus sesiones en el orden del programa. Calculado una vez por pedido.
 *
 * @return array<int, array{evento:WP_Post,anio:int,lugar:string,n:int,sesiones:WP_Post[],oradores:string[],url:string,ancla:string,flyer:bool}>
 */
function asp_conferencias_con_predicaciones(): array {
	static $salida = null;
	if ( null !== $salida ) {
		return $salida;
	}
	$salida = [];
	foreach ( array_keys( asp_predicaciones_opciones()['conferencias'] ) as $slug ) {
		$evento = get_page_by_path( (string) $slug, OBJECT, 'evento' );
		if ( ! $evento || 'publish' !== $evento->post_status ) {
			continue;
		}
		$sesiones = asp_predicaciones_de_evento( $evento->ID );
		if ( ! $sesiones ) {
			continue;
		}
		/* Oradores por cantidad de sesiones en esta conferencia; a igual
		   cantidad, por orden de aparición. */
		$cuenta = [];
		foreach ( $sesiones as $s ) {
			$o = asp_predicacion_titulo_partes( $s->ID )['orador'];
			if ( '' !== $o ) {
				$cuenta[ $o ] = ( $cuenta[ $o ] ?? 0 ) + 1;
			}
		}
		$orden = array_flip( array_keys( $cuenta ) );
		uksort( $cuenta, static fn( $a, $b ) => ( $cuenta[ $b ] <=> $cuenta[ $a ] ) ?: ( $orden[ $a ] <=> $orden[ $b ] ) );

		$salida[] = [
			'evento'   => $evento,
			'anio'     => asp_evento_anio( $evento->ID ),
			'lugar'    => implode( ', ', array_filter( [ asp_evento_ciudad( $evento->ID ), asp_evento_pais( $evento->ID ) ] ) ),
			'n'        => count( $sesiones ),
			'sesiones' => $sesiones,
			'oradores' => array_map( 'strval', array_keys( $cuenta ) ),
			'url'      => asp_predicaciones_url_evento( $evento->ID ),
			'ancla'    => 'conferencia-' . $evento->post_name,
			'flyer'    => (bool) absint( get_post_meta( $evento->ID, 'evento_flyer', true ) ),
		];
	}
	return $salida;
}

/**
 * Las mismas conferencias agrupadas por año, del más nuevo al más viejo.
 *
 * @return array<int, array<int, array>> Año => conferencias.
 */
function asp_conferencias_por_anio(): array {
	$grupos = [];
	foreach ( asp_conferencias_con_predicaciones() as $c ) {
		$grupos[ $c['anio'] ][] = $c;
	}
	krsort( $grupos );
	return $grupos;
}

/**
 * «Sugel Michelén, Greg Travis y 4 más».
 *
 * @param string[] $oradores Nombres, del que más predicó al que menos.
 * @param int      $maximo   Cuántos nombrar.
 * @return string
 */
function asp_oradores_resumen( array $oradores, int $maximo = 2 ): string {
	if ( count( $oradores ) <= $maximo + 1 ) {
		return count( $oradores ) > 1
			/* translators: 1: nombres separados por coma, 2: último nombre */
			? sprintf( __( '%1$s y %2$s', 'asp' ), implode( ', ', array_slice( $oradores, 0, -1 ) ), end( $oradores ) )
			: implode( '', $oradores );
	}
	/* translators: 1: nombres, 2: cuántos más */
	return sprintf( __( '%1$s y %2$d más', 'asp' ), implode( ', ', array_slice( $oradores, 0, $maximo ) ), count( $oradores ) - $maximo );
}

/**
 * Cifras de la bajada, contadas en vivo.
 *
 * @return array{predicaciones:int,conferencias:int,desde:int,hasta:int}
 */
function asp_predicaciones_cifras(): array {
	$confs = asp_conferencias_con_predicaciones();
	$anios = array_filter( wp_list_pluck( $confs, 'anio' ) );
	return [
		'predicaciones' => count( asp_predicaciones_indice() ),
		'conferencias'  => count( $confs ),
		'desde'         => $anios ? min( $anios ) : 0,
		'hasta'         => $anios ? max( $anios ) : 0,
	];
}

/* ------------------------------------------------------------------------
   Cabecera, buscador y resultados
   --------------------------------------------------------------------- */

/**
 * Bajada de la cabecera con las cifras en vivo: «115 predicaciones de 15
 * conferencias, de 2015 a 2025». Vacía si no hay predicaciones.
 *
 * @return string
 */
function asp_pred_cab_bajada(): string {
	$c = asp_predicaciones_cifras();
	if ( ! $c['predicaciones'] ) {
		return '';
	}
	/* translators: %s: cantidad de predicaciones */
	$texto = sprintf( _n( '%s predicación', '%s predicaciones', $c['predicaciones'], 'asp' ), number_format_i18n( $c['predicaciones'] ) );
	if ( $c['conferencias'] ) {
		/* translators: %s: cantidad de conferencias */
		$texto .= ' ' . sprintf( _n( 'de %s conferencia', 'de %s conferencias', $c['conferencias'], 'asp' ), number_format_i18n( $c['conferencias'] ) );
	}
	if ( $c['desde'] && $c['hasta'] && $c['desde'] !== $c['hasta'] ) {
		/* translators: 1: primer año, 2: último año */
		$texto .= ', ' . sprintf( __( 'de %1$d a %2$d', 'asp' ), $c['desde'], $c['hasta'] );
	} elseif ( $c['hasta'] ) {
		/* translators: %d: año */
		$texto .= ', ' . sprintf( __( 'de %d', 'asp' ), $c['hasta'] );
	}
	return $texto . '.';
}

/**
 * Slug de la conferencia filtrada, o ''.
 *
 * @param array $f Filtros (asp_predicaciones_filtros()).
 * @return string
 */
function asp_pred_cab_slug_conferencia( array $f ): string {
	return $f['conferencia'] ? (string) get_post_field( 'post_name', $f['conferencia'] ) : '';
}

/**
 * Los filtros en forma de parámetros de URL, para armar links que quitan
 * uno o cambian de página sin perder los demás.
 *
 * @param array $f Filtros.
 * @return array<string,string|int>
 */
function asp_pred_cab_params( array $f ): array {
	return [
		'buscar'      => $f['buscar'],
		'orador'      => $f['orador'],
		'conferencia' => asp_pred_cab_slug_conferencia( $f ),
		'libro'       => $f['libro'],
		'anio'        => $f['anio'],
	];
}

/**
 * Formulario corto de la cabecera: texto, orador y «Buscar». GET al
 * archivo, sin JavaScript. Conferencia, libro y año ya no tienen control
 * propio (el índice los reemplaza), pero si vienen en la URL viajan
 * ocultos para que buscar no los pierda; para quitarlos están las chips.
 *
 * @return void
 */
function asp_pred_cab_formulario(): void {
	$f        = asp_predicaciones_filtros();
	$oradores = asp_predicaciones_opciones()['oradores'];
	$ocultos  = array_filter(
		[
			'conferencia' => asp_pred_cab_slug_conferencia( $f ),
			'libro'       => $f['libro'],
			'anio'        => $f['anio'] ? (string) $f['anio'] : '',
		]
	);
	/* El orador pedido puede venir escrito distinto que en la lista
	   («Rodney C Brown»): se marca la opción con la misma clave. */
	$clave_actual = '' !== $f['orador'] ? asp_clave_orador( $f['orador'] ) : '';
	?>
	<form class="asp-pred-cab__form" role="search" method="get" action="<?php echo esc_url( (string) get_post_type_archive_link( 'predicacion' ) ); ?>">
		<p class="asp-label asp-label--acento asp-pred-cab__rotulo" id="pred-cab-rotulo"><?php esc_html_e( 'Buscar en el archivo', 'asp' ); ?></p>
		<div class="asp-pred-cab__campos">
			<div class="asp-pred-cab__texto">
				<label class="screen-reader-text" for="pred-buscar"><?php esc_html_e( 'Buscar predicaciones', 'asp' ); ?></label>
				<input class="asp-pred-cab__input" id="pred-buscar" type="search" name="buscar" value="<?php echo esc_attr( $f['buscar'] ); ?>" placeholder="<?php esc_attr_e( 'Título, orador o pasaje', 'asp' ); ?>" autocomplete="off" enterkeyhint="search" aria-describedby="pred-cab-rotulo">
				<button class="asp-btn asp-pred-cab__boton" type="submit"><?php esc_html_e( 'Buscar', 'asp' ); ?></button>
			</div>
			<?php if ( count( $oradores ) > 1 ) : ?>
				<div class="asp-pred-cab__orador">
					<label class="screen-reader-text" for="pred-orador"><?php esc_html_e( 'Orador', 'asp' ); ?></label>
					<select class="asp-pred-cab__select" id="pred-orador" name="orador">
						<option value=""><?php esc_html_e( 'Todos los oradores', 'asp' ); ?></option>
						<?php foreach ( $oradores as $nombre => $n ) : ?>
							<option value="<?php echo esc_attr( (string) $nombre ); ?>"<?php selected( '' !== $clave_actual && asp_clave_orador( (string) $nombre ) === $clave_actual ); ?>><?php echo esc_html( sprintf( '%1$s (%2$d)', $nombre, $n ) ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>
			<?php endif; ?>
		</div>
		<?php foreach ( $ocultos as $nombre => $valor ) : ?>
			<input type="hidden" name="<?php echo esc_attr( $nombre ); ?>" value="<?php echo esc_attr( $valor ); ?>">
		<?php endforeach; ?>
	</form>
	<?php
}

/**
 * Chips de los filtros activos: cada una es el link a la misma búsqueda
 * sin ese parámetro (y desde la página 1).
 *
 * @param array $f Filtros.
 * @return array<int, array{texto:string,tipo:string,url:string}>
 */
function asp_pred_res_chips( array $f ): array {
	$params = asp_pred_cab_params( $f );
	$sin    = static function ( string $clave ) use ( $params ): string {
		$p           = $params;
		$p[ $clave ] = '';
		return asp_predicaciones_url( $p );
	};
	$chips = [];
	if ( '' !== $f['buscar'] ) {
		$chips[] = [ 'tipo' => __( 'Búsqueda', 'asp' ), 'texto' => '«' . $f['buscar'] . '»', 'url' => $sin( 'buscar' ) ];
	}
	if ( $f['conferencia'] ) {
		$anio    = asp_evento_anio( $f['conferencia'] );
		$chips[] = [ 'tipo' => __( 'Conferencia', 'asp' ), 'texto' => get_the_title( $f['conferencia'] ) . ( $anio ? ' ' . $anio : '' ), 'url' => $sin( 'conferencia' ) ];
	}
	if ( '' !== $f['orador'] ) {
		$chips[] = [ 'tipo' => __( 'Orador', 'asp' ), 'texto' => $f['orador'], 'url' => $sin( 'orador' ) ];
	}
	if ( '' !== $f['libro'] ) {
		$chips[] = [ 'tipo' => __( 'Libro', 'asp' ), 'texto' => $f['libro'], 'url' => $sin( 'libro' ) ];
	}
	if ( $f['anio'] ) {
		$chips[] = [ 'tipo' => __( 'Año', 'asp' ), 'texto' => (string) $f['anio'], 'url' => $sin( 'anio' ) ];
	}
	return $chips;
}

/**
 * Ficha de persona del orador filtrado, solo si existe y tiene foto: el
 * aside de resultados no se imprime con silueta ni iniciales.
 *
 * @param string          $orador Nombre pedido.
 * @param WP_Post[]       $items  Predicaciones encontradas.
 * @return WP_Post|null
 */
function asp_pred_res_persona( string $orador, array $items ): ?WP_Post {
	if ( '' === $orador ) {
		return null;
	}
	$clave   = asp_clave_orador( $orador );
	$persona = null;
	/* Primero la persona vinculada a alguna de sus predicaciones. */
	foreach ( $items as $p ) {
		$vinc = asp_predicacion_orador( $p->ID );
		if ( $vinc && asp_clave_orador( $vinc->post_title ) === $clave ) {
			$persona = $vinc;
			break;
		}
	}
	/* Si no, una ficha con el mismo nombre. */
	if ( ! $persona ) {
		foreach ( get_posts( [ 'post_type' => 'persona', 'post_status' => 'publish', 'posts_per_page' => -1, 'no_found_rows' => true ] ) as $p ) {
			if ( asp_clave_orador( $p->post_title ) === $clave ) {
				$persona = $p;
				break;
			}
		}
	}
	return ( $persona && asp_persona_tiene_foto( $persona->ID ) ) ? $persona : null;
}

/**
 * Todo lo que imprime parts/predicaciones/resultados.php.
 *
 * Los resultados se ordenan por conferencia (de la más nueva a la más
 * vieja) y, dentro de cada una, en el orden del programa. Se paginan de a
 * ASP_PREDICACIONES_POR_PAGINA renglones: un grupo partido entre páginas
 * repite su encabezado con «(sigue)».
 *
 * @return array{total:int,pagina:int,paginas:int,chips:array,vacio_texto:string,limpiar:string,solo_conferencia:?array,grupos:array,persona:?WP_Post,sin_orador:bool,inicio:int,paginacion:array,volver:string}
 */
function asp_pred_res_datos(): array {
	$f     = asp_predicaciones_filtros();
	$items = asp_predicaciones_filtradas( $f );

	/* Posición de cada conferencia y de cada sesión en su programa. */
	$confs     = asp_conferencias_con_predicaciones();
	$pos_conf  = [];
	$pos_sesion = [];
	foreach ( $confs as $i => $c ) {
		$pos_conf[ $c['evento']->ID ] = [ 'i' => $i, 'conf' => $c ];
		foreach ( $c['sesiones'] as $j => $s ) {
			$pos_sesion[ $s->ID ] = $j;
		}
	}
	$sin_conf = PHP_INT_MAX;
	$orden    = [];
	foreach ( $items as $k => $p ) {
		$evento      = asp_predicacion_evento( $p->ID );
		$eid         = ( $evento && isset( $pos_conf[ $evento->ID ] ) ) ? $evento->ID : 0;
		$orden[]     = [
			'p'   => $p,
			'eid' => $eid,
			'a'   => $eid ? $pos_conf[ $eid ]['i'] : $sin_conf,
			'b'   => $pos_sesion[ $p->ID ] ?? PHP_INT_MAX,
			'k'   => $k,
		];
	}
	usort( $orden, static fn( array $x, array $y ) => [ $x['a'], $x['b'], $x['k'] ] <=> [ $y['a'], $y['b'], $y['k'] ] );

	$total   = count( $orden );
	$paginas = max( 1, (int) ceil( $total / ASP_PREDICACIONES_POR_PAGINA ) );
	$pagina  = min( $f['pagina'], $paginas );
	$inicio  = ( $pagina - 1 ) * ASP_PREDICACIONES_POR_PAGINA;
	$tramo   = array_slice( $orden, $inicio, ASP_PREDICACIONES_POR_PAGINA );

	/* El primer renglón de cada conferencia en toda la lista, para saber si
	   un grupo empieza en esta página o viene de la anterior. */
	$primero = [];
	foreach ( $orden as $n => $o ) {
		$primero[ $o['eid'] ] ??= $n;
	}

	$grupos = [];
	foreach ( $tramo as $n => $o ) {
		$eid = $o['eid'];
		if ( ! isset( $grupos[ $eid ] ) ) {
			$c              = $eid ? $pos_conf[ $eid ]['conf'] : null;
			$grupos[ $eid ] = [
				'titulo'   => $c ? get_the_title( $c['evento'] ) : __( 'Otras predicaciones', 'asp' ),
				'anio'     => $c ? (int) $c['anio'] : 0,
				'lugar'    => $c ? $c['lugar'] : '',
				'n'        => $c ? (int) $c['n'] : 0,
				'evento'   => $c ? $c['evento']->ID : 0,
				'ficha'    => $c ? (string) get_permalink( $c['evento'] ) : '',
				'flyer'    => $c ? $c['flyer'] : false,
				'sigue'    => $primero[ $eid ] < $inicio + $n,
				'items'    => [],
			];
		}
		$grupos[ $eid ]['items'][] = $o['p'];
	}
	$grupos = array_values( $grupos );

	/* Filtro por una conferencia sola: la conferencia en grande, sesiones
	   numeradas en el orden del programa. */
	$solo_conf = $f['conferencia'] && '' === $f['buscar'] && '' === $f['orador'] && '' === $f['libro'] && ! $f['anio'];
	$solo      = null;
	if ( $solo_conf && 1 === count( $grupos ) && $grupos[0]['evento'] ) {
		$solo = $grupos[0];
	}

	$chips      = asp_pred_res_chips( $f );
	$params     = asp_pred_cab_params( $f );
	$paginacion = [];
	if ( $paginas > 1 ) {
		for ( $i = 1; $i <= $paginas; $i++ ) {
			$paginacion[] = [
				'n'      => $i,
				'url'    => asp_predicaciones_url( $params + [ 'pagina' => $i > 1 ? $i : 0 ] ),
				'actual' => $i === $pagina,
			];
		}
	}

	return [
		'total'            => $total,
		'pagina'           => $pagina,
		'paginas'          => $paginas,
		'inicio'           => $inicio,
		'chips'            => $chips,
		'vacio_texto'      => $total ? '' : asp_pred_res_vacio_texto( $f, count( $chips ) ),
		'limpiar'          => asp_predicaciones_url(),
		'volver'           => asp_predicaciones_url(),
		'solo_conferencia' => $solo,
		'grupos'           => $grupos,
		'persona'          => asp_pred_res_persona( $f['orador'], $items ),
		'sin_orador'       => '' !== $f['orador'],
		'paginacion'       => $paginacion,
	];
}

/**
 * Línea de datos de un grupo: «2025 · Buenos Aires, Argentina».
 *
 * @param array $g Grupo de asp_pred_res_datos().
 * @return string
 */
function asp_pred_res_grupo_meta( array $g ): string {
	return implode( ' · ', array_filter( [ $g['anio'] ? (string) $g['anio'] : '', $g['lugar'] ] ) );
}

/**
 * Mensaje sin resultados. Con la búsqueda de texto como único filtro nombra
 * lo buscado; con otro filtro solo, «ese filtro»; con dos o más, «esa
 * combinación».
 *
 * @param array $f        Filtros.
 * @param int   $cantidad Cantidad de filtros activos.
 * @return string
 */
function asp_pred_res_vacio_texto( array $f, int $cantidad ): string {
	if ( $cantidad > 1 ) {
		return __( 'No encontramos predicaciones con esa combinación. Probá sacando un filtro, o buscá por el apellido del orador o una palabra del título.', 'asp' );
	}
	if ( '' !== $f['buscar'] ) {
		/* translators: %s: texto buscado */
		return sprintf( __( 'No encontramos predicaciones con «%s».', 'asp' ), $f['buscar'] ) . ' ' . __( 'Probá con el apellido del orador o una palabra del título.', 'asp' );
	}
	return __( 'No encontramos predicaciones con ese filtro. Probá con otro, o elegí una conferencia o un orador de las listas de abajo.', 'asp' );
}

/* ------------------------------------------------------------------------
   Lo último que se predicó
   --------------------------------------------------------------------- */

/* Hasta este número de sesiones se muestran todas; con más, se muestran
   ASP_PRED_ULTIMA_MUESTRA y un enlace a la lista completa (decisión del
   director, 3-12-2026). */
const ASP_PRED_ULTIMA_TOPE    = 10;
const ASP_PRED_ULTIMA_MUESTRA = 8;

/* En el teléfono (menos de 1024) se ven solo las primeras sesiones y un
   enlace a la lista completa, para que el índice no quede a 1.300 px.
   Se imprimen todas y el CSS oculta el resto: el número tiene que coincidir
   con el li:nth-child(n+5) de assets/css/secciones/pred-ultima.css. */
const ASP_PRED_ULTIMA_MOVIL = 4;

/* Desde cuántas sesiones visibles la lista se parte en dos columnas en
   pantallas anchas, para que la banda no se vuelva un paredón. */
const ASP_PRED_ULTIMA_DOS_COLUMNAS = 7;

/**
 * Datos de la sección, o null si no hay ninguna conferencia con
 * predicaciones (entonces la sección no se imprime).
 *
 * @param array|null $conferencia Un elemento de asp_conferencias_con_predicaciones();
 *                                por omisión, el primero (el más reciente).
 * @return array{evento_id:int,titulo:string,datos:string,flyer:bool,apaisado:bool,sesiones:WP_Post[],total:int,recortada:bool,recortada_movil:bool,dos:bool,url_sesiones:string,url_evento:string,ver_todas:string}|null
 */
function asp_pred_ultima_datos( ?array $conferencia = null ): ?array {
	if ( null === $conferencia ) {
		$conferencia = asp_conferencias_con_predicaciones()[0] ?? null;
	}
	if ( ! $conferencia || empty( $conferencia['sesiones'] ) ) {
		return null;
	}

	$evento    = $conferencia['evento'];
	$total     = (int) $conferencia['n'];
	$recortada = $total > ASP_PRED_ULTIMA_TOPE;
	$sesiones  = $recortada ? array_slice( $conferencia['sesiones'], 0, ASP_PRED_ULTIMA_MUESTRA ) : $conferencia['sesiones'];

	/* Orientación del flyer: el apaisado se deja más ancho en el teléfono
	   para que no quede como una tira, y el vertical se frena en el alto. */
	$apaisado = false;
	if ( $conferencia['flyer'] ) {
		$meta     = wp_get_attachment_metadata( absint( get_post_meta( $evento->ID, 'evento_flyer', true ) ) );
		$apaisado = is_array( $meta ) && ! empty( $meta['width'] ) && ! empty( $meta['height'] ) && $meta['width'] > $meta['height'];
	}

	return [
		'evento_id'    => $evento->ID,
		'titulo'       => get_the_title( $evento ),
		'datos'        => implode( ' · ', array_filter( [ (string) $conferencia['lugar'], $conferencia['anio'] ? (string) $conferencia['anio'] : '' ] ) ),
		'flyer'        => (bool) $conferencia['flyer'],
		'apaisado'     => $apaisado,
		'sesiones'     => $sesiones,
		'total'        => $total,
		'recortada'    => $recortada,
		'recortada_movil' => count( $sesiones ) > ASP_PRED_ULTIMA_MOVIL,
		'dos'          => count( $sesiones ) >= ASP_PRED_ULTIMA_DOS_COLUMNAS,
		'url_sesiones' => (string) $conferencia['url'],
		'url_evento'   => (string) get_permalink( $evento ),
		/* translators: %d: cantidad de sesiones de la conferencia */
		'ver_todas'    => sprintf( __( 'Ver las %d sesiones', 'asp' ), $total ),
	];
}

/* ------------------------------------------------------------------------
   Índice por conferencia
   --------------------------------------------------------------------- */

/** A partir de cuántas sesiones la lista abierta se parte en dos columnas (1024+). */
const ASP_PIND_DOS_COLUMNAS_DESDE = 7;

/**
 * Datos del índice, agrupados por año (del más nuevo al más viejo).
 *
 * Cada grupo: anio (int), ancla ('anio-AAAA'), conferencias. Cada
 * conferencia: id (ancla del <details>), evento_id, titulo, n_texto
 * («9 sesiones»), oradores (resumen, puede venir vacío), lugar (puede venir
 * vacío), mini (<img> del flyer o ''), unica (id de la predicación si es la única sesión,
 * 0 si no), sesiones (ids en orden de programa), dos_columnas (bool),
 * ficha (enlace a la ficha del evento) y filtrada (enlace a la búsqueda
 * por esa conferencia).
 *
 * @return array<int, array{anio:int,ancla:string,conferencias:array<int,array>}>
 */
function asp_pind_datos(): array {
	static $salida = null;
	if ( null !== $salida ) {
		return $salida;
	}
	$salida = [];

	foreach ( asp_conferencias_por_anio() as $anio => $conferencias ) {
		$anio  = (int) $anio;
		/* Un evento sin fecha (no debería pasar: la fecha es obligatoria) queda
		   en un grupo sin capitular y fuera de la tira de años. */
		$grupo = [
			'anio'         => $anio,
			'ancla'        => $anio ? 'anio-' . $anio : '',
			'conferencias' => [],
		];

		foreach ( $conferencias as $c ) {
			$evento = $c['evento'];
			$n      = (int) $c['n'];
			$ids    = array_map( static fn( $p ) => (int) $p->ID, $c['sesiones'] );

			$grupo['conferencias'][] = [
				'id'           => (string) $c['ancla'],
				'evento_id'    => (int) $evento->ID,
				'titulo'       => get_the_title( $evento ),
				/* translators: %d: cantidad de sesiones (predicaciones) de una conferencia */
				'n_texto'      => sprintf( _n( '%d sesión', '%d sesiones', $n, 'asp' ), $n ),
				'oradores'     => asp_oradores_resumen( $c['oradores'], 2 ),
				'lugar'        => (string) $c['lugar'],
				'mini'         => $c['flyer'] ? asp_pind_miniatura( (int) $evento->ID ) : '',
				'unica'        => 1 === $n ? $ids[0] : 0,
				'sesiones'     => $ids,
				'dos_columnas' => $n >= ASP_PIND_DOS_COLUMNAS_DESDE,
				'ficha'        => (string) get_permalink( $evento ),
				'filtrada'     => (string) $c['url'],
			];
		}

		$salida[] = $grupo;
	}

	return $salida;
}

/**
 * Los años que van en la tira de anclas: solo los que tienen conferencias.
 * Con un solo año la tira no ayuda a navegar y no se imprime.
 *
 * @return int[]
 */
function asp_pind_anios(): array {
	$anios = array_values( array_filter( wp_list_pluck( asp_pind_datos(), 'anio' ) ) );
	return count( $anios ) > 1 ? $anios : [];
}

/**
 * Miniatura del flyer para la fila del índice: solo el <img> (va dentro de
 * un <summary> o de un <a>, que no admiten <div>). Entera, nunca recortada:
 * el CSS la contiene sobre la banda cuadrada. alt vacío porque el título de la
 * conferencia está al lado, dentro del mismo control.
 *
 * @param int $evento_id Evento.
 * @return string HTML del <img> o '' si no hay flyer.
 */
function asp_pind_miniatura( int $evento_id ): string {
	$flyer = absint( get_post_meta( $evento_id, 'evento_flyer', true ) );
	if ( ! $flyer ) {
		return '';
	}
	return (string) wp_get_attachment_image(
		$flyer,
		'asp-flyer-card',
		false,
		[
			'alt'     => '',
			'class'   => 'asp-pind__mini-img',
			'loading' => 'lazy',
			'sizes'   => '(min-width: 1024px) 80px, 64px',
		]
	);
}

/* ------------------------------------------------------------------------
   Por orador
   --------------------------------------------------------------------- */

/* Desde cuántas predicaciones un orador va en el grupo de renglones. */
const ASP_PRED_ORADORES_DESTACADO = 4;

/* Con menos oradores que esto, el select de la cabecera alcanza y la
   sección no se imprime. */
const ASP_PRED_ORADORES_MINIMO = 6;

/**
 * Mapa clave de orador → ficha de persona.
 *
 * Primero las predicaciones que tienen la persona cargada en el campo
 * «Orador»; después, para los que no, una ficha de persona publicada cuyo
 * nombre dé la misma clave (une «Jonathan Bertín» con «Jonathan Bertin»).
 *
 * @return array<string,int> Clave de asp_clave_orador() → ID de persona.
 */
function asp_pred_oradores_personas(): array {
	static $mapa = null;
	if ( null !== $mapa ) {
		return $mapa;
	}
	$mapa   = [];
	$indice = asp_predicaciones_indice();
	foreach ( asp_predicaciones() as $p ) {
		$nombre = $indice[ $p->ID ]['orador'] ?? '';
		if ( '' === $nombre ) {
			continue;
		}
		$clave = asp_clave_orador( $nombre );
		if ( '' === $clave || isset( $mapa[ $clave ] ) ) {
			continue;
		}
		$persona = asp_predicacion_orador( $p->ID );
		if ( $persona ) {
			$mapa[ $clave ] = $persona->ID;
		}
	}

	$personas = get_posts(
		[
			'post_type'      => 'persona',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'no_found_rows'  => true,
			'fields'         => 'ids',
		]
	);
	foreach ( $personas as $persona_id ) {
		$clave = asp_clave_orador( (string) get_the_title( $persona_id ) );
		if ( '' !== $clave && ! isset( $mapa[ $clave ] ) ) {
			$mapa[ $clave ] = (int) $persona_id;
		}
	}
	return $mapa;
}

/**
 * Datos de la sección, listos para imprimir. Vacío si no hay que mostrarla.
 *
 * @return array{total:int,destacados:array<int,array{nombre:string,n:int,url:string,persona:int,foto:bool}>,resto:array<int,array{nombre:string,n:int,url:string}>,con_fotos:bool}|array{}
 */
function asp_pred_oradores(): array {
	$oradores = asp_predicaciones_opciones()['oradores'] ?? [];
	if ( count( $oradores ) < ASP_PRED_ORADORES_MINIMO ) {
		return [];
	}

	$personas   = asp_pred_oradores_personas();
	$destacados = [];
	$resto      = [];
	$con_fotos  = true;
	$orden      = 0;

	/* Las opciones vienen por nombre: el resto queda en orden alfabético,
	   como un índice. */
	foreach ( $oradores as $nombre => $n ) {
		$nombre = (string) $nombre;
		$item   = [
			'nombre' => $nombre,
			'n'      => (int) $n,
			'url'    => asp_predicaciones_url( [ 'orador' => $nombre ] ),
			'orden'  => $orden++,
		];
		if ( $item['n'] >= ASP_PRED_ORADORES_DESTACADO ) {
			$persona         = $personas[ asp_clave_orador( $nombre ) ] ?? 0;
			$item['persona'] = $persona;
			$item['foto']    = asp_persona_tiene_foto( $persona );
			$con_fotos       = $con_fotos && $item['foto'];
			$destacados[]    = $item;
		} else {
			$resto[] = $item;
		}
	}

	/* Los destacados, de más a menos; a igual cantidad, por nombre. */
	usort( $destacados, static fn( array $a, array $b ): int => [ $b['n'], $a['orden'] ] <=> [ $a['n'], $b['orden'] ] );

	return [
		'total'      => count( $oradores ),
		'destacados' => $destacados,
		'resto'      => $resto,
		'con_fotos'  => $destacados && $con_fotos,
	];
}

/**
 * «10 predicaciones», «1 predicación».
 *
 * @param int $n Cantidad.
 * @return string
 */
function asp_pred_oradores_cantidad( int $n ): string {
	/* translators: %s: cantidad de predicaciones. */
	return sprintf( _n( '%s predicación', '%s predicaciones', $n, 'asp' ), number_format_i18n( $n ) );
}
