<?php

namespace App\Models;

class Vote
{
    public int $categoria_id;
    public int $estudiante_id;
    public ?int $candidato_id;

    public function __construct(
        int $categoria_id,
        int $estudiante_id,
        ?int $candidato_id
    ) {
        $this->categoria_id = $categoria_id;
        $this->estudiante_id = $estudiante_id;
        $this->candidato_id = $candidato_id;
    }
}