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
        $dbConnection = new \DatabaseConnection();
        $db = $dbConnection->connect();

        $stats = [
            'products' => (int)$db->query('SELECT COUNT(*) FROM products')->fetchColumn(),
            'categories' => (int)$db->query('SELECT COUNT(*) FROM categories')->fetchColumn(),
            'customers' => (int)$db->query('SELECT COUNT(*) FROM customers')->fetchColumn(),
            'orders' => (int)$db->query('SELECT COUNT(*) FROM orders')->fetchColumn(),
            'selling_products' => (int)$db->query("SELECT COUNT(*) FROM products WHERE status = 'selling'")->fetchColumn(),
            'out_of_stock' => (int)$db->query('SELECT COUNT(*) FROM products WHERE stock_qty <= 0')->fetchColumn(),
            'stock_total' => (int)$db->query('SELECT COALESCE(SUM(stock_qty), 0) FROM products')->fetchColumn(),
        ];

        $latestProductsStmt = $db->query('SELECT * FROM products ORDER BY id DESC LIMIT 6');
        $latestProducts = $latestProductsStmt->fetchAll(\PDO::FETCH_ASSOC);

        $this->render('dashboard/index', [
            'stats' => $stats,
            'latestProducts' => $latestProducts,
        ]);
    }
}

