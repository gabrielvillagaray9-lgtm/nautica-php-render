<?php
/**
 * Configuración de la aplicación.
 *
 * Objetivo de la práctica: que EL MISMO CÓDIGO funcione en local y en producción.
 *   - En local, la configuración sale de config/config.ini.
 *   - En producción (Render), sale de variables de entorno (no hay credenciales en el repositorio).
 */
class Config
{
    private static ?array $datos = null;
    private static string $origen = '';

    /** Devuelve la configuración: host, port, name, user, pass y base_url. */
    public static function load(): array
    {
        if (self::$datos !== null) {
            return self::$datos;
        }

        
        // Si existe DB_HOST, utilizamos las variables de entorno.
        if (getenv('DB_HOST')) {
            self::$origen = 'variables de entorno';
            self::$datos = [
                'host' => getenv('DB_HOST'),
                'port' => getenv('DB_PORT') ?: '3306',
                'name' => getenv('DB_NAME') ?: '',
                'user' => getenv('DB_USER') ?: '',
                'pass' => getenv('DB_PASSWORD') ?: '',
                'driver' => getenv('DB_DRIVER') ?: 'mysql',
                'base_url' => getenv('BASE_URL') ?: '',
            ];

            return self::$datos;
        }


        $ini = parse_ini_file(__DIR__ . '/config.ini', true);
        self::$origen = 'config.ini';
        self::$datos = [
            'host' => $ini['database']['host'],
            'port' => $ini['database']['port'],
            'name' => $ini['database']['name'],
            'user' => $ini['database']['user'],
            'pass' => $ini['database']['pass'],
            // Motor de base de datos: 'mysql' (local) o 'pgsql' (Render, en producción).
            // Se admite que config.ini no tenga esta clave (los .ini antiguos de la parte A
            // no la llevaban), por eso el valor por defecto 'mysql' con el operador '??'.
            'driver' => $ini['database']['driver'] ?? 'mysql',
            'base_url' => $ini['app']['base_url'],
        ];
        return self::$datos;
    }

    /** De dónde se ha leído la configuración (para mostrarlo en la página). */
    public static function origen(): string
    {
        self::load();
        return self::$origen;
    }

    /** URL base terminada en «/», o cadena vacía si no hay (entonces las rutas son relativas). */
    public static function baseUrl(): string
    {
        $base = rtrim(self::load()['base_url'], '/');
        return $base === '' ? '' : $base . '/';
    }
}
