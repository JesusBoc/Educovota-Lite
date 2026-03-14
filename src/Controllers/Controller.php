<?php

namespace App\Controllers;

use App\Core\View;

abstract class Controller
{
    protected string $baseLayout = 'layout/base';
    protected array $config;

    protected function render(string $view, ?string $layout = null)
    {
        $layout = $layout ?? $this->baseLayout;
        View::render(
            $view,
            $this->config,
            $layout
        );
    }
}
