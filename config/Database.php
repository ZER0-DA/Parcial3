<?php

class Database
{
    private static string $host   = '127.0.0.1';
    private static string $dbname = 'itech_contrataciones';
    private static string $user   = 'root';
    private static string $pass   = ''; 
    private static string $charset = 'utf8mb4';

    private static ?PDO $conexion = null;

    // Evita que se instancie la clase (todo es estático)
    private function __construct() {}

    public static function getConexion(): PDO
    {
        if (self::$conexion === null) {
            $dsn = "mysql:host=" . self::$host . ";dbname=" . self::$dbname . ";charset=" . self::$charset;

            $opciones = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            try {
                self::$conexion = new PDO($dsn, self::$user, self::$pass, $opciones);
            } catch (PDOException $e) {
                die("Error de conexión: " . $e->getMessage());
            }
        }

        return self::$conexion;
    }

    // Ejecuta INSERT / UPDATE / DELETE. Devuelve filas afectadas.
    public static function ejecutar(string $sql, array $params = []): int
    {
        $stmt = self::getConexion()->prepare($sql);
        $stmt->execute($params);
        return $stmt->rowCount();
    }

    // Ejecuta INSERT y devuelve el último ID autogenerado
    public static function insertar(string $sql, array $params = []): string
    {
        $stmt = self::getConexion()->prepare($sql);
        $stmt->execute($params);
        return self::getConexion()->lastInsertId();
    }

    // Devuelve todas las filas de un SELECT
    public static function obtenerTodos(string $sql, array $params = []): array
    {
        $stmt = self::getConexion()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    // Devuelve una sola fila de un SELECT
    public static function obtenerUno(string $sql, array $params = []): array|false
    {
        $stmt = self::getConexion()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch();
    }
}