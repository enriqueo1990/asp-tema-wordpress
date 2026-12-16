/* Ante Su Palabra — píxel de Meta: clic a la inscripción y UTM.
   Solo se carga si hay un ID de píxel cargado (inc/meta-pixel.php).
   No manda datos personales: solo el nombre del evento.
   El sitio no navega del lado del cliente: cada página carga entera y el
   código base del <head> manda su PageView. */

(function () {
	'use strict';

	var config = window.aspMetaPixel || {};
	var dominios = config.dominios || [];
	var CLAVE = 'asp_utm';

	/* Mismo destino sin mirar la consulta (los UTM agregados) ni www. */
	function mismoDestino(enlace, url) {
		try {
			var base = new URL(url, location.href);
			var host = function (h) { return h.toLowerCase().replace(/^www\./, ''); };
			var ruta = function (r) { return r.replace(/\/+$/, ''); };
			return host(enlace.hostname) === host(base.hostname) && ruta(enlace.pathname) === ruta(base.pathname);
		} catch (e) {
			return false;
		}
	}

	function esInscripcion(enlace) {
		var host = enlace.hostname.toLowerCase();
		var aEntrada = dominios.some(function (d) {
			return host === d || host.slice(-(d.length + 1)) === '.' + d;
		});
		/* En la ficha de Encarga cuenta su botón de inscripción, vaya a donde vaya. */
		return aEntrada || (!!config.registro && mismoDestino(enlace, config.registro));
	}

	function nombreDe(enlace) {
		var eventos = config.eventos || [];
		for (var i = 0; i < eventos.length; i++) {
			if (mismoDestino(enlace, eventos[i].url)) {
				return eventos[i].nombre;
			}
		}
		return config.nombre;
	}

	/* ---- UTM de la visita: se guardan para que sigan al navegar por el sitio ---- */
	var utm = {};
	try {
		utm = JSON.parse(sessionStorage.getItem(CLAVE) || '{}') || {};
	} catch (e) {
		utm = {};
	}
	var nuevos = {};
	new URLSearchParams(location.search).forEach(function (valor, clave) {
		if (/^utm_[a-z0-9_]+$/i.test(clave) && valor) {
			nuevos[clave.toLowerCase()] = valor;
		}
	});
	if (Object.keys(nuevos).length) {
		utm = nuevos; /* Una campaña nueva reemplaza a la anterior entera. */
		try {
			sessionStorage.setItem(CLAVE, JSON.stringify(utm));
		} catch (e) { /* Sin almacenamiento: vale solo para esta página. */ }
	}

	function agregarUtm(enlace) {
		var claves = Object.keys(utm);
		if (!claves.length) {
			return;
		}
		var url = new URL(enlace.href);
		var cambio = false;
		claves.forEach(function (clave) {
			if (!url.searchParams.has(clave)) { /* Nunca pisar lo que el enlace ya trae. */
				url.searchParams.set(clave, utm[clave]);
				cambio = true;
			}
		});
		if (cambio) {
			enlace.href = url.toString();
		}
	}

	document.querySelectorAll('a[href]').forEach(function (enlace) {
		if (/^https?:$/.test(enlace.protocol) && esInscripcion(enlace)) {
			agregarUtm(enlace);
		}
	});

	/* ---- InitiateCheckout al hacer clic, antes de salir ---- */
	document.addEventListener('click', function (evento) {
		var enlace = evento.target.closest && evento.target.closest('a[href]');
		if (!enlace || !/^https?:$/.test(enlace.protocol) || !esInscripcion(enlace)) {
			return;
		}
		agregarUtm(enlace); /* Por si el enlace apareció después de cargar la página. */
		if (typeof window.fbq !== 'function') {
			return;
		}
		window.fbq('track', 'InitiateCheckout', { content_name: nombreDe(enlace) });

		/* En otra pestaña la página sigue viva y el envío termina solo. En la
		   misma pestaña, se demora la salida un instante para que llegue. */
		var mismaPestana = (!enlace.target || enlace.target === '_self') &&
			!evento.defaultPrevented && evento.button === 0 &&
			!evento.metaKey && !evento.ctrlKey && !evento.shiftKey && !evento.altKey;
		if (mismaPestana) {
			evento.preventDefault();
			var destino = enlace.href;
			setTimeout(function () {
				location.href = destino;
			}, 300);
		}
	}, true);
})();
