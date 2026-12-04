/* Ante Su Palabra — JavaScript mínimo, sin dependencias.
   Cabecera: menú móvil a pantalla completa y estado "scrolled".
   Los desplegables de bio usan <details> nativo. */

/* ---- Menú de compartir del sistema (ficha de evento): solo donde existe ---- */
(function () {
	'use strict';

	if (!navigator.share) {
		return;
	}
	document.querySelectorAll('[data-asp-compartir]').forEach(function (boton) {
		boton.hidden = false;
		boton.addEventListener('click', function () {
			navigator.share({
				title: boton.getAttribute('data-titulo'),
				text: boton.getAttribute('data-texto'),
				url: boton.getAttribute('data-url')
			}).catch(function () {
				/* Cancelado por quien comparte: no hay nada que avisar. */
			});
		});
	});
})();

/* ---- Copiar enlace (artículo y evento): sin portapapeles el botón no aparece ---- */
(function () {
	'use strict';

	if (!navigator.clipboard) {
		return;
	}
	document.querySelectorAll('[data-asp-copiar]').forEach(function (boton) {
		var original = boton.textContent;
		boton.hidden = false;
		boton.addEventListener('click', function () {
			navigator.clipboard.writeText(boton.getAttribute('data-asp-copiar')).then(function () {
				boton.textContent = boton.getAttribute('data-asp-copiado');
				window.setTimeout(function () {
					boton.textContent = original;
				}, 2400);
			});
		});
	});
})();

(function () {
	'use strict';

	var header = document.querySelector('[data-asp-header]');
	var toggle = document.querySelector('[data-asp-toggle]');
	var nav = document.getElementById('asp-nav');
	if (!header || !toggle || !nav) {
		return;
	}

	/* ---- Menú móvil ---- */
	/* Con el menú abierto, lo que queda tapado se vuelve inerte: el Tab y
	   los lectores de pantalla no lo recorren. */
	var fondo = [document.getElementById('contenido'), document.querySelector('.asp-footer')].filter(Boolean);

	function setOpen(open) {
		nav.classList.toggle('is-open', open);
		header.classList.toggle('is-menu-open', open);
		document.documentElement.classList.toggle('asp-menu-abierto', open);
		toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		fondo.forEach(function (el) {
			el.inert = open;
		});
		if (open) {
			var primero = nav.querySelector('a');
			if (primero) {
				primero.focus();
			}
		}
	}

	toggle.addEventListener('click', function () {
		setOpen(toggle.getAttribute('aria-expanded') !== 'true');
	});

	document.addEventListener('keydown', function (event) {
		if (event.key === 'Escape' && nav.classList.contains('is-open')) {
			setOpen(false);
			toggle.focus();
		}
	});

	nav.addEventListener('click', function (event) {
		if (event.target.closest('a')) {
			setOpen(false);
		}
	});

	var mq = window.matchMedia('(min-width: 1024px)');
	mq.addEventListener('change', function (e) {
		if (e.matches) {
			setOpen(false);
		}
	});

	/* ---- Estado scrolled ---- */
	var umbral = 24;
	var pendiente = false;
	function actualizar() {
		pendiente = false;
		header.classList.toggle('is-scrolled', window.scrollY > umbral);
	}
	window.addEventListener('scroll', function () {
		if (!pendiente) {
			pendiente = true;
			window.requestAnimationFrame(actualizar);
		}
	}, { passive: true });
	actualizar();
})();

/* ---- Índices de años: abrir el año plegado al que se salta ---- */
(function () {
	'use strict';

	function abrir() {
		var id = window.location.hash.slice(1);
		if (!id) {
			return;
		}
		var el = document.getElementById(id);
		if (!el) {
			return;
		}
		var plegable = el.matches('details') ? el : el.querySelector('details');
		if (plegable && !plegable.open) {
			plegable.open = true;
			el.scrollIntoView();
		}
	}

	window.addEventListener('hashchange', abrir);
	abrir();
})();


