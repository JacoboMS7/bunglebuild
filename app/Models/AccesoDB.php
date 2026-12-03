<?php
namespace App\Models;

use PDO;

class AccesoDB
{
    private PDO $pdo;
    private static ?AccesoDB $instancia = null;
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

    public static function getInstance(): AccesoDB
    {
        if (self::$instancia === null) {
            self::$instancia = new AccesoDB();
        }
        return self::$instancia;
    }
    public function conexion(): PDO
    {
        return $this->pdo;
    }
    private function __clone()
    {
    }
    public function __wakeup(): void
    {
        throw new \RuntimeException('wakeup de la clase de acceso a la bd');
    }
}