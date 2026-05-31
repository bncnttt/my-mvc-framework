<?php
namespace Core\Database;

class QueryBuilder
{
    public function __construct(private readonly Connection $connection) {}

    public function all(string $table): array
    {
        $stmt = $this->connection->pdo()->query("SELECT * FROM `{$table}` ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    public function find(string $table, int|string $id): ?array
    {
        $stmt = $this->connection->pdo()->prepare(
            "SELECT * FROM `{$table}` WHERE id = :id"
        );
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function insert(string $table, array $data): void
    {
        $cols = implode(', ', array_map(fn($k) => "`{$k}`", array_keys($data)));
        $vals = implode(', ', array_map(fn($k) => ":{$k}", array_keys($data)));
        $this->connection->pdo()
            ->prepare("INSERT INTO `{$table}` ({$cols}) VALUES ({$vals})")
            ->execute($data);
    }

    public function update(string $table, int|string $id, array $data): void
    {
        $sets = implode(', ', array_map(fn($k) => "`{$k}` = :{$k}", array_keys($data)));
        $data['id'] = $id;
        $this->connection->pdo()
            ->prepare("UPDATE `{$table}` SET {$sets} WHERE id = :id")
            ->execute($data);
    }

    public function delete(string $table, int|string $id): void
    {
        $this->connection->pdo()
            ->prepare("DELETE FROM `{$table}` WHERE id = :id")
            ->execute(['id' => $id]);
    }
}
