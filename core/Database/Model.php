<?php
namespace Core\Database;

abstract class Model implements Findable, Persistable
{
    protected static string $table = '';
    protected static ?QueryBuilder $qb = null;

    public static function setQueryBuilder(QueryBuilder $qb): void
    {
        static::$qb = $qb;
    }

    public static function all(): array
    {
        return static::$qb->all(static::$table);
    }

    public static function find(int|string $id): ?static
    {
        $row = static::$qb->find(static::$table, $id);
        return $row ? static::hydrate($row) : null;
    }

    abstract protected static function hydrate(array $data): static;
    abstract public function toArray(): array;

    public function save(): void
    {
        $data = $this->toArray();
        $id   = $data['id'] ?? null;
        unset($data['id']);

        if ($id) {
            static::$qb->update(static::$table, $id, $data);
        } else {
            static::$qb->insert(static::$table, $data);
        }
    }

    public function delete(): void
    {
        static::$qb->delete(static::$table, $this->toArray()['id']);
    }
}
