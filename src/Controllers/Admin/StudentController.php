<?php

namespace App\Controllers\Admin;

use App\Core\Database;
use App\Core\View;
use PDO;
use Exception;

class StudentController extends AdminController
{
    public function index()
    {
        $title = 'Estudiantes';
        $bodyClass = 'min-h-screen flex bg-gray-100';

        $db = Database::connection();

        $stmt = $db->query("
        SELECT id, identificacion, nombres, apellidos
        FROM estudiantes
        ORDER BY id DESC
        ");

        $estudiantes = $stmt->fetchAll(PDO::FETCH_ASSOC);

        View::render(
            'admin/estudiantes/index',
            compact(
                'title',
                'estudiantes',
                'bodyClass'
            ),
            'layout/admin'
        );
    }

    public function create()
    {
        View::render(
            'admin/estudiantes/create',
            ['title' => 'Crear Estudiante'],
            'layout/admin'
        );
    }

    public function store()
    {
        $db = Database::connection();

        $stmt = $db->prepare(
            "INSERT INTO estudiantes (identificacion, nombre, apellido)
            VALUES (?,?,?)"
        );

        $stmt->execute(
            [
                $_POST['identificacion'],
                $_POST['nombre'],
                $_POST['apellido'],
            ]
        );

        header('Location: /admin/estudiantes');
        exit;
    }

    public function showImport()
    {
        View::render(
            'admin/estudiantes/import',
            ['title' => 'Importar estudiantes'],
            'layout/admin'
        );
    }

    public function import()
    {
        if (!isset($_FILES['csv']) || $_FILES['csv']['error'] !== UPLOAD_ERR_OK) {
            $_SESSION['error'] = 'Error al subir archivo';
            header('Location: /admin/estudiantes/import');
            exit;
        }

        $file = $_FILES['csv']['tmp_name'];
        $handle = fopen($file, 'r');

        $db = Database::connection();
        $db->beginTransaction();

        try {
            // Saltar header
            fgetcsv($handle);

            $stmt = $db->prepare("
                INSERT OR IGNORE INTO estudiantes (identificacion, nombre, apellido)
                VALUES (?, ?, ?)
            ");

            while (($data = fgetcsv($handle)) !== false) {
                [$identificacion, $nombre, $apellido] = $data;
                $stmt->execute([$identificacion, $nombre, $apellido]);
            }

            $db->commit();
            fclose($handle);

            $_SESSION['success'] = 'Importación completada';
        } catch (Exception $e) {
            $db->rollBack();
            $_SESSION['error'] = 'Error en importación';
        }

        header('Location: /admin/estudiantes');
        exit;
    }
}
