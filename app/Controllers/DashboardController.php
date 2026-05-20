<?php

namespace App\Controllers;

class DashboardController extends BaseCrudController
{
    protected string $resource = 'dashboard';
    protected array $publicActions = [];
    protected array $permissionMap = [
        'index' => 'dashboard.view',
    ];

    public function index(): void
    {
        require ROOT_PATH . '/app/Views/dashboard/index.php';
    }
}

