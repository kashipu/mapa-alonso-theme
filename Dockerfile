# ========================================
# WordPress FSE Theme - Dockerfile
# Para despliegue en Dokploy (dev y prod)
# ========================================

FROM wordpress:latest

# Metadatos
LABEL maintainer="tu-email@ejemplo.com"
LABEL description="WordPress FSE Theme con Tailwind CSS"

# ========================================
# INSTALAR NODE.JS
# Necesario para compilar Tailwind CSS
# ========================================
RUN curl -fsSL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get install -y nodejs \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# Verificar instalación de Node
RUN node --version && npm --version

# ========================================
# COPIAR PROYECTO
# ========================================
# Copiar todo el código al directorio de WordPress
COPY . /var/www/html/

# ========================================
# COMPILAR ASSETS DEL TEMA
# ========================================
WORKDIR /var/www/html/wp-content/themes/fse-theme

# Instalar dependencias (solo producción)
RUN npm ci --only=production

# Compilar CSS de Tailwind
RUN npm run build

# Limpiar node_modules para reducir tamaño de imagen (opcional)
# Descomentar si no necesitas node_modules en runtime
# RUN rm -rf node_modules

# ========================================
# CONFIGURAR PERMISOS
# ========================================
WORKDIR /var/www/html

# Dar permisos correctos a WordPress
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html

# Permisos específicos para directorios que WordPress necesita escribir
RUN mkdir -p /var/www/html/wp-content/uploads \
    && chown -R www-data:www-data /var/www/html/wp-content/uploads \
    && chmod -R 775 /var/www/html/wp-content/uploads

# ========================================
# EXPONER PUERTO
# ========================================
EXPOSE 80

# ========================================
# HEALTHCHECK
# ========================================
HEALTHCHECK --interval=30s --timeout=3s --start-period=40s --retries=3 \
  CMD curl -f http://localhost/ || exit 1

# ========================================
# COMANDO DE INICIO
# ========================================
# Usar el entrypoint de la imagen base de WordPress
CMD ["apache2-foreground"]
