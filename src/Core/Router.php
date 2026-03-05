<?php

namespace App\Core;

class Router
{
    private array $routes = [];

    public function get(string $uri, callable | array $action): void
    {
        $this->routes['GET'][$uri] = $action;
    }

    public function post(string $uri, callable | array $action): void
    {
        $this->routes['POST'][$uri] = $action;
    }

    public function dispatch(string $uri, string $method): void
    {
        $uri = parse_url($uri, PHP_URL_PATH);

        if (isset($this->routes[$method][$uri])) {
            $action = $this->routes[$method][$uri];

            if (is_array($action)) {
                [$class, $methodName] = $action;
                $controller = new $class();
                $controller->$methodName();
                return;
            }

            call_user_func($action);
            return;
        }

        http_response_code(404);
        echo "404 - Not Found";
    }
}
