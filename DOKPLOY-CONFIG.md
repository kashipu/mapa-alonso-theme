# Configuración de Ambientes en Dokploy

Este documento describe cómo configurar los ambientes **dev** y **prod** en Dokploy según la estrategia definida en [docs/environments.md](docs/environments.md).

---

## Estrategia de Ambientes

Según [docs/environments.md](docs/environments.md):

```
local → develop branch → dev.tusitio.com → main branch → tusitio.com
```

- **local**: Desarrollo activo (localhost con `.env.local`)
- **dev**: Validación funcional (rama `develop` en GitHub → Dokploy)
- **prod**: Producción estable (rama `main` en GitHub → Dokploy)

---

## Configuración de Aplicaciones en Dokploy

### 1. Aplicación DEV

**Configuración General:**
- **Nombre**: `wordpress-fse-dev`
- **Repositorio**: Tu repositorio en GitHub
- **Branch**: `develop`
- **Auto-deploy**: ✅ Habilitado (despliegue automático al hacer push a `develop`)
- **Dominio**: `dev.tusitio.com`

**Variables de Entorno (Environment Variables):**

```env
# AMBIENTE
APP_ENV=dev
WP_ENVIRONMENT_TYPE=development

# BASE DE DATOS
# Configurar según tu base de datos en Dokploy
DB_NAME=wordpress_dev
DB_USER=tu_usuario_db_dev
DB_PASSWORD=tu_password_seguro_dev
DB_HOST=tu_host_db
DB_CHARSET=utf8mb4
DB_COLLATE=
DB_PREFIX=wp_

# URLS
WP_HOME=https://dev.tusitio.com
WP_SITEURL=https://dev.tusitio.com

# CLAVES DE SEGURIDAD - DEV
# Generar en: https://api.wordpress.org/secret-key/1.1/salt/
# IMPORTANTE: Usar claves ÚNICAS para dev
AUTH_KEY='genera-clave-unica-dev-1'
SECURE_AUTH_KEY='genera-clave-unica-dev-2'
LOGGED_IN_KEY='genera-clave-unica-dev-3'
NONCE_KEY='genera-clave-unica-dev-4'
AUTH_SALT='genera-clave-unica-dev-5'
SECURE_AUTH_SALT='genera-clave-unica-dev-6'
LOGGED_IN_SALT='genera-clave-unica-dev-7'
NONCE_SALT='genera-clave-unica-dev-8'

# DEBUG (habilitado en dev)
WP_DEBUG=true
WP_DEBUG_DISPLAY=false
WP_DEBUG_LOG=true
SCRIPT_DEBUG=false

# PERFORMANCE
WP_CACHE=true

# MEMORIA
WP_MEMORY_LIMIT=256M
WP_MAX_MEMORY_LIMIT=512M

# ACTUALIZACIONES
AUTOMATIC_UPDATER_DISABLED=true
WP_AUTO_UPDATE_CORE=false

# FILE SYSTEM
FS_METHOD=direct

# SEGURIDAD
DISALLOW_FILE_EDIT=true
# DISALLOW_FILE_MODS=false
```

---

### 2. Aplicación PROD

**Configuración General:**
- **Nombre**: `wordpress-fse-prod`
- **Repositorio**: Tu repositorio en GitHub
- **Branch**: `main` (o tags como `v1.0.0`)
- **Auto-deploy**: ❌ Deshabilitado (despliegue manual para control total)
- **Dominio**: `tusitio.com` y `www.tusitio.com`

**Variables de Entorno (Environment Variables):**

```env
# AMBIENTE
APP_ENV=prod
WP_ENVIRONMENT_TYPE=production

# BASE DE DATOS
# Configurar según tu base de datos en Dokploy
DB_NAME=wordpress_prod
DB_USER=tu_usuario_db_prod
DB_PASSWORD=tu_password_muy_seguro_prod
DB_HOST=tu_host_db
DB_CHARSET=utf8mb4
DB_COLLATE=
DB_PREFIX=wp_

# URLS
WP_HOME=https://tusitio.com
WP_SITEURL=https://tusitio.com

# CLAVES DE SEGURIDAD - PROD
# Generar en: https://api.wordpress.org/secret-key/1.1/salt/
# IMPORTANTE: Usar claves COMPLETAMENTE DIFERENTES a dev
AUTH_KEY='genera-clave-unica-prod-1'
SECURE_AUTH_KEY='genera-clave-unica-prod-2'
LOGGED_IN_KEY='genera-clave-unica-prod-3'
NONCE_KEY='genera-clave-unica-prod-4'
AUTH_SALT='genera-clave-unica-prod-5'
SECURE_AUTH_SALT='genera-clave-unica-prod-6'
LOGGED_IN_SALT='genera-clave-unica-prod-7'
NONCE_SALT='genera-clave-unica-prod-8'

# DEBUG (deshabilitado en prod)
WP_DEBUG=false
WP_DEBUG_DISPLAY=false
WP_DEBUG_LOG=false
SCRIPT_DEBUG=false

# PERFORMANCE (optimizado)
WP_CACHE=true

# MEMORIA
WP_MEMORY_LIMIT=256M
WP_MAX_MEMORY_LIMIT=512M

# ACTUALIZACIONES
AUTOMATIC_UPDATER_DISABLED=false
WP_AUTO_UPDATE_CORE=minor

# FILE SYSTEM
FS_METHOD=direct

# SEGURIDAD (máxima en prod)
DISALLOW_FILE_EDIT=true
DISALLOW_FILE_MODS=true
```

