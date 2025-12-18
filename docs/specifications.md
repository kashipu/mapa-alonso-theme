# Especificaciones — Tema WordPress FSE (Block Theme)

## 1. Propósito del tema
Tema WordPress basado en Full Site Editing (FSE) / Block Theme, orientado a:
- máxima personalización visual sin constructores tipo Elementor
- uso intensivo de bloques y Site Editor
- performance-first
- escalabilidad (blog, páginas, landings, contenido dinámico)

El tema debe ser usable tanto por usuarios técnicos como no técnicos desde el editor de bloques.

---

## 2. Principios de diseño y arquitectura

- El tema es **100% block-based** (no PHP templates clásicos).
- Todo el layout se define mediante:
  - templates HTML
  - template parts
  - `theme.json`
- Tailwind CSS es la base de estilos.
- No se incluyen estilos inline innecesarios.
- El tema debe permitir:
  - extender estilos
  - sobreescribir clases
  - agregar bloques custom sin romper el core.

---

## 3. Compatibilidad WordPress

- WordPress >= versión LTS estable actual
- Uso de APIs oficiales documentadas en developer.wordpress.org
- Soporte completo para:
  - Site Editor
  - Global Styles
  - Template Parts
  - Block Patterns
  - Block Variations

---

## 4. Estructura funcional del tema

### 4.1 Plantillas (templates)
El tema debe incluir al menos:

- index.html
- home.html
- single.html
- page.html
- archive.html
- search.html
- 404.html

Cada template debe:
- estar construido únicamente con bloques
- ser editable desde el Site Editor
- usar clases Tailwind para layout y spacing

---

### 4.2 Template Parts

- header.html
- footer.html
- sidebar.html (opcional)
- hero.html (opcional)

Los template parts deben:
- ser reutilizables
- permitir variaciones (ej. header simple / header con menú extendido)

---

## 5. Estilos globales (theme.json)

El tema debe usar `theme.json` como fuente principal de configuración visual:

### 5.1 Soporte obligatorio
- Paleta de colores (tokens)
- Tipografías (body / headings)
- Espaciados
- Ancho de contenido
- Breakpoints base (alineados con Tailwind)

### 5.2 Relación con Tailwind
- `theme.json` define tokens semánticos
- Tailwind consume esos tokens vía config
- No duplicar valores entre `theme.json` y Tailwind

---

## 6. Tailwind CSS

### 6.1 Objetivo
Usar Tailwind como sistema de diseño, no como CSS utilitario desordenado.

### 6.2 Reglas
- Clases Tailwind permitidas en:
  - templates
  - template parts
  - bloques custom
- No usar Tailwind CDN
- Build optimizado (purge/content paths correctos)
- Posibilidad de:
  - extender config
  - agregar plugins Tailwind
  - custom utilities

---

## 7. Bloques

### 7.1 Bloques Core
El tema debe:
- estilizar bloques core (paragraph, heading, image, group, columns, query loop, etc.)
- mantener compatibilidad con estilos por defecto

### 7.2 Bloques Custom
El tema debe permitir crear bloques custom con:
- block.json
- render dinámico cuando aplique
- soporte para:
  - clases Tailwind
  - atributos configurables desde el editor
  - variaciones

Ejemplos de bloques esperados:
- Hero
- CTA
- Testimonials
- Section / Container
- Card / Grid

## 7.3 Configuración avanzada de bloques (ACF / SCF)

El tema debe soportar bloques con **configuración avanzada opcional**, usando:
- Advanced Custom Fields (ACF)
- o Smart Custom Fields (SCF)

Esta capa es **complementaria** al editor de bloques, no un reemplazo.

### Principios

- Todos los bloques siguen siendo bloques Gutenberg/FSE.
- La estructura del bloque se mantiene editable desde el editor.
- Los campos custom se usan para:
  - interactividad
  - contenido estructurado
  - configuraciones complejas
- No se deben crear paneles globales desconectados del bloque.

---

### Bloques con configuración avanzada esperada

Al menos los siguientes bloques deben soportar este patrón:

- Hero
- CTA
- Testimonials
- Card / Grid
- Section / Container

---

### Ejemplo conceptual: Bloque Hero

El bloque Hero debe permitir:

**Desde el editor de bloques (modo simple):**
- Título
- Texto
- Botón (texto + link)
- Imagen destacada

**Desde configuración avanzada (ACF / SCF):**
- Imagen de fondo (desktop / mobile)
- Título principal
- Subtítulo
- Botón primario (label + URL)
- Botón secundario (opcional)
- Alineación del contenido
- Variante visual (ej. centered, split, full-width)
- Toggle de interactividad (ej. animaciones)

La configuración avanzada debe presentarse como:
- panel contextual del bloque
- o panel claramente asociado al bloque
- nunca como opciones globales del tema

---

### Reglas de implementación

- Los campos ACF/SCF deben:
  - mapearse directamente al render del bloque
  - no duplicar atributos existentes innecesariamente
- El render final del bloque:
  - debe usar clases Tailwind
  - debe ser consistente entre editor y frontend
- Si ACF/SCF no está activo:
  - el bloque debe seguir funcionando en modo simple

---

### Objetivo de esta capa

- Permitir a usuarios no técnicos configurar bloques complejos
- Mantener compatibilidad total con FSE
- Evitar builders externos
- Facilitar reutilización y consistencia visual

---

## 8. Block Patterns y Variations

- El tema debe incluir block patterns reutilizables
- Patrones orientados a:
  - landing pages
  - secciones comunes
- Variations para bloques existentes cuando tenga sentido

---

## 9. Customización por el usuario

El usuario final debe poder:
- cambiar colores y tipografías desde Global Styles
- reorganizar layout desde Site Editor
- reutilizar patrones
- combinar bloques sin romper diseño

No se debe depender de código para ajustes comunes.

---

## 10. Performance

Objetivos:
- PageSpeed >= 90
- CSS mínimo
- Sin JS innecesario
- Lazy loading por defecto
- Assets optimizados

---

## 11. Accesibilidad (baseline)

- Uso correcto de HTML semántico
- Compatibilidad con estándares de accesibilidad de WordPress
- Contraste adecuado por defecto (ajustable por el usuario)

---

## 12. Extensibilidad futura

El tema debe permitir:
- agregar nuevos bloques
- agregar nuevas templates
- integrarse con plugins sin conflictos
- evolucionar sin romper el editor

---

## 13. Fuera de alcance explícito

- No constructores visuales externos (Elementor, etc.)
- No lógica de negocio específica
- No funcionalidades propias de plugins (forms complejos, e-commerce, etc.)

---

## 14. Fuente de verdad

Este documento es la fuente de verdad funcional del tema.
Cualquier implementación debe ceñirse estrictamente a estas especificaciones.
