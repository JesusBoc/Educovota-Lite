<?php

namespace App\Controllers\Vote;

use App\Core\View;
use App\Core\Middleware\VotingAuth;
use App\Core\Database;
use PDO;

use PDOException;

class VotingController
{
    protected array $config;
    public function __construct()
    {
        VotingAuth::handle();
        $this->config['title'] = 'Votar';
        $this->config['mainClass'] = 'flex';
    }

    public function next()
    {
        try {
            $categoriaId = (int) ($_GET['categoria'] ?? 0);
            $db = Database::connection();

            if ($categoriaId !== 0) {
                $stmt = $db->prepare('SELECT nombre FROM categorias WHERE id = ?');
                $stmt->execute([$categoriaId]);

                $categoria = $stmt->fetch();
                $this->config['categoriaNombre'] = $categoria['nombre'];
                $this->ballot($categoriaId);
                return;
            }
            $estudianteId = $_SESSION['estudiante_id'];


            $stmt = $db->prepare(
                "SELECT id
                FROM categorias
                WHERE id NOT IN (
                    SELECT categoria_id
                    FROM votos
                    WHERE estudiante_id = ?
                )
                ORDER BY id
                LIMIT 1"
            );

            $stmt->execute([$estudianteId]);

            $categoria = $stmt->fetchColumn();

            if (!$categoria) {
                $stmt = $db->prepare(
                    "SELECT nombres, apellidos FROM estudiantes
                    WHERE id = ?"
                );
                $stmt->execute([$_SESSION['estudiante_id']]);
                $estudiante = $stmt->fetch();

                $this->config['nombreCompleto'] = $estudiante['nombres'];
                unset($_SESSION['estudiante_id']);
                $this->render('votacion/completada');
                return;
            }

            header("Location: /votar?categoria=$categoria");
            exit;
        } catch (\Throwable $th) {
            $_SESSION['error'] = $th->getMessage();
            header("Location: /login");
            exit;
        }
    }

    protected function ballot($categoriaId)
    {
        $db = Database::connection();

        $this->config['categoriaId'] = $categoriaId;

        $stmt = $db->prepare(
            "SELECT id, nombre, numero, foto
         FROM candidatos
         WHERE categoria_id = ?
         ORDER BY numero"
        );

        $stmt->execute([$categoriaId]);

        $candidatos = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $this->config['candidatos'] = $candidatos;

        $this->render('votacion/tarjeton');
    }

    public function store()
    {
        $estudianteId = $_SESSION['estudiante_id'];

        $categoriaId = $_POST['categoria_id'];
        $candidatoId = $_POST['candidato_id'] === ""
            ? null
            : $_POST['candidato_id'];

        $db = Database::connection();

        $stmt = $db->prepare(
            "INSERT INTO votos
         (estudiante_id, categoria_id, candidato_id)
         VALUES (?,?,?)"
        );

        try {

            $stmt->execute([
                $estudianteId,
                $categoriaId,
                $candidatoId
            ]);
        } catch (PDOException $e) {

            $_SESSION['error'] = $e->getMessage();
            header("Location: /login");
            exit;
        }

        header("Location: /votar");
        exit;
    }

    protected function render(string $view)
    {
        View::render(
            $view,
            $this->config,
            'layout/base'
        );
    }
}
