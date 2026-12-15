<?php

/**
 * Configuración de Base de Datos
 *
 * Este archivo maneja la conexión al servidor de base de datos PostgreSQL.
 * Demuestra la parte SERVIDOR de la arquitectura Cliente-Servidor.
 */

class Database
{
    /** @var Database|null */
    private static $instance = null;

    /** @var PDO */
    private $connection;

    /**
     * Constructor privado para implementar patrón Singleton.
     * Permite configurar credenciales mediante variables de entorno del servidor.
     */
    private function __construct()
    {
        $host = getenv('DB_HOST') !== false ? (string) getenv('DB_HOST') : 'localhost';
        $name = getenv('DB_NAME') !== false ? (string) getenv('DB_NAME') : 'gimnasio_db';
        $user = getenv('DB_USER') !== false ? (string) getenv('DB_USER') : 'postgres';
        $pass = getenv('DB_PASS') !== false ? (string) getenv('DB_PASS') : '';
        $port = getenv('DB_PORT') !== false ? (string) getenv('DB_PORT') : '5432';

        try {
            $dsn = sprintf('pgsql:host=%s;port=%s;dbname=%s', $host, $port, $name);
            $this->connection = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $e) {
            $safeMsg = htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
            die('Error de conexión al servidor de base de datos: ' . $safeMsg);
        }
    }

    /**
     * Obtiene la instancia única de la conexión (Singleton)
     *
     * @return Database Instancia de la conexión
     */
    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Obtiene la conexión PDO
     *
     * @return PDO Conexión a la base de datos
     */
    public function getConnection(): PDO
    {
        return $this->connection;
    }

    /**
     * Previene la clonación de la instancia
     */
    private function __clone()
    {
    }

    /**
     * Previene la deserialización de la instancia
     *
     * @throws Exception
     */
    public function __wakeup(): void
    {
        throw new Exception('Cannot unserialize singleton');
    }
}
