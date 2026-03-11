<?php

namespace App\Controllers\Admin;

use App\Core\View;
use App\Core\Database;
use PDO;


class AdminAuthController
{
    public function showLogin()
    {
        $bodyClass = 'justify-center bg-gray-100';
        $title = 'Ingreso admin';
        $mainClass = 'flex flex-col item-center justify-center';
        View::render(
            'admin/login',
            compact(
                'bodyClass',
                'title',
                'mainClass'
            ),
            'layout/base'
        );
    }

    public function login()
    {
        $db = Database::connection();

        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        $stmt = $db->prepare("SELECT * FROM admins WHERE username = ?");
        $stmt->execute([$username]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['id'];
            header('Location: /admin');
            exit;
        }

        $_SESSION['error'] = 'Credenciales inválidas';
        header('Location: /admin/login');
        exit;
    }

    public function logout()
    {
        unset($_SESSION['admin_id']);
        header('Location: /admin/login');
        exit;
    }
}
