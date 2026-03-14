<?php

namespace App\Controllers;

use App\Core\Database;
use App\Core\View;
use App\Services\StudentService;
use PDO;

class AuthController extends Controller
{
    private StudentService $student_service;

    public function __construct()
    {
        $this->student_service = new StudentService(
            Database::connection()
        );
    }
    public function showLogin(): void
    {
        $currentStudent = $_SESSION['estudiante_id'] ?? null;
        if (!is_null($currentStudent)) {
            if ($this
                ->student_service
                ->studentExists($currentStudent)
            ) {
                header('Location: /votar');
            }
        }
        $this->config['bodyClass'] = 'item-center justify-center bg-gray-100';
        $this->config['title'] = 'Login Estudiante';
        $this->config['mainClass'] = 'flex flex-col item-center justify-center';

        $this->render('login');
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
