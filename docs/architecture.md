# Arquitectura Técnica — Tema WordPress FSE

## 1. Objetivo de la arquitectura

Definir la arquitectura técnica de un **tema WordPress Full Site Editing (FSE)** que:
- use bloques como unidad fundamental
- permita máxima customización visual
- integre Tailwind CSS como sistema de diseño
- soporte configuración avanzada por bloque vía ACF o SCF
- sea performance-first
- sea extensible y mantenible

Este documento define **cómo se implementa** lo especificado en `docs/specifications.md`.

---

## 2. Principios arquitectónicos

- Block Theme puro (no PHP templates clásicos).
- El layout vive en HTML + bloques.
- La lógica vive en bloques, no en el tema global.
- Tailwind es la única fuente de estilos utilitarios.
- ACF / SCF es una capa **opcional** y **contextual**.
- El tema debe funcionar incluso sin ACF/SCF activo.
- El editor (Site Editor) y el frontend deben verse igual.

---

## 3. Estructura de carpetas del tema

Estructura base del tema dentro de `wp-content/themes/{theme-slug}`:

/theme
├─ style.css
├─ functions.php
├─ theme.json
├─ screenshot.png
│
├─ /templates
│ ├─ index.html
│ ├─ home.html
│ ├─ single.html
│ ├─ page.html
│ ├─ archive.html
│ ├─ search.html
│ └─ 404.html
│
├─ /parts
│ ├─ header.html
│ ├─ footer.html
│ ├─ sidebar.html
│ └─ hero.html
│
├─ /blocks
│ ├─ hero/
│ │ ├─ block.json
│ │ ├─ render.php
│ │ └─ index.js
│ ├─ cta/
│ ├─ testimonials/
│ └─ container/
│
├─ /patterns
│ ├─ hero-default.php
│ └─ landing-section.php
│
├─ /assets
│ ├─ /css
│ ├─ /js
│ └─ /images
│
└─ /build


---

## 4. `style.css`

- Contiene únicamente:
  - encabezado obligatorio del tema
  - CSS mínimo si WordPress lo requiere
- No contiene estilos de layout ni diseño.
- Todo el diseño vive en Tailwind + `theme.json`.

---

## 5. `theme.json`

### 5.1 Rol
- Fuente principal de:
  - tokens de color
  - tipografías
  - espaciados
  - layout base
- Controla la experiencia del Site Editor.

### 5.2 Relación con Tailwind
- `theme.json` define valores semánticos.
- Tailwind los consume (build-time).
- No duplicar valores entre ambos sistemas.

### 5.3 Alcance
- Definir presets globales.
- No forzar estilos de bloques custom.
- Permitir override desde el editor.

---

## 6. Templates y Template Parts

- Todos los templates son HTML con bloques.
- No lógica condicional en templates.
- Clases Tailwind permitidas para layout y spacing.
- Template parts reutilizables y versionables.

---

## 7. Bloques custom

### 7.1 Arquitectura de bloques

Cada bloque vive en su propia carpeta y sigue el patrón:

- `block.json` → definición y atributos
- `render.php` → render server-side cuando aplique
- `index.js` → comportamiento editor (si necesario)

Los bloques deben:
- funcionar sin ACF/SCF
- aceptar clases Tailwind
- ser consistentes entre editor y frontend

---

### 7.2 Integración ACF / SCF

- ACF o SCF se usan **solo** para configuración avanzada.
- Los campos están asociados al bloque, no al tema.
- Los campos alimentan el render del bloque.
- No duplicar atributos básicos del bloque.

#### Fallback
- Si ACF/SCF no está activo:
  - el bloque sigue funcionando
  - se usan atributos básicos del bloque

---

### 7.3 Ejemplo: Bloque Hero

- El Hero es un bloque FSE.
- Puede renderizar:
  - contenido simple (atributos Gutenberg)
  - contenido avanzado (campos ACF/SCF)
- La selección de variante se resuelve en el render.
- Las clases Tailwind definen el layout final.

---

## 8. Tailwind CSS

### 8.1 Build

- Tailwind se compila localmente.
- No CDN.
- Purge configurado para:
  - templates
  - parts
  - bloques
  - patterns
  - PHP de render

### 8.2 Uso

- Tailwind define layout, spacing, typography.
- No CSS custom salvo excepciones justificadas.
- Se permiten utilities, components y plugins.

---

## 9. JavaScript

- JS mínimo y progresivo.
- Solo cuando el bloque lo requiere.
- No dependencias innecesarias.
- Compatible con el editor.

---

## 10. Performance

- CSS generado mínimo.
- No JS global innecesario.
- Lazy loading de imágenes.
- Sin dependencias externas pesadas.

---

## 11. Accesibilidad

- HTML semántico.
- Uso correcto de roles ARIA cuando aplique.
- Compatible con estándares WordPress.

---

## 12. Extensibilidad

La arquitectura debe permitir:
- nuevos bloques
- nuevas variaciones
- nuevos patterns
- integración con plugins

Sin refactor mayor.

---

## 13. Límites explícitos

- No Elementor ni similares.
- No page builders externos.
- No lógica de negocio en el tema.
- No estilos hardcodeados sin tokens.

---

## 14. Fuente de verdad

Este documento define la arquitectura técnica.
Cualquier implementación debe ajustarse estrictamente a este archivo y a `docs/specifications.md`.
