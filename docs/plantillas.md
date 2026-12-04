# Mapa del tema

Estado al 11 de septiembre de 2026: construido según el canvas de Claude
Design guardado en `docs/diseno/Ante Su Palabra - Canvas.dc.html`.

```
wp-content/themes/asp/
├── style.css                    Cabecera del tema únicamente
├── functions.php                Solo requires de inc/
├── header.php / footer.php      Apertura y cierre del documento; llaman a parts/header/
│
├── inc/
│   ├── setup.php                supports, menús, tamaños de imagen
│   ├── assets.php               encolado: fuentes → tokens → base → layout → components, app.js
│   ├── cpt.php                  evento, iniciativa, persona, aliado · editor clásico forzado
│   ├── taxonomias.php           pais (eventos) y serie (artículos)
│   ├── meta-campos.php          register_post_meta: nombres, tipos y sanitización
│   ├── evento-estado.php        asp_evento_estado(), fechas en castellano, helpers de render
│   ├── evento-queries.php       proximos, pasados por año, destacado, inversas, personas, series
│   ├── evento-agenda.php        Link a Google Maps, Google Calendar y .ics (?calendario=ics)
│   ├── evento-compartir.php     Enlaces para compartir un evento (WhatsApp, Facebook, correo)
│   ├── ficha-evento.php         Ficha del evento: datos ya decididos por estado, íconos, bandera, ficha.css
│   ├── nosotros.php             Nosotros: mapa de la página, peso del PDF, nosotros.css
│   ├── aliados.php              Aliados con logo para la franja antes del pie
│   ├── predicaciones.php        consultas, fecha efectiva, formato y reproductor de predicaciones
│   ├── template-tags.php        logo, menú con fallback, ícono de lugar, foto de persona, schema.org
│   ├── customizer.php           fotos de heros y galería, eslogan, misión, redes, email, PDF
│   ├── afirmaciones.php         acceso a los datos y numeración romana
│   ├── afirmaciones-datos.php   los 19 artículos, VERBATIM del sitio actual
│   ├── meta-helpers.php         inputs, nonces, sanitización, assets del panel
│   ├── meta-evento.php          meta boxes de evento: obligatorio arriba, opcional plegado
│   ├── meta-otros.php           meta boxes de iniciativa, persona y aliado
│   ├── evento-validacion.php    bloqueo de publicación sin los cinco campos
│   ├── admin-rol.php            rol editor_eventos y capacidades por CPT
│   ├── admin-ui.php             podado del panel, columnas, orden
│   ├── admin-duplicar.php       "Duplicar edición anterior"
│   ├── admin-ayuda.php          página de ayuda dentro del panel
│   ├── contacto.php             formulario de contacto sin plugin
│   ├── suscripcion.php          endpoint de Kit y id únicos de la caja de suscripción
│   ├── redirects.php            301 del blog e institucional viejos, lee redirects.csv
│   └── seo.php                  descripción, Open Graph, títulos, schema, autores y ícono
│
├── redirects.csv                mapa origen,destino del blog viejo
│
├── templates/
│   ├── page-nosotros.php        Nosotros: hero, mapa, qué nos une, consejo, Afirmaciones y Negaciones, próximo evento
│   ├── page-contacto.php        Contacto: email, redes y formulario
│   └── page-suscribite.php      /suscribite/: logo, título, bajada y el formulario de Kit (para redes)
│
├── parts/
│   ├── header/site-header.php   logo, nav, acceso al próximo evento, menú móvil a pantalla completa;
│   │                            transparente sobre la portada con foto y sólida al hacer scroll (app.js)
│   ├── header/site-footer.php   suscripción, logo, nav, redes, email
│   ├── suscripcion.php          Caja de suscripción a Kit: oscura en el pie, clara bajo la agenda del inicio,
│   │                            solo el formulario en /suscribite/ (el pie ahí no la repite)
│   ├── evento/hero.php          Hero del inicio: foto con velo, versículo o eslogan, último evento
│   ├── evento/card.php          Tarjeta de evento (listado); variante ancha en escritorio
│   ├── evento/destacado.php     El próximo en /eventos/: banda azul noche a sangre, flyer grande y botón
│   ├── evento/poster.php        Los demás próximos en /eventos/: flyer entero, fecha, título, ciudad
│   ├── evento/archivo-item.php  Fila de evento pasado (búsqueda, iniciativa, persona, Recursos)
│   ├── evento/tarjeta-archivo.php Tarjeta de la grilla del archivo en /eventos/: flyer entero en banda 4:3
│   ├── evento/badge.php         Badge de estado
│   ├── evento/fecha.php         Fecha: inline, xl o grande entre filetes
│   ├── evento/lugar.php         Ciudad y país, tipográfico, sin banderas
│   ├── evento/flyer.php         Banda tonal con el flyer contenido (o sin banda, natural); nada si no hay flyer
│   ├── evento/cta.php           Botón según estado; nada en reserva/realizado
│   ├── evento/programa.php      Filas por día; se autooculta
│   ├── evento/menu-calendario.php  Menú «Guardar en el calendario» (details) de la ficha
│   ├── evento/menu-compartir.php   Menú «Compartir» (details) de la ficha
│   ├── aliados-franja.php       Logos de aliados: franja antes del pie en Nosotros; dentro de Quiénes somos en el inicio
│   ├── articulo/card.php        Fila de artículo
│   ├── persona/card.php         Box del consejo pastoral
│   ├── predicacion/fila.php     Fila de predicación: formato, título, orador, pasaje, evento, fecha
│   ├── iniciativa/caja.php      Caja de color del inicio (numeral romano, próxima o en curso)
│   └── iniciativa/fila.php      Bloque de /iniciativas/: texto y flyer de la próxima o última edición
│
├── assets/
│   ├── css/tokens.css           Custom properties. Único lugar con valores. Dirección del canvas
│   ├── css/base.css             Reset, tipografía, rótulos, prosa
│   ├── css/layout.css           Contenedores, cabecera, pie, grillas
│   ├── css/components.css       Badges, botones, flyer, tarjetas, hero, personas, afirmaciones…
│   ├── css/ficha.css            Ficha del evento (handoff de Claude Design, 2-10-2026); solo en la ficha
│   ├── css/nosotros.css         Nosotros (rediseño del 4-12-2026); solo en esa página
│   ├── img/banderas/            ar.svg y us.svg para el lugar de la ficha
│   ├── js/app.js                Menú móvil, cabecera, menús de la ficha, formularios y Afirmaciones (Nosotros)
│   ├── js/admin.js              Selector de imagen y repetidor del programa (vanilla)
│   ├── css/admin.css            Formulario partido del panel
│   └── img/logo-asp.svg         Logo vectorial (del .ai del ministerio), en línea con currentColor
│
├── front-page.php               Inicio
├── archive-evento.php           /eventos/ — próximos arriba, archivo por año abajo (#archivo-2026)
├── single-evento.php            Ficha de evento (flyer, título, panel de datos, oradores, banda de acción) + JSON-LD
├── archive-iniciativa.php       /iniciativas/ — un bloque por iniciativa, mismo orden y numeral que el inicio
├── single-iniciativa.php        Ficha de iniciativa: próximos y ediciones anteriores en grilla de flyers
├── single-persona.php           Ficha de persona: bio, predicaciones, eventos, artículos
├── archive-predicacion.php      /recursos/predicaciones/ — todas por año
├── single-predicacion.php       Reproductor de video o audio, o texto; del mismo evento al lado
├── home.php                     /recursos/ — blog (artículos, series, categorías) + archivo de conferencias por año
├── single.php                   Artículo con navegación de serie
├── archive.php                  Categorías, series, etiquetas y autores
├── search.php · searchform.php
├── page.php · 404.php · index.php
```

