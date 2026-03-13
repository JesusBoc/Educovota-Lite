<?php

namespace App\Services;

class CandidateService extends DatabaseService
{
    protected string $tableName = 'candidatos';

    public function fetchAll()
    {
        $data = parent::fetchAll();

        $candidates = [];
        foreach ($data as $row) {
            $id = (int) $row['id'];

            $candidates[$id] = [
                'categoria_id' => (int) $row['categoria_id'],
                'nombre' => (string) $row['nombre'],
            ];
        }

        return $candidates;
    }
}
