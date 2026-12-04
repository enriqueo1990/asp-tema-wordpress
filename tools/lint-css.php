<?php
/**
 * Busca valores de diseño escritos a mano fuera de assets/css/tokens.css.
 *
 * Regla de CLAUDE.md: ningún color, tipografía o espaciado hardcodeado fuera
 * de tokens.css. Este script es el par de tools/contraste.php: contraste
 * verifica que los colores pasen AA; este, que no haya colores ni medidas
 * sueltas que se escapen de los tokens.
 *
 * Marca, fuera de comentarios y de @media:
 *   - colores: #hex, rgb(), rgba(), hsl(), hsla() y nombres comunes
 *   - medidas en px, rem y em distintas de 0 (en px se tolera 1px: filetes)
 *   - font-family sin var()
 *   - font-weight numérico
 * No marca: valores dentro de var(), calc() que solo combina var(),
 * porcentajes, vh/vw/ch/fr, unidades sin dimensión (line-height 1, z-index…).
 *
 * Excepción explícita: un comentario  lint-ok: <motivo>  en la misma línea.
 * admin.css se revisa aparte (--admin) porque el panel hereda los estilos de WordPress.
 *
 * Uso: php tools/lint-css.php [--admin]   (no necesita WordPress)
 * Sale con 1 si encuentra algo.
 */

declare(strict_types=1);

$dir      = dirname( __DIR__ ) . '/wp-content/themes/asp/assets/css';
$conAdmin = in_array( '--admin', $argv, true );
$archivos = array_filter(
	glob( $dir . '/*.css' ) ?: [],
	static fn( string $f ): bool => ! in_array( basename( $f ), [ 'tokens.css', 'fuentes.css' ], true )
		&& ( $conAdmin || basename( $f ) !== 'admin.css' )
);

$colores = '/#[0-9a-fA-F]{3,8}\b|\b(?:rgba?|hsla?)\(|\b(?:white|black|red|blue|green|gray|grey|purple|orange|yellow)\b/';
$medidas = '/(?<![\w.-])(-?\d*\.?\d+)(px|rem|em)\b/';
$total   = 0;

foreach ( $archivos as $archivo ) {
	$css = (string) file_get_contents( $archivo );
	// Vaciar comentarios conservando los saltos de línea, para que los números de línea sigan valiendo.
	$css = (string) preg_replace_callback(
		'#/\*.*?\*/#s',
		static fn( array $m ): string => str_contains( $m[0], 'lint-ok:' ) ? ' __LINTOK__ ' . str_repeat( "\n", substr_count( $m[0], "\n" ) ) : str_repeat( "\n", substr_count( $m[0], "\n" ) ),
		$css
	);

	foreach ( explode( "\n", $css ) as $i => $linea ) {
		$t = trim( $linea );
		if ( $t === '' || str_contains( $t, '__LINTOK__' ) || str_starts_with( $t, '@media' ) || str_starts_with( $t, '@container' ) ) {
			continue;
		}
		if ( ! str_contains( $t, ':' ) || str_ends_with( $t, '{' ) || str_ends_with( $t, ',' ) ) {
			continue; // selectores
		}
		[ $prop, $valor ] = array_map( 'trim', explode( ':', $t, 2 ) );
		$problemas = [];

		if ( preg_match( $colores, $valor ) ) {
			$problemas[] = 'color suelto';
		}
		if ( preg_match_all( $medidas, $valor, $m, PREG_SET_ORDER ) ) {
			foreach ( $m as $x ) {
				$n = (float) $x[1];
				if ( $n == 0.0 || ( $x[2] === 'px' && abs( $n ) === 1.0 ) ) {
					continue;
				}
				$problemas[] = 'medida suelta ' . $x[0];
			}
		}
		if ( $prop === 'font-family' && ! str_contains( $valor, 'var(' ) && ! in_array( rtrim( $valor, ';' ), [ 'inherit', 'initial', 'unset' ], true ) ) {
			$problemas[] = 'font-family sin token';
		}
		if ( $prop === 'font-weight' && preg_match( '/^\d{3}/', $valor ) ) {
			$problemas[] = 'font-weight sin token';
		}

		if ( $problemas ) {
			$total++;
			printf( "%s:%d  %s  →  %s\n", basename( $archivo ), $i + 1, implode( ', ', array_unique( $problemas ) ), $t );
		}
	}
}

if ( $total === 0 ) {
	echo "Sin valores sueltos fuera de tokens.css.\n";
	exit( 0 );
}
printf( "\n%d línea(s) con valores fuera de tokens. Movelos a tokens.css o justificá con /* lint-ok: motivo */.\n", $total );
exit( 1 );
