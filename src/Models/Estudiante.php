<?php

namespace App\Models;

class Estudiante
{
    public int $id;
    public string $nombres;
    public string $apellidos;

    public function __construct(
        int $id,
        string $nombres,
        string $apellidos
    ) {
        $this->id = $id;
        $this->nombres = $nombres;
        $this->apellidos = $apellidos;
    }
}
