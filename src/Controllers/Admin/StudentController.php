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
        $bodyClass = 'dashboardBody';
        $activeTab = 'estudiantes';
        $mainClass = $this->mainClass;
        $db = Database::connection();

        $stmt = $db->query("
        SELECT id, identificacion, nombres, apellidos
        FROM estudiantes
        ORDER BY apellidos, nombres DESC
        ");

        $estudiantes = $stmt->fetchAll(PDO::FETCH_ASSOC);

        View::render(
            'admin/estudiantes/index',
            compact(
                'title',
                'estudiantes',
                'bodyClass',
                'activeTab',
                'mainClass'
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

    public function import()
    {
        if (!isset($_FILES['csv']) || $_FILES['csv']['error'] !== UPLOAD_ERR_OK) {
            $_SESSION['error'] = 'Error al subir archivo';
            header('Location: /admin/estudiantes');
            exit;
        }

        $file = $_FILES['csv']['tmp_name'];
        $handle = fopen($file, 'r');

        $db = Database::connection();
        $db->beginTransaction();

        try {

            $headers = fgetcsv($handle);

            [$headers, $missing] = $this->getMissingHeaders($headers);

            if (!empty($missing)) {
                $_SESSION['error'] = "Al CSV le faltan las columnas: " . implode(", ", $missing);
                header("Location: /admin/estudiantes");
                exit;
            }

            $stmt = $db->prepare("
                INSERT OR IGNORE INTO estudiantes (identificacion, nombres, apellidos)
                VALUES (?, ?, ?)
            ");

            while (($data = fgetcsv($handle)) !== false) {
                $map = [];
                for ($i = 0; $i < count($headers); $i++) {
                    $map[$headers[$i]] = $data[$i];
                }
                $stmt->execute([$map['identificacion'], $map['nombres'], $map['apellidos']]);
            }

            $db->commit();
            fclose($handle);

            $_SESSION['success'] = 'Importación completada';
        } catch (Exception $e) {
            $db->rollBack();
            $_SESSION['error'] = 'Error en importación: ' . $e->getMessage();
        }

        header('Location: /admin/estudiantes');
        exit;
    }

    public function delete()
    {
        $db = Database::connection();

        $stmt = $db->prepare(
            "DELETE FROM estudiantes
            WHERE id = :id
            "
        );

        try {
            $stmt->execute(
                [
                    'id' => $_POST['id']
                ]
            );
        } catch (Exception $e) {
            $_SESSION['error'] = 'Error al borrar: ' . $e->getMessage();
        }

        header('Location: /admin/estudiantes');
        exit;
    }

    /**
     * @param string[] $headers
     */
    private function getMissingHeaders(array $headers)
    {
        $expected = ['identificacion', 'nombres', 'apellidos'];

        $headers = array_map(fn($h) => strtolower(trim($this->remove_utf8_bom($h))), $headers);
        return [$headers, array_diff($expected, $headers)];
    }

    private function remove_utf8_bom(string $text)
    {
        $bom = pack('H*', 'EFBBBF');
        $text = preg_replace("/^$bom/", '', $text);
        return $text;
    }
}