/* ---- Afirmaciones y Negaciones (Nosotros) ---- */
/* Los «Negamos» son <details>: plegados en el teléfono, abiertos en
   escritorio (van al lado de «Afirmamos») y al imprimir. El botón abre o
   pliega todos. El índice marca el artículo que se está leyendo. Sin
   JavaScript, cada uno se abre a mano y el índice igual funciona. */
(function () {
	'use strict';

	var niegas = document.querySelectorAll('[data-asp-af-niega]');
	if (!niegas.length) {
		return;
	}
	var todo = document.querySelector('[data-asp-af-todo]');
	var ancho = window.matchMedia('(min-width: 1024px)');

	function abrir(abiertos) {
		niegas.forEach(function (d) {
			d.open = abiertos;
		});
		if (todo) {
			todo.textContent = todo.getAttribute(abiertos ? 'data-plegar' : 'data-abrir');
			todo.setAttribute('data-abiertos', abiertos ? '1' : '');
		}
	}

	if (todo) {
		todo.hidden = false;
		todo.addEventListener('click', function () {
			abrir(!todo.getAttribute('data-abiertos'));
		});
	}
	if (ancho.matches) {
		abrir(true);
	}
	ancho.addEventListener('change', function (e) {
		abrir(e.matches);
	});
	window.addEventListener('beforeprint', function () {
		abrir(true);
		document.querySelectorAll('.asp-af__intro').forEach(function (d) {
			d.open = true;
		});
	});

	var indice = document.querySelector('[data-asp-af-indice]');
	if (!indice || !('IntersectionObserver' in window)) {
		return;
	}
	var enlaces = {};
	indice.querySelectorAll('a').forEach(function (a) {
		enlaces[a.getAttribute('href').slice(1)] = a;
	});
	var observador = new IntersectionObserver(function (entradas) {
		entradas.forEach(function (e) {
			if (!e.isIntersecting || !enlaces[e.target.id]) {
				return;
			}
			indice.querySelectorAll('[aria-current]').forEach(function (a) {
				a.removeAttribute('aria-current');
			});
			enlaces[e.target.id].setAttribute('aria-current', 'location');
		});
	}, { rootMargin: '-30% 0px -60% 0px' });
	document.querySelectorAll('.asp-articulo-af').forEach(function (art) {
		observador.observe(art);
	});
})();

/* ---- Menús desplegables de la ficha (calendario, compartir) ---- */
/* Son <details>: abren y cierran solos. Esto solo los cierra al tocar
   afuera, al abrir otro o con Escape. */
(function () {
	'use strict';

	var menus = document.querySelectorAll('details[data-asp-menu]');
	if (!menus.length) {
		return;
	}
	function cerrar(excepto) {
		menus.forEach(function (m) {
			if (m !== excepto) {
				m.removeAttribute('open');
			}
		});
	}
	menus.forEach(function (m) {
		m.addEventListener('toggle', function () {
			if (m.open) {
				cerrar(m);
			}
		});
	});
	document.addEventListener('click', function (e) {
		menus.forEach(function (m) {
			if (m.open && !m.contains(e.target)) {
				m.removeAttribute('open');
			}
		});
	});
	document.addEventListener('keydown', function (e) {
		if ('Escape' === e.key) {
			var abierto = document.querySelector('details[data-asp-menu][open]');
			if (abierto) {
				abierto.removeAttribute('open');
				abierto.querySelector('summary').focus();
			}
		}
	});
})();

/* ---- Bio del orador en una ventana (ficha del evento) ---- */
/* Sin <dialog> o sin JavaScript, «Ver bio» lleva a la ficha de la persona. */
(function () {
	'use strict';

	var abridores = document.querySelectorAll('[data-asp-dialogo]');
	if (!abridores.length || 'function' !== typeof HTMLDialogElement) {
		return;
	}
	abridores.forEach(function (a) {
		var dialogo = document.getElementById(a.getAttribute('data-asp-dialogo'));
		if (!dialogo) {
			return;
		}
		a.addEventListener('click', function (e) {
			e.preventDefault();
			dialogo.showModal();
		});
		dialogo.querySelector('[data-asp-cerrar]').addEventListener('click', function () {
			dialogo.close();
		});
		/* Tocar el fondo oscuro, fuera de la ventana, la cierra */
		dialogo.addEventListener('click', function (e) {
			if (e.target === dialogo) {
				dialogo.close();
			}
		});
	});
})();

