# Setup del Proyecto - WordPress FSE Theme

Guía rápida para configurar el proyecto localmente y desplegarlo en Dokploy.

---

## 📋 Requisitos Previos

- PHP 8.0+
- Node.js 20+
- npm o yarn
- Git
- Docker (para despliegue)

---

## 🚀 Setup Local

### 1. Clonar el repositorio

```bash
git clone <tu-repo-url>
cd fse-testing
```

### 2. Configurar variables de entorno

```bash
# Copiar el template de variables de entorno
cp .env.example .env.local

# Editar .env.local con tus valores locales
nano .env.local  # o usar tu editor preferido
```

**Importante**: Edita `.env.local` y configura:
- Base de datos local (o usa SQLite)
- Genera claves de seguridad en: https://api.wordpress.org/secret-key/1.1/salt/

### 3. Instalar dependencias del tema

```bash
cd wp-content/themes/fse-theme
npm install
```

### 4. Compilar assets (Tailwind CSS)

```bash
npm run build
```

### 5. Levantar WordPress localmente

Puedes usar:

**Opción A: PHP Built-in Server**
```bash
php -S localhost:8000
```

**Opción B: Docker Compose (si lo tienes configurado)**
```bash
docker-compose up
```

**Opción C: XAMPP/MAMP/Local**
- Configurar virtual host apuntando a este directorio
- Asegurarte que `.env.local` esté configurado

### 6. Acceder al sitio

- Frontend: http://localhost:8000
- Admin: http://localhost:8000/wp-admin

---

## 🏗️ Estructura de Ambientes

| Ambiente | Branch | URL | Auto-deploy | Uso |
|----------|--------|-----|-------------|-----|
| **local** | - | localhost:8000 | - | Desarrollo diario |
| **dev** | `develop` | dev.tusitio.com | ✅ Sí | Validación pre-producción |
| **prod** | `main` | tusitio.com | ❌ No | Producción estable |

---

## 🔄 Flujo de Trabajo Git

### Desarrollo de una nueva feature

```bash
# 1. Crear branch desde develop
git checkout develop
git pull origin develop
git checkout -b feature/nombre-feature

# 2. Hacer cambios, commits
git add .
git commit -m "feat: descripción del cambio"

# 3. Push a GitHub
git push origin feature/nombre-feature

# 4. Crear Pull Request hacia develop en GitHub

# 5. Merge a develop → se despliega automáticamente a dev.tusitio.com

# 6. Validar en dev

# 7. Crear Pull Request de develop → main

# 8. Merge a main → desplegar manualmente en prod
```

---

## 📦 Despliegue en Dokploy

Ver [DOKPLOY-CONFIG.md](DOKPLOY-CONFIG.md) para instrucciones detalladas.

### Resumen rápido:

**Dev Environment:**
- Branch: `develop`
- Auto-deploy: Habilitado
- Variables de entorno: Ver DOKPLOY-CONFIG.md sección "Aplicación DEV"

**Prod Environment:**
- Branch: `main` o tags
- Auto-deploy: Deshabilitado (manual)
- Variables de entorno: Ver DOKPLOY-CONFIG.md sección "Aplicación PROD"

---

## 🛠️ Scripts del Tema

En `wp-content/themes/fse-theme`:

```bash
# Compilar CSS para producción
npm run build

# Modo desarrollo (watch)
npm run dev

# Limpiar build
npm run clean
```

---

## 📁 Archivos Importantes

| Archivo | Propósito | Commitear |
|---------|-----------|-----------|
| `.env.example` | Template de variables de entorno | ✅ Sí |
| `.env.local` | Variables locales (con valores reales) | ❌ No |
| `wp-config.php` | Config dinámica de WordPress | ✅ Sí (es seguro) |
| `Dockerfile` | Build para Dokploy | ✅ Sí |
| `.gitignore` | Archivos a excluir de Git | ✅ Sí |
| `DOKPLOY-CONFIG.md` | Guía de configuración Dokploy | ✅ Sí |

---

## 🔐 Seguridad

### ✅ Hacer:
- Generar claves únicas por ambiente
- Mantener `.env.local` fuera de Git
- Usar contraseñas fuertes para bases de datos
- Activar HTTPS en dev y prod

### ❌ No Hacer:
- Commitear archivos `.env` con valores reales
- Usar las mismas claves en dev y prod
- Saltarse el ambiente dev
- Hacer cambios directos en producción

---

## 📚 Documentación

- [CLAUDE.md](CLAUDE.md) - Instrucciones para desarrollo con Claude
- [DOKPLOY-CONFIG.md](DOKPLOY-CONFIG.md) - Configuración de ambientes Dokploy
- [docs/environments.md](docs/environments.md) - Estrategia de ambientes
- [docs/architecture.md](docs/architecture.md) - Arquitectura técnica
- [docs/specifications.md](docs/specifications.md) - Especificaciones funcionales
- [docs/constraints.md](docs/constraints.md) - Restricciones del proyecto

---

## 🐛 Troubleshooting

### El tema no se ve (sin estilos)

```bash
cd wp-content/themes/fse-theme
npm run build
```

### Variables de entorno no se cargan

Verificar que `.env.local` existe y tiene el formato correcto:
```env
VARIABLE=valor
# Sin espacios alrededor del =
# Sin comillas extras
```

### Error de permisos en Dokploy

Asegurarse que el Dockerfile configura los permisos correctamente:
```dockerfile
RUN chown -R www-data:www-data /var/www/html
```

---

## 📞 Soporte

Para preguntas o issues, revisar primero la documentación en `/docs`.

---

## 🎯 Checklist de Setup Inicial

- [ ] Clonar repositorio
- [ ] Copiar `.env.example` a `.env.local`
- [ ] Editar `.env.local` con valores locales
- [ ] Generar claves de seguridad únicas
- [ ] Instalar dependencias: `npm install` en el tema
- [ ] Compilar assets: `npm run build`
- [ ] Levantar servidor local
- [ ] Acceder a WordPress y activar tema `fse-theme`
- [ ] Configurar Dokploy para dev (branch `develop`)
- [ ] Configurar Dokploy para prod (branch `main`)
- [ ] Hacer primer commit y push
- [ ] Validar deploy en dev
- [ ] Configurar SSL/HTTPS en Dokploy
