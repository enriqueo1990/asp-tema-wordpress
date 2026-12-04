<?php
/**
 * Suscripción por mail a Kit (29-10-2026): el formulario propio que va en
 * el pie de todo el sitio, bajo «Próximos eventos» en el inicio y en
 * /suscribite/ (templates/page-suscribite.php). Ver
 * parts/suscripcion.php y el bloque «Suscripción» de assets/js/app.js.
 *
 * No usa el script de Kit: el formulario manda directo al endpoint del
 * formulario publicado allá. Sin JavaScript es un POST común y Kit muestra
 * su propia página de confirmación.
 *
 * @package asp
 */

defined( 'ABSPATH' ) || exit;

/** Formulario «Enterate de los próximos eventos» en Kit. */
const ASP_SUSCRIPCION_ENDPOINT = 'https://app.kit.com/forms/10117047/subscriptions';

/**
 * Prefijo único para los id de cada formulario: en el inicio hay dos en la
 * misma página (agenda y pie) y los label necesitan id distintos.
 *
 * @return string
 */
function asp_suscripcion_id(): string {
	static $n = 0;
	++$n;
	return 'suscripcion-' . $n;
}

/** Plantilla de /suscribite/, la página para compartir en redes (30-10-2026). */
const ASP_PLANTILLA_SUSCRIBITE = 'templates/page-suscribite.php';

/**
 * Si el pie lleva la caja: no en /suscribite/, que ya es el formulario, ni
 * en el inicio cuando «Próximos eventos» ya la mostró (4-12-2026: eran dos
 * cajas iguales en el mismo recorrido). Sin próximos eventos, el inicio no
 * tiene esa sección y la caja del pie vuelve.
 *
 * @return bool
 */
function asp_suscripcion_en_pie(): bool {
	if ( is_page_template( ASP_PLANTILLA_SUSCRIBITE ) ) {
		return false;
	}
	if ( is_front_page() && ! empty( asp_inicio_proximos( 1 ) ) ) {
		return false;
	}
	return true;
}
