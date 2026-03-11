<?php

namespace App\Controllers\Admin;

use App\Controllers\Admin\AdminController;
use App\Core\Database;
use App\Core\View;
use PDO;

class CandidateController extends AdminController
{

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
                $candidatosMap[$categoria['id']] = [];
                foreach ($candidatos as $candidato) {
                    if ($candidato['categoria_id'] === $categoria['id']) {
                        $candidatosMap[$categoria['id']][] = $candidato;
                    }
                }
            }
        } catch (\Exception $e) {
            $_SESSION['error'] = 'Error al cargar candidatos';
            $_SESSION['auxmsg'] = $e->getMessage();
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
        $title = 'Nuevo candidato';
        $activeTab = 'candidatos';
        $bodyClass = 'dashboardBody';
        $mainClass = $this->mainClass;

        $db = Database::connection();

        $categorias = $db->query(
            "SELECT id, nombre FROM categorias ORDER BY id"
        )->fetchAll(PDO::FETCH_ASSOC);

        View::render(
            'admin/candidatos/create',
            compact(
                'title',
                'activeTab',
                'categorias',
                'bodyClass',
                'mainClass'
            ),
            'layout/admin'
        );
    }
}
