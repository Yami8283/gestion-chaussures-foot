<?php

class AdminLogController
{
    public function index()
    {
        $action = isset($_GET['action']) ? $_GET['action'] : '';
        $userId = isset($_GET['user_id']) ? $_GET['user_id'] : '';
        $dateFrom = isset($_GET['date_from']) ? $_GET['date_from'] : '';
        $dateTo = isset($_GET['date_to']) ? $_GET['date_to'] : '';
        $page = isset($_GET['page']) ? max(1, (int) $_GET['page']) : 1;
        $perPage = 20;

        $total = AuditLog::countAll($action, $userId, $dateFrom, $dateTo);
        $totalPages = max(1, (int) ceil($total / $perPage));
        if ($page > $totalPages) {
            $page = $totalPages;
        }

        $logs = AuditLog::all($action, $userId, $dateFrom, $dateTo, $page, $perPage);
        $actions = AuditLog::distinctActions();

        $pdo = getDb();
        $users = $pdo->query('SELECT id, name FROM users ORDER BY name')->fetchAll();

        Flight::render('admin/journal', [
            'logs' => $logs,
            'actions' => $actions,
            'users' => $users,
            'action' => $action,
            'user_id' => $userId,
            'date_from' => $dateFrom,
            'date_to' => $dateTo,
            'page' => $page,
            'totalPages' => $totalPages,
            'total' => $total,
        ]);
    }
}