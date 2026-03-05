<?php

use App\Controllers\Admin\DashboardController;
use App\Controllers\AuthController;
use App\Controllers\Admin\AdminAuthController;
use App\Controllers\Admin\StudentController;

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