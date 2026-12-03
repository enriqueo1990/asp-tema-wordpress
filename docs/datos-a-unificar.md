# Datos a unificar en la carga (para el ministerio)

Relevado el 3-12-2026, durante el rediseño de Predicaciones y Artículos. El
sitio muestra estos datos tal como están cargados. No se corrigen en el código
ni se completan con suposiciones (regla 7): los tiene que revisar quien carga.

## Grafías de oradores

En las predicaciones, el mismo orador aparece escrito de dos formas. El filtro
por orador ya las agrupa, pero el título de cada predicación y el resumen de
cada conferencia las muestran tal como están cargadas.

- TODO: «Sugel Michelén» / «Sugél Michelén». ¿Cuál es la grafía correcta?
- TODO: «Miguel Nuñez» / «Miguel Núñez».
- TODO: «Otto Sanchez», «Juan Sanchez». ¿Llevan tilde (Sánchez)?
- TODO: «Rodney Brown», «Rodney C Brown», «Rodney C Brown Jr».

## Títulos y bajadas de artículos

- TODO: «Dando Gracias por Pastores Fieles» tiene las mayúsculas a la
  inglesa. ¿Pasa a «Dando gracias por pastores fieles»?
- TODO: las tres partes de «El pastor frente a los falsos maestros» se llaman
  igual que la serie, con (1), (2) y (3). El sitio las muestra como «Parte 1»,
  «Parte 2» y «Parte 3», con el primer subtítulo de cada una como bajada.
  ¿Tienen títulos propios?
- TODO: los extractos de los 11 artículos son copia del primer párrafo. Una
  bajada propia de una o dos líneas se mostraría en la portada, en el índice
  y en la ficha, sin tocar código.
- TODO: la página «Recursos» (la página de entradas) tiene como texto
  «Recursos de pastores para pastores.», que se muestra como bajada de
  Artículos. ¿Sirve, o hay otra frase?

## Flyers

- Resuelto el 3-12-2026: el flyer de «El alma del pastor» (2025) era el
  aviso «¡Atención Cambios!»; se reemplazó por el definitivo (Lanús, 7 y 8
  de noviembre) con `tools/reemplazar-flyer.php`, en local y producción.
- Flyers que faltaban (revisado el 3-12-2026 en el Wayback Machine del sitio
  viejo y en el Facebook del ministerio):
  - «Edificando iglesias saludables» (2018): cargado el arte oficial de la
    conferencia (antesupalabra.com/eeuu, 2018), en local y producción.
  - TODO: «La santidad»: el arte existió
    (eeuu/wp-content/uploads/2019/08/Ante-Su-Palabra-2020-full.jpg) pero el
    archivo no quedó guardado en ningún lado público. Pedírselo al ministerio.
  - TODO: «Regresando a la Biblia: la Palabra de Dios» (Villa Regina, 2016):
    en Facebook solo hay fotos del encuentro (álbum «Conferencia '16 | Villa
    Regina») y una portada «Conferencia 2016, pronto más información»; no
    apareció un flyer.
- TODO: fechas que el sitio viejo contradice (fuentes del propio ministerio):
  - «Edificando iglesias saludables»: 23 y 24 de febrero de 2018, Denton
    Bible Church (acá figura 30-5-2018, provisoria).
  - «La santidad»: 7 y 8 de febrero de 2020, Denton Bible Church, con
    Salvador Gómez, José Abella, Greg Travis y Joselo Mercado (acá figura
    5 y 6 de enero de 2021, que es cuando se subieron los videos).
