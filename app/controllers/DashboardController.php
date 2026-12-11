<?php

class DashboardController
{
            public function index()
    {
        $pdo = getDb();

        $period = isset($_GET['period']) ? (int) $_GET['period'] : 30;
        if (!in_array($period, [7, 30, 90, 365])) {
            $period = 30;
        }
        $dateLimit = date('Y-m-d', strtotime('-' . $period . ' days'));

        $customerCount = $pdo->query('SELECT COUNT(*) FROM customers WHERE deleted_at IS NULL')->fetchColumn();
        $productCount = $pdo->query('SELECT COUNT(*) FROM products WHERE deleted_at IS NULL')->fetchColumn();

        $stmt = $pdo->prepare('SELECT COUNT(*) FROM orders WHERE deleted_at IS NULL AND created_at >= ?');
        $stmt->execute([$dateLimit]);
        $orderCount = $stmt->fetchColumn();

        $stmt = $pdo->prepare('SELECT COALESCE(SUM(total), 0) FROM orders WHERE deleted_at IS NULL AND created_at >= ?');
        $stmt->execute([$dateLimit]);
        $orderTotal = $stmt->fetchColumn();

        $stmt = $pdo->prepare('SELECT status, COUNT(*) AS nb FROM orders WHERE deleted_at IS NULL AND created_at >= ? GROUP BY status');
        $stmt->execute([$dateLimit]);
        $statusRows = $stmt->fetchAll();
        $statusCounts = ['draft' => 0, 'validated' => 0, 'delivered' => 0, 'cancelled' => 0];
        foreach ($statusRows as $row) {
            if (isset($statusCounts[$row['status']])) {
                $statusCounts[$row['status']] = (int) $row['nb'];
            }
        }

        $lowStock = Product::lowStock(5);
        $lateOrders = Order::lateOrders(7);

        Flight::render('dashboard/index', [
            'customerCount' => $customerCount,
            'productCount' => $productCount,
            'orderCount' => $orderCount,
            'orderTotal' => $orderTotal,
            'statusCounts' => $statusCounts,
            'period' => $period,
            'lowStock' => $lowStock,
            'lateOrders' => $lateOrders,
        ]);
    }
}