/* ---- Suscripción por mail (Kit): manda sin recargar la página ---- */
/* Sin fetch el formulario hace el POST común a Kit. Kit contesta 200
   también cuando rechaza el email ({"status": "failed"}): lo que vale es
   "status": "success" en el JSON. */
(function () {
	'use strict';

	if (!window.fetch || !window.FormData) {
		return;
	}
	document.querySelectorAll('[data-asp-suscripcion]').forEach(function (form) {
		var mensaje = form.parentNode.querySelector('[data-asp-suscripcion-mensaje]');
		var boton = form.querySelector('[type="submit"]');
		var textoBoton = boton.textContent;

		function avisar(texto, clase) {
			mensaje.className = 'asp-suscripcion__mensaje ' + clase;
			mensaje.textContent = texto;
		}

		/* El formulario se va; el foco pasa al aviso para no perderse. */
		function listo() {
			form.hidden = true;
			avisar(form.getAttribute('data-exito'), 'is-exito');
			mensaje.focus();
		}

		form.addEventListener('submit', function (e) {
			e.preventDefault();
			if (boton.disabled) {
				return;
			}
			var datos = new FormData(form);
			/* Trampa: una persona no ve ese campo. A un robot no se le avisa. */
			if (datos.get('asp_web')) {
				listo();
				return;
			}
			datos.delete('asp_web');
			avisar('', '');
			boton.disabled = true;
			boton.textContent = form.getAttribute('data-enviando');

			fetch(form.action, { method: 'POST', body: datos, headers: { Accept: 'application/json' } })
				.then(function (respuesta) {
					if (!respuesta.ok) {
						throw new Error(String(respuesta.status));
					}
					return respuesta.json();
				})
				.then(function (json) {
					if (!json || 'success' !== json.status) {
						throw new Error('kit');
					}
					listo();
				})
				.catch(function () {
					boton.disabled = false;
					boton.textContent = textoBoton;
					avisar(form.getAttribute('data-error'), 'is-error');
				});
		});
	});
})();

/* ---- Compartir un artículo: la hoja nativa donde existe ---- */
/* Con navigator.share (casi todos los teléfonos) queda un solo botón,
   «Compartir»; sin él, o sin JavaScript, WhatsApp y «Copiar enlace». */
(function () {
	'use strict';

	if (!navigator.share) {
		return;
	}
	document.querySelectorAll('[data-asp-compartir-articulo]').forEach(function (fila) {
		var boton = fila.querySelector('[data-asp-compartir-nativo]');
		if (!boton) {
			return;
		}
		fila.querySelectorAll('[data-asp-compartir-alternativa]').forEach(function (el) {
			el.hidden = true;
		});
		boton.hidden = false;
		boton.addEventListener('click', function () {
			navigator.share({
				title: boton.getAttribute('data-titulo'),
				url: boton.getAttribute('data-url')
			}).catch(function () {
				/* Cancelado por quien comparte: no hay nada que avisar. */
			});
		});
	});
})();

/* ---- Contacto: prueba de persona. Al escribir o tocar el formulario se
   copia la marca de tiempo en asp_humano; los bots que mandan el POST armado
   no corren este script y el servidor los descarta (inc/contacto.php). ---- */
(function () {
	'use strict';

	document.querySelectorAll('[data-asp-contacto]').forEach(function (form) {
		var marca = form.querySelector('[name="asp_t"]');
		var humano = form.querySelector('[name="asp_humano"]');
		if (!marca || !humano) {
			return;
		}
		var marcar = function () {
			humano.value = marca.value;
		};
		['keydown', 'pointerdown', 'focusin'].forEach(function (evento) {
			form.addEventListener(evento, marcar, { once: true });
		});
	});
})();
