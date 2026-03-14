<?php

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Core\Middleware\AdminAuth;

abstract class AdminController extends Controller
{
    protected string $baseLayout = 'layout/admin';

    protected string $mainClass = 'flex';
    protected string $bodyClass = 'dashboardBody';
    protected string $activeTab = 'dashboard';

    public function __construct()
    {
        AdminAuth::handle();
        $this->config['mainClass'] = $this->mainClass;
        $this->config['bodyClass'] = $this->bodyClass;
        $this->config['activeTab'] = $this->activeTab;
    }
}
