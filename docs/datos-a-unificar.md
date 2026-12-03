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
- Tres conferencias con predicaciones no tienen flyer: «La santidad» (2021),
  «Edificando iglesias saludables» (2018) y «Regresando a la Biblia: la
  Palabra de Dios» (2016). Si existen, conviene subirlos.
