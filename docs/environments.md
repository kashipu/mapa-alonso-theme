# Ambientes del Proyecto

## 1. Propósito

Este documento define los **ambientes oficiales del proyecto**, su rol,
sus diferencias controladas y el **flujo correcto de promoción** entre ellos.

El objetivo es garantizar:
- estabilidad en producción
- validación previa en desarrollo
- despliegues reproducibles
- trazabilidad completa entre código y ambiente

Este documento **no ejecuta despliegues**, define el contrato.

---

## 2. Ambientes soportados

El proyecto soporta **tres ambientes explícitos**:

| Ambiente | Propósito | Dominio |
|--------|-----------|---------|
| local | Desarrollo activo | localhost |
| dev | Validación previa | dev.<dominio-principal> |
| prod | Producción | <dominio-principal> |

No existen ambientes implícitos ni alternativos.

---

## 3. Ambiente local

### Propósito
- Desarrollo diario
- Iteración rápida
- Pruebas funcionales iniciales

### Características
- Ejecutado mediante Docker local
- Puede usar:
  - volúmenes
  - hot reload
- No requiere SSL real
- No es accesible públicamente

### Restricciones
- No es fuente de verdad
- No se valida performance final
- No se promueve directamente a producción

---

## 4. Ambiente de desarrollo (dev)

### Propósito
- Validación funcional y visual
- Pruebas reales previas a producción
- Revisión de features completas

### Dominio
dev.<dominio-principal>


### Características
- Desplegado vía Dokploy
- Usa el mismo Dockerfile que producción
- Configuración por variables de entorno
- Accesible públicamente
- Refleja producción lo más fielmente posible

### Reglas
- Todo lo que llega a producción debe pasar primero por dev
- No se hacen cambios manuales en dev
- Dev no es un entorno experimental

---

## 5. Ambiente de producción (prod)

### Propósito
- Sitio público final
- Tráfico real
- Estabilidad prioritaria

### Dominio

<dominio-principal> ```
Características

Desplegado vía Dokploy

Usa imágenes previamente validadas en dev

Configuración por variables de entorno

Observabilidad y estabilidad priorizadas

Restricciones

No se prueban features nuevos

No se hacen cambios directos

No se salta el ambiente dev

6. Principio de configuración
Regla central

Un solo Dockerfile para todos los ambientes.

Las diferencias entre ambientes se manejan exclusivamente mediante:

variables de entorno

configuración externa en Dokploy

No se permiten Dockerfiles separados por ambiente.

7. Variables de entorno (conceptual)

Cada ambiente define sus propias variables, por ejemplo:

APP_ENV = local | dev | prod

WP_ENVIRONMENT_TYPE

WP_DEBUG

flags de cache, logging y optimización

Los valores concretos:

se definen en Dokploy

no se hardcodean en el repositorio

8. GitHub como eje del sistema

GitHub es la fuente de verdad del código y el mecanismo de promoción entre ambientes.

Principios

Todo despliegue proviene de GitHub.

No se despliega código local directamente.

Cada ambiente se asocia a una referencia Git explícita.

La promoción es un acto consciente, no automático.

9. Estrategia de ramas (branching)

Estrategia simple y controlada:

feature/*  → trabajo local
develop    → ambiente dev
main       → ambiente prod

Uso por ambiente
Ambiente	Referencia Git
dev	branch develop
prod	branch main o tag versionado
10. Relación GitHub → Dokploy

Dokploy se configura con dos aplicaciones separadas:

App DEV

Repositorio: GitHub

Branch: develop

Auto-deploy: habilitado

Dominio: dev.<dominio-principal>

App PROD

Repositorio: GitHub

Branch: main o tag

Auto-deploy: deshabilitado (recomendado)

Dominio: <dominio-principal>

Ambas apps:

usan el mismo Dockerfile

difieren solo en configuración

11. Flujo de promoción oficial

El flujo correcto es:

local
  ↓
commit en feature/*
  ↓
merge a develop
  ↓
Dokploy despliega automáticamente a dev
  ↓
validación funcional y visual
  ↓
merge a main o creación de tag
  ↓
Dokploy despliega a producción

Reglas

No hay promociones automáticas a prod

No se salta el ambiente dev

Producción solo recibe código validado

12. Versionado y releases

Producción puede desplegar:

branch main

o tags semánticos (ej. v1.0.0)

Los tags representan versiones estables.

Un rollback implica redeplegar un tag previo.

13. Rollback (conceptual)

En caso de incidente:

se redepliega una versión estable previa

no se corrige directamente en producción

los fixes pasan nuevamente por dev

14. Relación con el pipeline

Este documento define cómo funcionan los ambientes

El estado real vive en pipeline-state.json

El avance se documenta en docs/pipeline-process.md

La ejecución la realizan otros agentes

15. Fuente de verdad

Este documento es la fuente de verdad para la estrategia de ambientes y promoción.
Cualquier cambio debe reflejarse aquí antes de ejecutarse.