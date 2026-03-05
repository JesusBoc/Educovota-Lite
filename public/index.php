<?php

use App\Core\Router;

require_once __DIR__ . '/../vendor/autoload.php';

session_start();

$router = new Router();

require_once __DIR__ . '/../routes/web.php';

$router->dispatch($_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);