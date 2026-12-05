<?php
/**
 * Conexión a la base de datos con PDO.
 * Centraliza los atributos adecuados para producción (excepciones, tiempo máximo de conexión, consultas preparadas reales).
 * No hace falta modificarla en esta práctica: se instancia con la configuración que devuelve Config::load().
 *
 * Esta clase sabe hablar con DOS motores distintos, según el valor de $cfg['driver']:
 *   - 'mysql' (valor por defecto): el contenedor MySQL local de la parte A.
 *   - 'pgsql': la base de datos PostgreSQL gestionada de Render, en la parte B.
 * Así, el mismo código conecta con cualquiera de los dos sin cambiar ni una línea de este
 * archivo: lo único que cambia es qué variables de entorno le pasamos desde fuera.
 */
class Database
{
    public static function connect(array $cfg): PDO
    {
        $driver = $cfg['driver'] ?? 'mysql';

        if ($driver === 'pgsql') {
            // PostgreSQL (el servicio gestionado de Render). Render exige conexión
            // cifrada: "sslmode=require" la activa directamente en el DSN, sin
            // necesitar ningún archivo de certificado aparte.
            $dsn = "pgsql:host={$cfg['host']};port={$cfg['port']};dbname={$cfg['name']};sslmode=require";
        } else {
            // MySQL / MariaDB (el contenedor local de la parte A).
            $dsn = "mysql:host={$cfg['host']};port={$cfg['port']};dbname={$cfg['name']};charset=utf8mb4";
        }

        $opciones = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_TIMEOUT => 5,
        ];

        // Algunos proveedores de MySQL/MariaDB en la nube exigen una conexión cifrada (TLS)
        // mediante un certificado concreto. Si el tuyo lo exige, define DB_SSL_CA con su ruta.
        // (Con PostgreSQL en Render no hace falta: el cifrado ya se activa arriba, en el DSN.)
        if ($driver !== 'pgsql') {
            $ca = getenv('DB_SSL_CA');
            if ($ca) {
                $opciones[PDO::MYSQL_ATTR_SSL_CA] = $ca;
            }
        }

        return new PDO($dsn, $cfg['user'], $cfg['pass'], $opciones);
    }
}
