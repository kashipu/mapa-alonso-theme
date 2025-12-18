# Bloque / Template Part — Header

## 1. Rol del Header

El Header es un **Template Part FSE reutilizable** responsable de:
- navegación principal
- identidad visual (logo)
- accesos clave del sitio

Debe ser:
- altamente configurable
- reutilizable
- editable desde el Site Editor
- usable sin tocar código

---

## 2. Arquitectura del Header

El Header se implementa como:
- Template Part FSE (`parts/header.html`)
- Compuesto principalmente por bloques core
- Con soporte opcional de configuración avanzada vía ACF / SCF

El Header:
- NO es un template PHP clásico
- NO contiene lógica de negocio
- NO depende de código para ajustes visuales comunes

---

## 3. Menús y navegación

### 3.1 Menús soportados

El Header debe soportar:

- Menú principal
- Menú secundario (opcional)
- Acciones adicionales (ej. botones, links especiales)

Todos los menús deben:
- usar el sistema de menús nativo de WordPress
- ser seleccionables desde el editor
- permitir reordenamiento sin código

---

### 3.2 Control de orden y disposición

Desde la UI se debe poder:
- cambiar el orden de los menús
- mostrar u ocultar menús
- mover elementos (logo, menú, botones)
- definir alineación (izquierda, centro, derecha)

Esto se logra mediante:
- bloques Group / Navigation
- configuración estructural del Header
- NO mediante hardcode en PHP

---

## 4. Logo y branding

El Header debe permitir:

- Seleccionar logo desde:
  - Customizer / Site Identity
  - o campo contextual (ACF/SCF)
- Cambiar tamaño del logo
- Cambiar posición del logo
- Usar fallback a texto si no hay logo

Cambiar el logo **no debe requerir código**.

---

## 5. Variantes del Header

El Header debe soportar variantes, por ejemplo:

- Header simple
- Header centrado
- Header con menú dividido
- Header con CTA
- Header sticky

Las variantes deben:
- ser seleccionables desde el editor
- o configurables vía campo avanzado
- NO duplicar templates innecesariamente

---

## 6. Estilos y colores

Desde el editor se debe poder:
- cambiar colores del Header
- definir fondo (sólido / transparente)
- definir estados (hover, activo)
- ajustar spacing

Reglas:
- Usar tokens definidos en `theme.json`
- Aplicar estilos mediante Tailwind
- No hardcodear colores

---

## 7. Responsive y mobile

El Header debe:
- adaptarse a mobile
- soportar menú colapsable
- permitir definir comportamiento mobile distinto a desktop

Opciones configurables:
- tipo de menú mobile
- breakpoint de colapso
- iconos (hamburger, close)

---

## 8. Configuración avanzada (ACF / SCF)

El Header puede exponer un panel avanzado para:

- activar/desactivar sticky
- definir variante visual
- seleccionar menú primario/secundario
- activar CTA
- definir comportamiento mobile

Reglas:
- los campos están asociados al Header
- no son opciones globales del tema
- deben tener fallback

---

## 9. Accesibilidad

El Header debe:
- ser navegable por teclado
- usar etiquetas semánticas
- respetar roles ARIA del bloque Navigation

---

## 10. Performance

- No JS innecesario
- Preferir CSS (Tailwind)
- JS solo para interacciones complejas (ej. menú mobile)

---

## 11. Extensibilidad

El Header debe permitir:
- añadir nuevos elementos
- nuevas variantes
- nuevos estilos
sin reescritura completa.

---

## 12. Fuente de verdad

Este documento define el comportamiento del Header.
Cualquier implementación debe ajustarse estrictamente a este archivo y a los documentos base.
