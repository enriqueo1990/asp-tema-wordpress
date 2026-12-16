<?php
/**
 * Píxel de Meta (Facebook e Instagram) para medir los anuncios de eventos.
 *
 * El ID se toma, en este orden, de la constante ASP_META_PIXEL_ID
 * (wp-config.php), de la variable de entorno ASP_META_PIXEL_ID, de
 * Personalizar → Ante Su Palabra o, si ninguno está cargado, del píxel
 * «Ante Su Palabra Web» del portafolio de Meta (ASP_META_PIXEL_PREDETERMINADO).
 * El ID no es secreto: Meta lo hace público en el HTML de cada página.
 *
 * Qué se manda: PageView en cada página e InitiateCheckout al hacer clic en
 * un enlace a Entrada27 (o en el botón de inscripción de la ficha de
 * Encarga). Ningún dato personal: ni correo, ni nombre, ni teléfono, y el
 * emparejamiento avanzado automático queda apagado.
 *
 * @package asp
 */

defined( 'ABSPATH' ) || exit;

/** Píxel «Ante Su Palabra Web», creado el 16-12-2026 en el portafolio de ASP. */
const ASP_META_PIXEL_PREDETERMINADO = '1319456683700372';

/**
 * El ID del píxel es numérico (15 o 16 dígitos). Se acepta también el
 * fragmento de código que da Meta y se extrae el ID de ahí.
 *
 * @param mixed $valor Lo que se pegó en el campo.
 * @return string
 */
function asp_sanitizar_meta_pixel_id( $valor ): string {
	$valor = is_scalar( $valor ) ? (string) $valor : '';
	if ( preg_match( '/\b(\d{10,20})\b/', $valor, $m ) ) {
		return $m[1];
	}
	return '';
}

/**
 * ID del píxel de Meta, o cadena vacía.
 *
 * @return string
 */
function asp_meta_pixel_id(): string {
	if ( defined( 'ASP_META_PIXEL_ID' ) ) {
		return asp_sanitizar_meta_pixel_id( constant( 'ASP_META_PIXEL_ID' ) );
	}
	$entorno = getenv( 'ASP_META_PIXEL_ID' );
	if ( false !== $entorno && '' !== $entorno ) {
		return asp_sanitizar_meta_pixel_id( $entorno );
	}
	$cargado = asp_sanitizar_meta_pixel_id( get_theme_mod( 'asp_meta_pixel_id', '' ) );
	if ( '' !== $cargado ) {
		return $cargado;
	}
	// Las pruebas en local no cuentan como visitas. Se excluye por nombre y no
	// se exige 'production': el sitio en vivo no declara su entorno.
	return in_array( wp_get_environment_type(), [ 'local', 'development' ], true ) ? '' : ASP_META_PIXEL_PREDETERMINADO;
}

/**
 * Si el píxel se imprime en esta vista.
 *
 * @return bool
 */
function asp_meta_pixel_activo(): bool {
	return '' !== asp_meta_pixel_id() && ! is_customize_preview() && ! is_admin();
}

/**
 * Nombre con que se reporta la inscripción a un evento. Encarga se reporta
 * con la edición en curso, como la cargan los anuncios.
 *
 * @param int $post_id ID del evento.
 * @return string
 */
function asp_meta_pixel_nombre_evento( int $post_id ): string {
	if ( 'encarga' === get_post_field( 'post_name', $post_id ) ) {
		return 'Encarga 2027';
	}
	return get_the_title( $post_id );
}

/**
 * Configuración que lee assets/js/meta-pixel.js.
 *
 * - dominios: enlaces que siempre cuentan como inicio de inscripción.
 * - eventos: URL de inscripción de cada próximo evento con su nombre, para
 *   que un clic a Entrada27 de otro evento no se cuente como Encarga.
 * - registro: en la ficha de Encarga, su botón de inscripción, vaya a donde
 *   vaya (hoy Entrada27; mañana quizás otra plataforma).
 * - nombre: el que se usa si el enlace no coincide con ningún evento.
 *
 * @return array{dominios: string[], eventos: array<int, array{url: string, nombre: string}>, registro: string, nombre: string}
 */
function asp_meta_pixel_config(): array {
	$eventos = [];
	foreach ( asp_eventos_proximos()->posts as $evento ) {
		$url = asp_evento_url_registro( $evento->ID );
		if ( '' !== $url ) {
			$eventos[] = [
				'url'    => $url,
				'nombre' => asp_meta_pixel_nombre_evento( $evento->ID ),
			];
		}
	}

	$registro = '';
	if ( is_singular( 'evento' ) && 'encarga' === get_post_field( 'post_name', get_queried_object_id() ) ) {
		$registro = asp_evento_url_registro( get_queried_object_id() );
	}

	return apply_filters(
		'asp_meta_pixel_config',
		[
			'dominios' => [ 'entrada27.com.ar' ],
			'eventos'  => $eventos,
			'registro' => $registro,
			'nombre'   => 'Encarga 2027',
		]
	);
}

/**
 * Código base oficial de Meta en el <head>: carga fbevents.js, inicia el
 * píxel y manda PageView.
 *
 * @return void
 */
function asp_meta_pixel_head(): void {
	if ( ! asp_meta_pixel_activo() ) {
		return;
	}
	$id = asp_meta_pixel_id();
	?>
<!-- Meta Pixel Code -->
<script>
!function(f,b,e,v,n,t,s)
{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};
if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];
s.parentNode.insertBefore(t,s)}(window, document,'script',
'https://connect.facebook.net/en_US/fbevents.js');
fbq('set', 'autoConfig', false, <?php echo wp_json_encode( $id ); ?>);
fbq('init', <?php echo wp_json_encode( $id ); ?>);
fbq('track', 'PageView');
</script>
<!-- End Meta Pixel Code -->
	<?php
}
add_action( 'wp_head', 'asp_meta_pixel_head', 2 );

/**
 * La parte <noscript> del código oficial va al abrir el <body>: dentro del
 * <head> una imagen no es HTML válido.
 *
 * @return void
 */
function asp_meta_pixel_noscript(): void {
	if ( ! asp_meta_pixel_activo() ) {
		return;
	}
	$src = add_query_arg(
		[
			'id'       => asp_meta_pixel_id(),
			'ev'       => 'PageView',
			'noscript' => 1,
		],
		'https://www.facebook.com/tr'
	);
	printf(
		'<noscript><img height="1" width="1" style="display:none" alt="" src="%s"></noscript>' . "\n",
		esc_url( $src )
	);
}
add_action( 'wp_body_open', 'asp_meta_pixel_noscript', 1 );

/**
 * Script de clics a la inscripción y de UTM en los enlaces a Entrada27.
 *
 * @return void
 */
function asp_meta_pixel_script(): void {
	if ( ! asp_meta_pixel_activo() ) {
		return;
	}
	wp_enqueue_script(
		'asp-meta-pixel',
		asp_asset_url( 'assets/js/meta-pixel.js' ),
		[],
		asp_asset_version( 'assets/js/meta-pixel.js' ),
		[ 'strategy' => 'defer', 'in_footer' => true ]
	);
	wp_add_inline_script(
		'asp-meta-pixel',
		'window.aspMetaPixel = ' . wp_json_encode( asp_meta_pixel_config() ) . ';',
		'before'
	);
}
add_action( 'wp_enqueue_scripts', 'asp_meta_pixel_script' );
