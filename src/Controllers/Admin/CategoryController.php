<?php

namespace App\Controllers\Admin;

use App\Core\Database;
use App\Core\View;
use PDO;

class CategoryController extends AdminController {
    public function index() {
        $bodyClass = 'dashboardBody';
        $mainClass = $this->mainClass;
        $activeTab = 'categorias';

        $db = Database::connection();

        $categorias = $db->query(
            "SELECT id, nombre FROM categorias"
        )->fetchAll(PDO::FETCH_ASSOC);

        View::render(
            'admin/categorias/index',
            compact(
                'bodyClass',
                'categorias',
                'mainClass',
                'activeTab'
            ),
            'layout/admin'
        );
    }
}