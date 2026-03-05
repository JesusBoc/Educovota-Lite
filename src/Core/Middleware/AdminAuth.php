<?php

namespace App\Core\Middleware;

class AdminAuth
{
    public static function handle()
    {
        if (empty($_SESSION['admin_id'])) {
            header('Location: /admin/login');
            exit;
        }
    }
}