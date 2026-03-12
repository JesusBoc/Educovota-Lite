<?php

namespace App\Controllers\Admin;

use App\Controllers\Admin\AdminController;
use App\Core\Database;
use App\Core\View;
use Error;
use PDO;

class CandidateController extends AdminController
{
    protected string $activeTab = 'candidatos';
    public function index()
    {
        $title = 'Candidatos';
        $activeTab = 'candidatos';
        $bodyClass = 'dashboardBody';
        $mainClass = $this->mainClass;

        $db = Database::connection();

        try {
            $categorias = $db->query(
                "SELECT id, nombre FROM categorias ORDER BY id"
            )->fetchAll(PDO::FETCH_ASSOC);

            $candidatos = $db->query(
                "SELECT id, categoria_id, nombre, numero, foto
                FROM candidatos
                ORDER BY numero
                "
            )->fetchAll(PDO::FETCH_ASSOC);

            $candidatosMap = [];

            foreach ($categorias as $categoria) {
                $candidatosMap[$categoria['nombre']] = [];
                foreach ($candidatos as $candidato) {
                    if ($candidato['categoria_id'] === $categoria['id']) {
                        $candidatosMap[$categoria['nombre']][] = $candidato;
                    }
                }
            }
        } catch (\Exception $e) {
            $_SESSION['error'] = 'Error al cargar candidatos: ' . $e->getMessage();
            View::render(
                'admin/candidatos/index',
                compact(
                    'title',
                    'activeTab',
                    'categorias',
                    'bodyClass',
                    'mainClass'
                ),
                'layout/admin'
            );
            exit;
        }

        View::render(
            'admin/candidatos/index',
            compact(
                'title',
                'activeTab',
                'categorias',
                'bodyClass',
                'candidatosMap',
                'mainClass'
            ),
            'layout/admin'
        );
    }
    public function create()
    {
        $this->config['title'] = 'Nuevo candidato';

        $db = Database::connection();

        $categorias = $db->query(
            "SELECT id, nombre FROM categorias ORDER BY id"
        )->fetchAll(PDO::FETCH_ASSOC);

        $this->config['categorias'] = $categorias;
        $this->render('admin/candidatos/create');
    }

    public function add()
    {
        $nombreCandidato = $_POST['nombre'];
        $numeroCandidato = $_POST['numero'];
        $categoriaCandidato = $_POST['categoria_id'];

        $fotoPath = null;

        if (!empty($_POST['foto_cropped'])) {
            $data = $_POST['foto_cropped'];
            $data = str_replace(
                'data:image/jpeg;base64,',
                '',
                $data
            );

            $data = base64_decode($data);

            $filename = uniqid() . '.jpg';

            $path = __DIR__ . '/../../../public/uploads/' . $filename;

            $fotoPath = '/uploads/' . $filename;
        }

        $db = Database::connection();

        $stmt = $db->prepare(
            "INSERT INTO candidatos (nombre, numero, categoria_id, foto)
            VALUES (?,?,?,?)
            "
        );

        try {
            $stmt->execute(
                [
                    $nombreCandidato,
                    $numeroCandidato,
                    $categoriaCandidato,
                    $fotoPath
                ]
            );
            if($path && $data) file_put_contents($path, $data);
        } catch (Error $e) {
            $_SESSION['error'] = $e->getMessage();
        }

        header(
            'Location: /admin/candidatos'
        );
        exit;
    }
}
