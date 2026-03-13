<?php

namespace App\Services;

use PDO;
use App\Models\Vote;
use App\Models\DTO\CandidateResult;

class VoteService extends DatabaseService
{
    protected string $tableName = 'votos';
    public function castVote(Vote $vote): void
    {
        $stmt = $this->db->prepare(
            "INSERT INTO votos (categoria_id, estudiante_id, candidato_id)
            VALUES (?, ?, ?)"
        );

        $stmt->execute(
            [
                $vote->categoria_id,
                $vote->estudiante_id,
                $vote->candidato_id
            ]
        );
    }

    public function resultsByCategory(int $categoriaId)
    {
        $stmt = $this->db->prepare(
            "SELECT c.nombre, COUNT(v.id)
            FROM votos v
            LEFT JOIN candidatos c
            ON v.candidato_id  = c.id
            WHERE v.categoria_id = ?
            GROUP BY c.id"
        );

        $stmt->execute([$categoriaId]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $result = [];
        foreach ($rows as $row) {
            $result[] = new CandidateResult(
                $row['nombre'],
                $row['votos']
            );
        }

        return $result;
    }
    /**
     * Retorna en el que la id es la id de la categoria
     *
     * @return array{nombre: string, votos: int}[][]
     */
    public function resultsMap()
    {
        $stmt = $this->db->query(
            "SELECT v.categoria_id, v.candidato_id, c.nombre, COUNT(v.id) votos
            FROM votos v
            LEFT JOIN candidatos c
            ON v.candidato_id = c.id
            GROUP BY c.id, v.categoria_id
            ORDER BY c.numero"
        );

        $results = [];
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $categoria = (int) $row['categoria_id'];
            $candidato = (int) ($row['candidato_id'] ?? 0);

            if (!isset($results[$categoria])) {
                $results[$row['categoria_id']] = [];
            }
            $results[$categoria][$candidato] =
            [
                'nombre' => (string) ($row['nombre']) === '' ? 'Voto en blanco': $row['nombre'],
                'votos' => (int) $row['votos'],
            ];
        }

        return $results;
    }

    public function participation()
    {
        $total = $this->db->query(
            "SELECT COUNT(*) FROM estudiantes"
        )->fetchColumn();

        $voted = $this->db->query(
            "SELECT COUNT(DISTINCT estudiante_id)
            FROM votos"
        )->fetchColumn();

        return [
            'votaron' => (int)$voted,
            'pendientes' => $total - $voted
        ];
    }
}
