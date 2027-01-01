<?php

declare(strict_types=1);

namespace App\Core;

use PDO;
use PDOStatement;

abstract class Model
{
    protected PDO $db;

    public function __construct(?PDO $db = null)
    {
        $this->db = $db ?? Database::connection();
    }

    /**
     * Menjalankan prepared statement. Integer di-bind sebagai integer agar LIMIT/OFFSET valid.
     *
     * @param array<string, string|int|null> $params
     */
    protected function run(string $sql, array $params = []): PDOStatement
    {
        $statement = $this->db->prepare($sql);

        foreach ($params as $name => $value) {
            $type = match (true) {
                is_int($value) => PDO::PARAM_INT,
                $value === null => PDO::PARAM_NULL,
                default => PDO::PARAM_STR,
            };
            $statement->bindValue($name, $value, $type);
        }

        $statement->execute();

        return $statement;
    }
}
