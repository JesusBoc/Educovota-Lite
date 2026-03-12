<?php

namespace App\Core\Middleware;

class VotingAuth
{
    public static function handle()
    {
        if (empty($_SESSION['estudiante_id'])) {
            header('Location: /login');
            exit;
        }
    }
}