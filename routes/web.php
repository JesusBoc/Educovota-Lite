<?php

use App\Controllers\Admin\DashboardController;
use App\Controllers\AuthController;
use App\Controllers\Admin\AdminAuthController;
use App\Controllers\Admin\StudentController;
use App\Controllers\Admin\CandidateController;
use App\Controllers\Admin\CategoryController;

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

$router->get(
    '/admin/categorias',
    [CategoryController::class, 'index']
);