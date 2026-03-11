<?php

namespace App\Controllers\Admin;

use App\Controllers\Admin\AdminController;
use App\Core\Database;
use App\Core\View;

class DashboardController extends AdminController
{
    public function index()
    {
        $title = 'Dashboard';
        $bodyClass = 'dashboardBody';
        $activeTab = 'dashboard';
        $mainClass = $this->mainClass;
        $db = Database::connection();

        $totalEstudiantes = $db->query(
            "SELECT COUNT(*) FROM estudiantes"
        )->fetchColumn();

        $totalVotantes = $db->query(
            "SELECT COUNT(DISTINCT estudiante_id) FROM votos"
        )->fetchColumn();

        $totalVotos = $db->query(
            "SELECT COUNT(*) FROM votos"
        )->fetchColumn();

        $participacion = $totalEstudiantes > 0
            ? round(($totalVotantes / $totalEstudiantes) * 100, 2)
            : 0;

        $stmt = $db->query("
            SELECT categorias.nombre, COUNT(votos.id) as total
            FROM categorias
            LEFT JOIN votos ON votos.categoria_id = categorias.id
            GROUP BY categorias.id, categorias.nombre
        ");

        $categorias = [];
        $votosPorCategoria = [];

        foreach($stmt as $row){
            $categorias[] = $row['nombre'];
            $votosPorCategoria[] = $row['total'];
        }

        View::render(
            'admin/dashboard',
            compact(
                'title',
                'participacion',
                'totalVotos',
                'totalEstudiantes',
                'categorias',
                'votosPorCategoria',
                'bodyClass',
                'activeTab',
                'mainClass'
            ),
            'layout/admin'
        );
    }
}