<?php
/**
 * Ante Su Palabra — punto de entrada del tema.
 *
 * Este archivo únicamente carga los módulos de inc/. Toda la lógica
 * vive ahí, un archivo por responsabilidad (ver docs/plantillas.md).
 *
 * @package asp
 */

defined( 'ABSPATH' ) || exit;

$asp_modulos = [
	'setup',
	'assets',
	'cpt',
	'taxonomias',
	'meta-campos',
	'evento-estado',
	'evento-queries',
	'evento-agenda',
	'evento-compartir',
	'eventos-listado',
	'ficha-evento',
	'predicaciones',
	'predicaciones-filtros',
	'pagina-predicaciones',
	'pagina-articulos',
	'afirmaciones',
	'nosotros',
	'template-tags',
	'articulo',
	'recursos',
	'customizer',
	'inicio',
	'aliados',
	'contacto',
	'suscripcion',
	'correo',
	'redirects',
	'seo',
	'analytics',
	'meta-pixel',
	'busqueda',
	'logos',
	'guia',
	'meta-helpers',
	'meta-evento',
	'evento-predicaciones',
	'meta-otros',
	'evento-validacion',
	'admin-rol',
	'admin-ui',
	'admin-duplicar',
	'admin-ayuda',
];
foreach ( $asp_modulos as $asp_modulo ) {
	require_once get_template_directory() . '/inc/' . $asp_modulo . '.php';
}
unset( $asp_modulos, $asp_modulo );
