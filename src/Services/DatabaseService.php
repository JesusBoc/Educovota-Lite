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

    public function fetchAll(){
        $stmt = $this->db->query(
            "SELECT * FROM {$this->tableName}"
        );

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