---

## Dockerfile para Dokploy

El proyecto debe incluir un `Dockerfile` que compile los assets del tema. Ejemplo básico:

```dockerfile
FROM wordpress:latest

# Instalar Node.js para compilar Tailwind
RUN curl -fsSL https://deb.nodesource.com/setup_20.x | bash -
RUN apt-get install -y nodejs

# Copiar el proyecto
COPY . /var/www/html

# Compilar assets del tema
WORKDIR /var/www/html/wp-content/themes/fse-theme
RUN npm ci --only=production
RUN npm run build

# Volver al directorio raíz
WORKDIR /var/www/html

# Configurar permisos
RUN chown -R www-data:www-data /var/www/html

# Exponer puerto
EXPOSE 80
```

---

## Build Commands (Opcional)

Si usas build commands en Dokploy en lugar de Dockerfile:

```bash
# Instalar dependencias del tema
cd wp-content/themes/fse-theme
npm ci --only=production

# Compilar CSS de Tailwind
npm run build
```

---

## Flujo de Despliegue

### A Desarrollo (dev)

1. Trabajar en feature branch localmente: `feature/nueva-caracteristica`
2. Hacer commit y push a GitHub
3. Crear Pull Request hacia `develop`
4. Hacer merge a `develop`
5. **Dokploy despliega automáticamente** a `dev.tusitio.com`
6. Validar funcionalidad y visualización en dev

### A Producción (prod)

1. Una vez validado en dev, crear Pull Request de `develop` → `main`
2. Hacer merge a `main` (o crear tag `v1.0.0`)
3. **Desplegar manualmente** en Dokploy (no auto-deploy)
4. Validar en producción

### Rollback

Si hay un problema en producción:

1. En Dokploy, redeplegar un tag previo estable (ej: `v0.9.0`)
2. O hacer revert del commit en `main` y redeplegar
3. **NUNCA** hacer hotfixes directamente en producción
4. Todos los fixes deben pasar por `develop` → `dev` → validación → `main` → `prod`

---

## Diferencias entre Ambientes

| Característica | local | dev | prod |
|---------------|-------|-----|------|
| **Branch** | - | `develop` | `main` o tag |
| **Dominio** | localhost:8000 | dev.tusitio.com | tusitio.com |
| **WP_DEBUG** | true | true | false |
| **WP_DEBUG_DISPLAY** | true | false | false |
| **WP_DEBUG_LOG** | true | true | false |
| **WP_CACHE** | false | true | true |
| **Auto-deploy** | - | ✅ Sí | ❌ No |
| **DISALLOW_FILE_MODS** | false | false | true |

---

## Seguridad y Mejores Prácticas

### ✅ Hacer

- Generar claves de seguridad únicas para cada ambiente
- Usar contraseñas diferentes para BD de dev y prod
- Mantener `WP_DEBUG=false` en producción
- Activar `DISALLOW_FILE_MODS=true` en producción
- Usar HTTPS en dev y prod (configurado en Dokploy)
- Mantener backups regulares de la base de datos de producción

### ❌ No Hacer

- **NUNCA** commitear `.env.local` o archivos con credenciales reales
- **NUNCA** usar las mismas claves de seguridad en dev y prod
- **NUNCA** hacer cambios directos en producción sin pasar por dev
- **NUNCA** saltarse el ambiente dev
- **NUNCA** exponer información de debug en producción

---

## Checklist de Configuración Inicial

### Dev Environment

- [ ] Crear aplicación en Dokploy
- [ ] Configurar repositorio GitHub
- [ ] Setear branch a `develop`
- [ ] Habilitar auto-deploy
- [ ] Configurar dominio `dev.tusitio.com`
- [ ] Agregar todas las variables de entorno
- [ ] Generar claves de seguridad únicas
- [ ] Configurar base de datos
- [ ] Hacer primer deploy
- [ ] Verificar que el sitio carga correctamente
- [ ] Verificar que Tailwind está compilado
- [ ] Configurar SSL/HTTPS

### Prod Environment

- [ ] Crear aplicación en Dokploy
- [ ] Configurar repositorio GitHub
- [ ] Setear branch a `main`
- [ ] **Deshabilitar** auto-deploy
- [ ] Configurar dominio `tusitio.com`
- [ ] Agregar todas las variables de entorno
- [ ] Generar claves de seguridad únicas (diferentes a dev)
- [ ] Configurar base de datos (servidor separado recomendado)
- [ ] Configurar SSL/HTTPS
- [ ] Configurar backups automáticos
- [ ] Hacer primer deploy manual
- [ ] Verificar que el sitio carga correctamente
- [ ] Verificar performance (PageSpeed >= 90)

---

## Soporte y Referencias

- **Documentación de ambientes**: [docs/environments.md](docs/environments.md)
- **Arquitectura técnica**: [docs/architecture.md](docs/architecture.md)
- **Constraints del proyecto**: [docs/constraints.md](docs/constraints.md)
- **Generar claves de seguridad**: https://api.wordpress.org/secret-key/1.1/salt/
- **Documentación Dokploy**: https://docs.dokploy.com/

---

## Principios Clave

> **Un solo Dockerfile para todos los ambientes**

> **Las diferencias se manejan por variables de entorno**

> **GitHub es la fuente de verdad del código**

> **La promoción es un acto consciente, no automático**

> **Producción solo recibe código validado en dev**
