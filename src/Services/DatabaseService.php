<?php

namespace App\Services;

use PDO;

abstract class DatabaseService
{
    protected string $tableName;
    protected PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function fetchAll()
    {
        $stmt = $this->db->query(
            "SELECT * FROM {$this->tableName}"
        );

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function get(int $id)
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM {$this->tableName}
            WHERE id = ?
            "
        );

        $stmt->execute(
            [$id]
        );

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
