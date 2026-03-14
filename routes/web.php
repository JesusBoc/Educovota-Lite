<?php

use App\Controllers\Admin\DashboardController;
use App\Controllers\AuthController;
use App\Controllers\Admin\AdminAuthController;
use App\Controllers\Admin\StudentController;
use App\Controllers\Admin\CandidateController;
use App\Controllers\Admin\CategoryController;
use App\Controllers\Admin\API\APIOrchestator;
use App\Controllers\Vote\VotingController;

/** @var \App\Core\Router $router */
$router->get('/', function () {
    header('Location: /login');
    exit;
});

$router->get('/login', [AuthController::class, 'showLogin']);

$router->post('/login', [AuthController::class, 'login']);

$router->get(
    '/admin',
    [
        DashboardController::class,
        'index'
    ]
);

$router->get(
    '/admin/login',
    [AdminAuthController::class, 'showLogin']
);

$router->post(
    '/admin/login',
    [AdminAuthController::class, 'login']
);

$router->get(
    '/admin/logout',
    [AdminAuthController::class, 'logout']
);

$router->get(
    '/admin/estudiantes',
    [StudentController::class, 'index']
);

$router->post(
    '/admin/estudiantes',
    [StudentController::class, 'store']
);

$router->get(
    '/admin/estudiantes/create',
    [StudentController::class, 'create']
);

$router->post(
    '/admin/estudiantes/import',
    [StudentController::class, 'import']
);

$router->post(
    '/admin/estudiantes/delete',
    [StudentController::class, 'delete']
);

$router->get(
    '/admin/candidatos/create',
    [CandidateController::class, 'create']
);

$router->get(
    '/admin/candidatos',
    [CandidateController::class, 'index']
);

$router->post(
    '/admin/candidatos',
    [CandidateController::class, 'add']
);

$router->get(
    '/admin/categorias',
    [CategoryController::class, 'index']
);

$router->get(
    '/admin/categorias/create',
    [CategoryController::class, 'create']
);

$router->post(
    '/admin/categorias',
    [CategoryController::class, 'add']
);

$router->get(
    '/votar',
    [VotingController::class, 'next']
);

$router->post(
    '/votar',
    [VotingController::class, 'store']
);

$router->get(
    '/api',
    [APIOrchestator::class, 'index']
);

$router->get(
    '/api/resultados',
    [APIOrchestator::class, 'results']
);

$router->get(
    '/api/dashboard/resultados',
    [APIOrchestator::class, 'dashboardResults']
);