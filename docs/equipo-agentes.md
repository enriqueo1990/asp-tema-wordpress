# Equipo de agentes para UX / UI

Siete subagentes de Claude Code, definidos en `.claude/agents/`, para mejorar el
sitio sin saltarse las reglas de `CLAUDE.md` ni `.impeccable.md`. Todos conocen
el entorno local (`asp-newsite.local`, capturas reales a 390 y 1280 px con
`tools/capturas.mjs`, PHP de Local) y ninguno hace commit ni push: eso lo decide la
sesión principal con el "dale" del usuario.

| Agente | Rol | Edita | Cuándo |
|---|---|---|---|
| `asp-critico-ux` | Recorre el sitio en 390 y escritorio, evalúa contra los tres trabajos del usuario y los principios. Hallazgos P1–P3 con archivo y propuesta. | No | Al empezar: "¿qué mejoramos?" |
| `asp-disenador-ui` | Implementa en CSS y plantillas, mobile-first, solo tokens, y verifica con capturas. | Sí (tema) | Para cada mejora aprobada |
| `asp-redactor-ux` | Microcopy rioplatense: botones, estados, formularios, ayudas. Nunca contenido del ministerio. | Solo cadenas `__()` | Textos confusos o genéricos |
| `asp-panel-editor` | UX del panel para `editor_eventos`: duplicar, formulario partido, validación, poda. | Sí (`inc/admin-*`, meta, `admin.css`) | Mejoras de carga |
| `asp-accesibilidad` | WCAG 2.2 AA: contraste (corre `tools/contraste.php`), foco, semántica, táctil, movimiento. | No | Después de cada cambio visual |
| `asp-qa-visual` | Capturas 390/1280, desbordes, avisos PHP, `debug.log`, evento mínimo. Veredicto PASA/NO PASA. | No | Antes de mostrar al usuario |
| `asp-guardian` | Revisa el diff contra reglas duras, convenciones y alcance de fase 1. | No | Último paso, antes del commit |

## Herramientas que usan

- `php tools/contraste.php`: pares de color contra AA.
- `php tools/lint-css.php`: valores sueltos fuera de `tokens.css` (tiene que dar 0).
- `node tools/capturas.mjs URL DIR nombre movil|escritorio`: capturas reales.
- Guía viva en `/?asp-guia` (solo administradores): tokens, rótulos, botones y
  piezas reales, leídos en vivo del tema.

## Ciclo de trabajo

```
asp-critico-ux  (y/o asp-accesibilidad, asp-redactor-ux en modo revisión)
        │  hallazgos priorizados → el usuario elige cuáles
        ▼
asp-disenador-ui  ·  asp-redactor-ux  ·  asp-panel-editor
        │  (en paralelo solo si tocan archivos distintos)
        ▼
asp-qa-visual  +  asp-accesibilidad   (en paralelo)
        │  si NO PASA → vuelve al implementador con el informe
        ▼
asp-guardian
        │  APROBADO
        ▼
commit local → capturas al usuario → "¿lo paso a producción?"
```

## Cómo pedirlo

En una sesión de Claude Code en este repo, en lenguaje normal:

- «Que el crítico de UX revise la ficha de evento y el inicio en el teléfono.»
- «Pasale los P1 al diseñador UI y después QA visual y accesibilidad.»
- «Que el guardián revise el diff antes de commitear.»
- «Que el redactor revise los textos del formulario de contacto y la suscripción.»
- «Que asp-panel-editor mejore la pantalla de duplicar evento.»

O todo el ciclo de una: «Usá el equipo de agentes para mejorar /predicaciones/».

## Por qué este reparto

- **Quien critica no implementa**, y quien implementa no se aprueba solo: el
  crítico, accesibilidad, QA y el guardián son de solo lectura.
- **El panel tiene su propio especialista** porque su usuario (redes, siempre
  primerizo) es distinto del visitante y es donde se rompió el sitio viejo.
- **Las palabras van aparte** porque la voz rioplatense y la prohibición de
  inventar contenido son fáciles de violar sin querer al maquetar.
- QA usa un modelo más liviano (sonnet): es mecánico y se corre muchas veces.
