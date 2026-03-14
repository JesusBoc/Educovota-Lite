<?php

namespace App\Services;

use App\Core\Database;

class ApiResults
{
    private VoteService $vote_service;
    private CategoryService $category_service;
    private CandidateService $candidate_service;
    public function __construct()
    {
        $db = Database::connection();
        $this->vote_service = new VoteService(
            $db
        );
        $this->category_service = new CategoryService(
            $db
        );

        $this->candidate_service = new CandidateService(
            $db
        );
    }

    public function getResponse()
    {
        $candidates = $this->candidate_service->fetchAll();
        $categories = $this->category_service->fetchAll();
        $voteResults = $this->vote_service->resultsMap();

        $response = [];
        foreach ($candidates as $id => $candidate) {
            $category = $candidate['categoria_id'];
            if (!isset($response[$category])) {
                $response[$category] = [];
                $response[$category]['categoria'] = $categories[$category]['nombre'];
                $response[$category]['candidatos'] = [];
            }
            $result = $voteResults[$category][$id] ?? null;

            if (!isset($result)) {
                $response[$category]['candidatos'][$id] = [
                    'nombre' => $candidate['nombre'],
                    'votos' => 0
                ];
            } else {
                $response[$category]['candidatos'][$id] = $result;
            }
        }

        foreach ($categories as $id => $category) {
            $votosEnBlanco = $voteResults[$id][0] ?? null;
            if (!isset($votosEnBlanco)) {
                $votosEnBlanco = [
                    'nombre' => 'Voto en blanco',
                    'votos' => 0
                ];
            }
            $response[$id]['candidatos'][0] = $votosEnBlanco;
        }
        return ['categorias' => $response];
    }

    public function dashboardResult()
    {
        $results = $this->getResponse();

        $charts = [];
        foreach ($results['categorias'] as $categoria) {
            $labels = [];
            $data = [];

            foreach ($categoria['candidatos'] as $candidato) {
                $labels[] = $candidato['nombre'];
                $data[] = $candidato['votos'];
            }

            $charts[] = [
                'title' => $categoria['categoria'],
                'labels' => $labels,
                'data' => $data,
            ];
        }

        return ['charts' => $charts];
    }

    public function participacion(){
        return $this->vote_service->participation();
    }
}
