<?php

namespace App\Controllers\Admin;

use App\Core\Middleware\AdminAuth;

abstract class AdminController
{
    public function __construct()
    {
        AdminAuth::handle();
    }
}