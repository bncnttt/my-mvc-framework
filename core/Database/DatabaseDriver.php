<?php
namespace Core\Database;

use PDO;

interface DatabaseDriver
{
    public function connect(array $config): PDO;
}
