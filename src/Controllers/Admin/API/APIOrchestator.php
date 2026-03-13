<?php

namespace App\Controllers\Admin\API;

use App\Controllers\Admin\AdminController;
use App\Services\ApiResults;
use App\Core\Middleware\AdminAuth;

class APIOrchestator extends AdminController
{
    private ?ApiResults $results;

    public function index()
    {
        $this->config['title'] = 'API info';

        $this->render(
            'admin/api/index',
            'layout/base'
        );
    }

    public function results()
    {
        if (!isset($this->results)) {
            $this->results = new ApiResults();
        }
        $response = $this->results->getResponse();
        $this->respondWithJson(json_encode($response));
    }

    public function dashboardResults()
    {
        if (!isset($this->results)) {
            $this->results = new ApiResults();
        }
        $response = $this->results->dashboardResult();
        $this->respondWithJson(json_encode($response));
    }

    private function respondWithJson(string $json)
    {
        header('Content-Type: application/json');
        echo ($json);
        exit;
    }
}
