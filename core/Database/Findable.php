<?php
namespace Core\Database;

interface Findable
{
    public static function all(): array;
    public static function find(int|string $id): ?static;
}
