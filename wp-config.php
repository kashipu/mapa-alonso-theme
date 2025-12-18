<?php
/**
 * WordPress Configuration - Environment-based
 *
 * Este wp-config.php lee configuración desde variables de entorno
 * permitiendo un único archivo para todos los ambientes (local, dev, prod)
 *
 * Basado en la estrategia definida en docs/environments.md
 *
 * @package WordPress
 */

// ========================================
// CARGAR VARIABLES DE ENTORNO
// ========================================
// Para ambiente local, cargar desde archivo .env.local
if (file_exists(__DIR__ . '/.env.local')) {
    $env_file = __DIR__ . '/.env.local';
    if (file_exists($env_file)) {
        $lines = file($env_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            // Ignorar comentarios y líneas vacías
            if (strpos(trim($line), '#') === 0) continue;

            // Parsear variable=valor
            if (strpos($line, '=') !== false) {
                list($name, $value) = explode('=', $line, 2);
                $name = trim($name);
                $value = trim($value);

                // Remover comillas si existen
                $value = trim($value, '"\'');

                // Solo setear si no existe ya en el entorno
                if (!getenv($name)) {
                    putenv("$name=$value");
                    $_ENV[$name] = $value;
                    $_SERVER[$name] = $value;
                }
            }
        }
    }
}

// Helper function para obtener variables de entorno con fallback
function env($key, $default = null) {
    $value = getenv($key);
    if ($value === false) {
        return $default;
    }

    // Convertir strings booleanos
    switch (strtolower($value)) {
        case 'true':
        case '(true)':
            return true;
        case 'false':
        case '(false)':
            return false;
        case 'empty':
        case '(empty)':
            return '';
        case 'null':
        case '(null)':
            return null;
    }

    return $value;
}

// ========================================
// DATABASE SETTINGS
// ========================================
define('DB_NAME', env('DB_NAME', 'wordpress'));
define('DB_USER', env('DB_USER', 'root'));
define('DB_PASSWORD', env('DB_PASSWORD', ''));
define('DB_HOST', env('DB_HOST', 'localhost'));
define('DB_CHARSET', env('DB_CHARSET', 'utf8mb4'));
define('DB_COLLATE', env('DB_COLLATE', ''));

// Database table prefix
$table_prefix = env('DB_PREFIX', 'wp_');

// ========================================
// AUTHENTICATION KEYS AND SALTS
// ========================================
define('AUTH_KEY',         env('AUTH_KEY', 'put your unique phrase here'));
define('SECURE_AUTH_KEY',  env('SECURE_AUTH_KEY', 'put your unique phrase here'));
define('LOGGED_IN_KEY',    env('LOGGED_IN_KEY', 'put your unique phrase here'));
define('NONCE_KEY',        env('NONCE_KEY', 'put your unique phrase here'));
define('AUTH_SALT',        env('AUTH_SALT', 'put your unique phrase here'));
define('SECURE_AUTH_SALT', env('SECURE_AUTH_SALT', 'put your unique phrase here'));
define('LOGGED_IN_SALT',   env('LOGGED_IN_SALT', 'put your unique phrase here'));
define('NONCE_SALT',       env('NONCE_SALT', 'put your unique phrase here'));

// ========================================
// WORDPRESS URLS
// ========================================
if (env('WP_HOME')) {
    define('WP_HOME', env('WP_HOME'));
}
if (env('WP_SITEURL')) {
    define('WP_SITEURL', env('WP_SITEURL'));
}

// ========================================
// ENVIRONMENT TYPE
// ========================================
define('WP_ENVIRONMENT_TYPE', env('WP_ENVIRONMENT_TYPE', 'production'));

// ========================================
// DEBUG SETTINGS
// ========================================
define('WP_DEBUG', env('WP_DEBUG', false));
define('WP_DEBUG_DISPLAY', env('WP_DEBUG_DISPLAY', false));
define('WP_DEBUG_LOG', env('WP_DEBUG_LOG', false));
define('SCRIPT_DEBUG', env('SCRIPT_DEBUG', false));

// ========================================
// PERFORMANCE AND CACHE
// ========================================
define('WP_CACHE', env('WP_CACHE', false));

// ========================================
// MEMORY LIMITS
// ========================================
define('WP_MEMORY_LIMIT', env('WP_MEMORY_LIMIT', '256M'));
define('WP_MAX_MEMORY_LIMIT', env('WP_MAX_MEMORY_LIMIT', '512M'));

// ========================================
// AUTOMATIC UPDATES
// ========================================
define('AUTOMATIC_UPDATER_DISABLED', env('AUTOMATIC_UPDATER_DISABLED', false));
define('WP_AUTO_UPDATE_CORE', env('WP_AUTO_UPDATE_CORE', 'minor'));

// ========================================
// FILE SYSTEM
// ========================================
define('FS_METHOD', env('FS_METHOD', 'direct'));

// ========================================
// SECURITY SETTINGS
// ========================================
define('DISALLOW_FILE_EDIT', env('DISALLOW_FILE_EDIT', true));

if (env('DISALLOW_FILE_MODS')) {
    define('DISALLOW_FILE_MODS', env('DISALLOW_FILE_MODS', false));
}

// ========================================
// CUSTOM VALUES
// ========================================
// Forzar SSL en admin (recomendado para dev y prod)
if (env('WP_ENVIRONMENT_TYPE') !== 'local' && env('WP_ENVIRONMENT_TYPE') !== 'development') {
    define('FORCE_SSL_ADMIN', true);
}

// ========================================
// WORDPRESS ABSOLUTE PATH
// ========================================
if (!defined('ABSPATH')) {
    define('ABSPATH', __DIR__ . '/');
}

// ========================================
// SETUP WORDPRESS
// ========================================
require_once ABSPATH . 'wp-settings.php';
