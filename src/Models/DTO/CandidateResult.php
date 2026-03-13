<?php
namespace App\Models\DTO;

/*
 * DTO para mostrar los resultados de los candidatos
 */
class CandidateResult
{
    public string $nombre;
    public int $votos;

    public function __construct(string $nombre, int $votos)
    {
        $this->nombre = $nombre;
        $this->votos = $votos;
    }
}