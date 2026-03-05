<?php

namespace App\Core;

class Migrator
{
    public static function migrate(): void
    {
        $db = Database::connection();

        $db->exec("
            CREATE TABLE IF NOT EXISTS categorias (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                nombre TEXT NOT NULL
            );
        ");

        $db->exec("
            CREATE TABLE IF NOT EXISTS candidatos (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                categoria_id INTEGER NOT NULL,
                nombre TEXT NOT NULL,
                numero INTEGER NOT NULL,
                foto TEXT,
                FOREIGN KEY (categoria_id) REFERENCES categorias(id) ON DELETE CASCADE,
                UNIQUE (categoria_id, numero)
            );
        ");

        $db->exec("
            CREATE TABLE IF NOT EXISTS estudiantes (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                identificacion TEXT NOT NULL UNIQUE,
                nombres TEXT NOT NULL,
                apellidos TEXT NOT NULL
            );
        ");

        $db->exec("
            CREATE TABLE IF NOT EXISTS votos (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                estudiante_id INTEGER NOT NULL,
                categoria_id INTEGER NOT NULL,
                candidato_id INTEGER NOT NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (estudiante_id) REFERENCES estudiantes(id) ON DELETE CASCADE,
                FOREIGN KEY (categoria_id) REFERENCES categorias(id) ON DELETE CASCADE,
                FOREIGN KEY (candidato_id) REFERENCES candidatos(id) ON DELETE CASCADE,
                UNIQUE (estudiante_id, categoria_id)
            );
        ");

        $db->exec("
            CREATE TABLE IF NOT EXISTS configuraciones (
                id INTEGER PRIMARY KEY CHECK (id = 1),
                nombre_institucion TEXT,
                descripcion_votaciones TEXT,
                logo TEXT,
                votacion_activa INTEGER DEFAULT 0
            );
        ");

        // Insertar configuración singleton si no existe
        $stmt = $db->query("SELECT COUNT(*) FROM configuraciones");
        $exists = (int) $stmt->fetchColumn();

        if ($exists === 0) {
            $db->exec("
                INSERT INTO configuraciones (id, nombre_institucion, votacion_activa)
                VALUES (1, '', 0);
            ");
        }

        $db->exec("
            CREATE TABLE IF NOT EXISTS admins (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                username TEXT UNIQUE NOT NULL,
                password TEXT NOT NULL,
                must_change_password INTEGER DEFAULT 1
            );
        ");

        $stmt = $db->query("SELECT COUNT(*) FROM admins");
        $exists = (int) $stmt->fetchColumn();

        if ($exists === 0) {
            $user = 'admin';
            $password = password_hash(
                'admin',
                PASSWORD_DEFAULT
            );
            $stmt = $db->prepare(
                "INSERT INTO admins (username, password)
                VALUES (:username, :password);
                "
            );

            $stmt->execute([
                'username' => $user,
                'password' => $password
            ]);
        }
    }
}
