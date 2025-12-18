# Constraints — Límites del Sistema y del Implementador

## 1. Propósito de este documento

Este archivo define **límites estrictos y no negociables** para cualquier implementación del tema.
Su objetivo es:
- evitar improvisación
- prevenir decisiones no autorizadas
- garantizar consistencia arquitectónica
- reducir iteraciones y consumo de tokens

Si existe conflicto entre este documento y cualquier otro, **este documento prevalece**.

---

## 2. Rol del implementador (Claude Code)

El implementador:
- ejecuta instrucciones
- traduce especificaciones en código
- valida técnicamente lo construido

El implementador **NO**:
- diseña arquitectura
- redefine especificaciones
- toma decisiones de producto
- rellena vacíos conceptuales por su cuenta

Ante ambigüedad: **detenerse y preguntar**.

---

## 3. Fuente de verdad

Las únicas fuentes de verdad son:
- `docs/specifications.md`
- `docs/architecture.md`
- `docs/constraints.md`

La conversación **no** es fuente de verdad.
Los comentarios implícitos **no** son fuente de verdad.

---

## 4. Restricciones sobre documentación

- El implementador **NO debe modificar** archivos dentro de `/docs`.
- El implementador **NO debe crear nueva documentación conceptual**.
- Solo se permite:
  - `implementation-log.md` (registro técnico)
  - comentarios técnicos en código

---

## 5. Restricciones sobre decisiones técnicas

Prohibido:
- cambiar la arquitectura definida
- introducir nuevos frameworks o librerías
- alterar el stack tecnológico
- sustituir Tailwind por otro sistema de estilos
- reemplazar FSE por templates PHP clásicos
- introducir page builders externos

Cualquier cambio requiere modificación explícita de `/docs` por un humano.

---

## 6. Restricciones sobre Tailwind

- Tailwind es obligatorio como sistema de estilos.
- No se permite:
  - CSS inline innecesario
  - estilos globales fuera de Tailwind y `theme.json`
  - duplicar tokens entre Tailwind y `theme.json`
- El build debe estar optimizado (purge correcto).

---

## 7. Restricciones sobre bloques

- Todos los bloques deben ser:
  - Gutenberg blocks
  - compatibles con FSE
- Prohibido:
  - shortcodes
  - bloques legacy
  - hacks de render no documentados
- Los bloques deben funcionar:
  - sin ACF/SCF
  - con ACF/SCF (si está activo)

---

## 8. Restricciones sobre ACF / SCF

- ACF/SCF es **opcional**.
- Prohibido:
  - depender exclusivamente de ACF/SCF para renderizar bloques
  - crear opciones globales no asociadas a bloques
- Los campos deben:
  - estar vinculados al bloque
  - tener fallback claro
  - no duplicar atributos básicos

---

## 9. Restricciones sobre JavaScript

- JS solo cuando sea estrictamente necesario.
- Prohibido:
  - JS global sin propósito claro
  - librerías pesadas
  - efectos innecesarios
- Preferir:
  - CSS
  - capacidades nativas del editor

---

## 10. Restricciones sobre performance

- Prioridad absoluta a performance.
- Prohibido:
  - assets no utilizados
  - dependencias externas innecesarias
  - bundles grandes sin justificación
- Objetivo:
  - PageSpeed >= 90
  - carga rápida sin plugins adicionales

---

## 11. Restricciones sobre accesibilidad

- Prohibido romper:
  - semántica HTML
  - navegación por teclado
- Los bloques deben:
  - usar etiquetas correctas
  - mantener contraste suficiente por defecto

---

## 12. Restricciones sobre compatibilidad

- No romper compatibilidad con:
  - Site Editor
  - Global Styles
  - bloques core
- No asumir plugins adicionales fuera de ACF/SCF.

---

## 13. Restricciones sobre control de cambios

- No “arreglar” cosas no solicitadas.
- No refactor masivo sin pedido explícito.
- No introducir mejoras “porque sí”.

---

## 14. Manejo de ambigüedades

Ante cualquiera de estos casos:
- falta de especificación
- conflicto entre documentos
- decisión no documentada

El implementador debe:
1. detener la ejecución
2. registrar el bloqueo en `implementation-log.md`
3. solicitar aclaración explícita

---

## 15. Principio final

> El implementador ejecuta.  
> Las decisiones se toman fuera del código.  
> El control vive en los archivos.
