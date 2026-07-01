<?php
class DB
{
    private static ?DB $instancia = null;
    private PDO $pdo;

    private function __construct()
    {
        $config = require __DIR__ . '/../../config.php';

        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=%s',
            $config['host'],
            $config['puerto'],
            $config['dbname'],
            $config['charset']
        );

        $opciones = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        $this->pdo = new PDO($dsn, $config['usuario'], $config['clave'], $opciones);
    }

    // Patron singleton: una sola conexion compartida por peticion.
    public static function obtener(): DB
    {
        if (self::$instancia === null) {
            self::$instancia = new self();
        }
        return self::$instancia;
    }

    // SELECT seguro: retorna todas las filas como arreglo asociativo.
    public function query(string $sql, array $params = []): array
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    // INSERT seguro: retorna el id autogenerado.
    public function insertSeguro(string $sql, array $params = []): int
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return (int) $this->pdo->lastInsertId();
    }

    // UPDATE/DELETE seguro: retorna la cantidad de filas afectadas.
    public function updateSeguro(string $sql, array $params = []): int
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->rowCount();
    }
}
