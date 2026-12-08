<?php

class DashboardController
{
    public function index()
    {
        $pdo = getDb();

        $customerCount = $pdo->query('SELECT COUNT(*) FROM customers WHERE deleted_at IS NULL')->fetchColumn();
        $productCount = $pdo->query('SELECT COUNT(*) FROM products WHERE deleted_at IS NULL')->fetchColumn();
        $orderCount = $pdo->query('SELECT COUNT(*) FROM orders WHERE deleted_at IS NULL')->fetchColumn();
        $orderTotal = $pdo->query('SELECT COALESCE(SUM(total), 0) FROM orders WHERE deleted_at IS NULL')->fetchColumn();

        Flight::render('dashboard/index', [
            'customerCount' => $customerCount,
            'productCount' => $productCount,
            'orderCount' => $orderCount,
            'orderTotal' => $orderTotal,
        ]);
    }
}