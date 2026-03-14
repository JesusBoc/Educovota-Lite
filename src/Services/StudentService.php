<?php

namespace App\Services;

use App\Models\Estudiante;
use Exception;
use PDO;

class StudentService extends DatabaseService
{
    protected string $tableName = 'estudiantes';

    public function fetchAll()
    {
        $data = parent::fetchAll();

        $students = [];
        foreach ($data as $student) {
            $students[] = new Estudiante(
                $student['id'],
                $student['nombres'],
                $student['apellidos'],
            );
        }

        return $students;
    }

    public function get(int $id){
        $data = parent::get($id);
        if($data){
            return new Estudiante(
                $id,
                $data['nombres'],
                $data['apellidos'],
            );
        }
        return false;
    }

    public function getById(int $id)
    {
        $stmt = $this->db->query(
            "SELECT * FROM {$this->tableName}
            WHERE identificacion = ?
            "
        );

        $stmt->execute(
            [$id]
        );

        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (count($data) > 1) {
            throw new Exception("Error, no deberia existir mas de un estudiante con la identificacion", 1);
        }

        if (count($data) === 0) {
            return false;
        }

        return new Estudiante(
            $data['id'],
            $data['nombres'],
            $data['apellidos'],
        );
    }

    public function studentExists(int $id) {
        $student = $this->get($id);
        if(!$student) return false;

        return true;
    }
}
