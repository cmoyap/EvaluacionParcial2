<?php
/**
 * Conexión a la base de datos PostgreSQL mediante PDO.
 * Los valores se pueden sobrescribir con variables de entorno,
 * lo que permite usar el mismo código dentro y fuera de Docker.
 */

define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_PUERTO', (int) (getenv('DB_PUERTO') ?: 5432));
define('DB_NOMBRE', getenv('DB_NOMBRE') ?: 'gestion_ventas');
define('DB_USUARIO', getenv('DB_USUARIO') ?: 'postgres');
define('DB_CLAVE', getenv('DB_CLAVE') ?: 'postgres');

/**
 * Devuelve la conexión PDO (se crea una sola vez por petición).
 */
function conexion(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $dsn = sprintf(
            'pgsql:host=%s;port=%d;dbname=%s',
            DB_HOST,
            DB_PUERTO,
            DB_NOMBRE
        );

        try {
            $pdo = new PDO($dsn, DB_USUARIO, DB_CLAVE, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            die('Error de conexión a la base de datos: ' . $e->getMessage());
        }
    }

    return $pdo;
}
