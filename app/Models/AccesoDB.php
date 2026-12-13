<?php
namespace App\Models;

use PDO;

/**
 * Summary of AccesoDB
 */
class AccesoDB
{
    /**
     * Summary of pdo
     * @var PDO
     */
    private PDO $pdo;
    /**
     * Summary of instancia
     * @var 
     */
    private static ?AccesoDB $instancia = null;
    /**
     * Summary of __construct
     */
    private function __construct()
    {
        $host = getenv('DB_HOST');
        $puerto = getenv('DB_PORT');
        $base = getenv('DB_DATABASE');
        $user = getenv('DB_USERNAME');
        $pass = getenv('DB_PASSWORD');
        $dsn = "mysql:host=$host;port=$puerto;dbname=$base;charset=utf8mb4";
        $this->pdo = new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
        ]);
    }
    /**
     * Summary of getInstance
     * @return AccesoDB|null
     */
    public static function getInstance(): AccesoDB
    {
        if (self::$instancia === null) {
            self::$instancia = new AccesoDB();
        }
        return self::$instancia;
    }
    /**
     * Summary of conexion
     * @return PDO
     */
    public function conexion(): PDO
    {
        return $this->pdo;
    }
    /**
     * Summary of __clone
     * @return void
     */
    private function __clone()
    {
    }
    /**
     * Summary of __wakeup
     * @throws \RuntimeException
     * @return never
     */
    public function __wakeup(): void
    {
        throw new \RuntimeException('wakeup de la clase de acceso a la bd');
    }
}