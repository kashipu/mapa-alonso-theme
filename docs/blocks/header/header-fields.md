# Esquema de Campos — Header (ACF / SCF)

## 1. Objetivo

Definir un esquema de campos estructurados para el Header que permita:
- control total desde UI
- cero cambios de código para ajustes comunes
- consistencia visual
- fallback limpio a FSE nativo

Estos campos son **opcionales** y **complementan** los atributos del bloque.

---

## 2. Alcance del esquema

Este esquema aplica al:
- Template Part Header
- o Bloque Header custom (si se implementa como bloque)

Los campos están:
- asociados al Header
- NO son opciones globales del tema

---

## 3. Grupo: Configuración general

### `header_variant`
- Tipo: Select
- Opciones:
  - `simple`
  - `centered`
  - `split`
  - `with_cta`
- Default: `simple`
- Uso: define estructura visual base

---

### `header_sticky`
- Tipo: Boolean
- Default: false
- Uso: activa comportamiento sticky

---

### `header_container_width`
- Tipo: Select
- Opciones:
  - `full`
  - `contained`
- Default: `contained`
- Uso: define ancho del header

---

## 4. Grupo: Logo y branding

### `logo_source`
- Tipo: Select
- Opciones:
  - `site_identity`
  - `custom`
- Default: `site_identity`

---

### `custom_logo`
- Tipo: Image
- Condición: `logo_source == custom`
- Uso: logo alternativo para el header

---

### `logo_position`
- Tipo: Select
- Opciones:
  - `left`
  - `center`
  - `right`
- Default: `left`

---

### `logo_max_height`
- Tipo: Number
- Unidad: px
- Default: 40
- Uso: controla tamaño sin tocar CSS

---

## 5. Grupo: Navegación

### `primary_menu`
- Tipo: Menu selector
- Default: menú principal del sitio

---

### `secondary_menu`
- Tipo: Menu selector
- Opcional

---

### `menu_alignment`
- Tipo: Select
- Opciones:
  - `left`
  - `center`
  - `right`
- Default: `right`

---

### `show_secondary_menu`
- Tipo: Boolean
- Default: false

---

## 6. Grupo: CTA (Call to Action)

### `enable_cta`
- Tipo: Boolean
- Default: false

---

### `cta_label`
- Tipo: Text
- Condición: `enable_cta == true`

---

### `cta_url`
- Tipo: URL
- Condición: `enable_cta == true`

---

### `cta_style`
- Tipo: Select
- Opciones:
  - `primary`
  - `secondary`
  - `outline`
- Default: `primary`

---

## 7. Grupo: Estilos

### `header_background`
- Tipo: Select
- Opciones:
  - `transparent`
  - `solid`
- Default: `solid`

---

### `header_color_scheme`
- Tipo: Select
- Opciones:
  - `default`
  - `inverse`
- Default: `default`
- Uso: mapea a tokens de `theme.json`

---

### `header_spacing`
- Tipo: Select
- Opciones:
  - `sm`
  - `md`
  - `lg`
- Default: `md`

---

## 8. Grupo: Mobile

### `mobile_menu_type`
- Tipo: Select
- Opciones:
  - `drawer`
  - `dropdown`
- Default: `drawer`

---

### `mobile_breakpoint`
- Tipo: Select
- Opciones:
  - `sm`
  - `md`
  - `lg`
- Default: `md`

---

### `show_mobile_cta`
- Tipo: Boolean
- Default: false

---

## 9. Reglas de comportamiento

- Si ACF/SCF NO está activo:
  - el Header debe renderizar usando atributos FSE
- Si un campo no tiene valor:
  - usar default
- Los campos:
  - NO deben duplicar controles existentes del bloque Navigation
  - NO deben romper el editor

---

## 10. Relación con Tailwind

- Cada valor mapea a:
  - clases Tailwind
  - o variantes predefinidas
- No se generan estilos dinámicos inline
- No se generan valores arbitrarios fuera del config

---

## 11. Fuente de verdad

Este archivo define el esquema completo de configuración avanzada del Header.
No se deben agregar campos adicionales sin modificar este documento.
