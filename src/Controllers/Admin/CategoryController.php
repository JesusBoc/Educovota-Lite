<?php

namespace App\Controllers\Admin;

use App\Core\Database;
use App\Core\View;
use Error;
use PDO;

class CategoryController extends AdminController
{
    public function index()
    {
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

    public function create()
    {
        $title = 'Nueva categoria';
        $activeTab = 'categorias';
        $bodyClass = 'dashboardBody';
        $mainClass = $this->mainClass;

        View::render(
            'admin/categorias/create',
            compact(
                'title',
                'activeTab',
                'bodyClass',
                'mainClass'
            ),
            'layout/admin'
        );
    }

    public function add()
    {
        $categoryName = $_POST['nombre'];

        $db = Database::connection();
        try{
            $stmt = $db->prepare(
            "INSERT INTO categorias (nombre)
            VALUES (?)"
            );
            $stmt->execute([
                $categoryName
            ]);
        }
        catch(Error $e){
            $_SESSION['error'] = $e->getMessage();
        }

        header('Location: /admin/categorias');
    }
}