## Decisiones que cambiaron respecto del plan original

- **No hay página `/eventos/pasados/`.** El canvas pone el archivo por año en
  `/eventos/`, debajo de los próximos, con anclas `#archivo-AAAA`. Eso además
  elimina el choque entre esa página y el rewrite `eventos` del CPT.
- **Afirmaciones y Negaciones viven dentro de Nosotros**, con índice de
  numerales, anclas `#articulo-i` … `#articulo-xix` y estilos de impresión.
  El texto está en `inc/afirmaciones-datos.php`, verbatim.
- **Contenido de muestra.** `tools/seed-demo.php` carga eventos, personas,
  artículos y flyers generados marcados con `_asp_demo`; `tools/limpiar-demo.php`
  los borra enteros. Correr la limpieza antes de migrar a producción.
- **La home y los tokens se rediseñaron después del canvas.** Tipografía
  Newsreader (display, cuerpo, numerales) y Archivo (rótulos); hueso, casi
  negro y tinta azul `#1E3350` como único acento; radios a 2 px. Las demás
  plantillas heredan la paleta sin cambios estructurales.
- **Fotografías y galería se cargan desde el Customizer** (Apariencia →
  Personalizar → Ante Su Palabra). Sin foto, el hero es un bloque oscuro con
  el velo; nunca se muestra un placeholder.
