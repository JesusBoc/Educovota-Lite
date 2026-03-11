<?php

namespace App\Controllers\Admin;

use App\Core\Middleware\AdminAuth;

abstract class AdminController
{
    protected $mainClass = 'flex';
    public function __construct()
    {
        AdminAuth::handle();
    }
}