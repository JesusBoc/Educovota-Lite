<?php

namespace App\Controllers\Admin;

use App\Core\Middleware\AdminAuth;
use App\Core\View;

abstract class AdminController
{
    protected $mainClass = 'flex';
    protected $bodyClass = 'dashboardBody';
    protected string $activeTab = 'dashboard';
    protected array $config;
    public function __construct()
    {
        AdminAuth::handle();
        $this->config['mainClass'] = $this->mainClass;
        $this->config['bodyClass'] = $this->bodyClass;
        $this->config['activeTab'] = $this->activeTab;
    }

    protected function render(string $view, string $layout = 'layout/admin') {
        View::render(
            $view,
            $this->config,
            $layout
        );
    }
}