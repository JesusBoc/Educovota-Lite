<?php

namespace App\Controllers;

use App\Core\Database;
use App\Core\View;
use PDO;

class AuthController
{
    public function showLogin(): void
    {
        $bodyClass = 'item-center justify-center bg-gray-100';
        $title = 'Login Estudiante';
        $mainClass = 'flex flex-col item-center justify-center';
        View::render(
            'login',
            compact(
                'title',
                'bodyClass',
                'mainClass'
            ),
            'layout/base'
        );
    }

    public function login(): void
    {
        $identificacion = trim($_POST['identificacion'] ?? '');

        if ($identificacion === '') {
            $_SESSION['error'] = "Debe ingresar identificación.";
            header('Location: /login');
            exit;
        }

        $db = Database::connection();

        $stmt = $db->prepare("
            SELECT * FROM estudiantes WHERE identificacion = :identificacion
        ");

        $stmt->execute([
            'identificacion' => $identificacion
        ]);

        $estudiante = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$estudiante) {
            $_SESSION['error'] = "Estudiante no encontrado.";
            header('Location: /login');
            exit;
        }

        $_SESSION['estudiante_id'] = $estudiante['id'];

        header('Location: /votar');
        exit;
    }
}