<?php
namespace Core\Database;

use PDO;

class Connection
{
    private ?PDO $pdo = null;

    public function __construct(
        private readonly DatabaseDriver $driver,
        private readonly array $config
    ) {}

    public function pdo(): PDO
    {
        if ($this->pdo === null) {
            $this->pdo = $this->driver->connect($this->config);
        }
        return $this->pdo;
    }
}