- **Adelantado de fase 2 por decisión del ministerio (11-9-2026):** el archivo
  de predicaciones en video, audio o texto (CPT `predicacion`). Sigue afuera:
  materiales PDF y galería por evento.

## Qué renderiza cada vista

**`front-page.php`** — Dirección editorial (11-9-2026, posterior al canvas).
El evento manda: `parts/evento/hero.php` pone el próximo evento sobre la
fotografía a sangre con velo en degradado solo abajo, fecha como numeral
grande en serif, título, lugar y botón. Sin evento próximo, el mismo hero
muestra el versículo de Isaías 66:2 (o el eslogan propio). Después: "Quiénes
somos" con la misión en serif grande; iniciativas como lista con numerales
romanos y filetes; una fotografía a sangre y una tira de tres; eventos como
filas; consejo pastoral en seis retratos 4:5 en blanco y negro; recursos
cuando haya. Pie oscuro con la misión completa, navegación, redes y email.
Ninguna tarjeta con borde ni esquina redondeada. El mismo criterio se aplicó
al resto: badges como rótulos con filete corto, tarjetas y cajas convertidas
en filetes, retratos 4:5 en blanco y negro en Nosotros, filtros de Recursos
como enlaces subrayados, Recursos con rótulo a la izquierda y cuerpo a la
derecha, y heros de página con velo en degradado solo abajo.

**`archive-evento.php`** — Cabecera con el título y un índice de años que
salta a `#archivo-AAAA`. Próximos ascendentes, sin filtros: el siguiente
sobre una banda azul noche a sangre, con el flyer grande en su proporción y el
botón invertido; los demás debajo, sobre blanco, en grilla de carteles (1
columna en móvil, 2 en tableta, 3 en escritorio) con el flyer entero sin
banda. Sin flyer, el destacado es solo texto y el cartel muestra la fecha en
numerales sobre azul noche. Archivo agrupado por año descendente, cada año con su cantidad y una
grilla de flyers (2 columnas en móvil, 3 en tableta, 4 en escritorio): el
flyer va entero sobre una banda tonal 4:3 —casi todos los históricos son
banners 16:9 y los nuevos 4:5— y debajo iniciativa, título, fecha sin año y
ciudad. Sin flyer, la banda muestra la fecha en numerales. Una sección sin
contenido no se imprime; si no hay nada, una sola línea.

**`single-evento.php`** — Sin flyer, la fecha grande entre filetes ocupa su
lugar y la ficha es una columna de texto. Con flyer, banda 1:1 en móvil y 4:3
en escritorio, y grilla 7/4 con columna lateral fija (precio, botón, fechas,
sede). Todo bloque vacío desaparece con su filete y su rótulo.

**`templates/page-nosotros.php`** — Rediseño del 4-12-2026. Hero más bajo y un
mapa de anclas debajo (`asp_nosotros_mapa()`). Columna de 720 px para los
textos; el Consejo pastoral (`asp_consejo_por_pais()`) sale a todo el ancho:
tres por fila en el teléfono, cinco en escritorio. Afirmaciones y Negaciones
verbatim: la introducción y cada «Negamos» se pliegan (`<details>`), nunca se
acortan; en escritorio, índice fijo a la izquierda con el artículo activo
(app.js) y Afirmamos/Negamos lado a lado, abiertos. Al final, el próximo
evento con el cartel de /eventos/ (`parts/evento/poster.php`).

**`home.php`** — Recursos es el blog y el archivo de conferencias en una sola
página. Cabecera con el lema (contenido editable de la página Recursos) y tres
saltos: Artículos, Predicaciones y Conferencias. Artículos: el último en grande, filtros por
categoría y serie como enlaces, listado con paginación real, series al final
de la primera página. Predicaciones: las seis más recientes con enlace al
archivo completo. Conferencias y talleres realizados: `asp_eventos_pasados_por_anio()`,
filas por año que llevan a la ficha del evento.

**`single.php`** — Chip de serie con posición "02 de 03" o categoría, autor
(la ficha de persona si está vinculada), fecha, cuerpo y lista de la serie.

## Encabezado y navegación

Menú único: Eventos · Iniciativas · Recursos · Nosotros · Contacto. Si no hay
menú asignado, el tema arma ese mismo con lo que exista. El encabezado es el
mismo en todas las vistas, artículos incluidos.
