<?php

class AuditLog
{
    public static function log($action, $targetType = null, $targetId = null, $details = null)
    {
        $pdo = getDb();
        $user = currentUser();
        $userId = $user !== null ? $user['id'] : null;
        $ip = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : null;

        $stmt = $pdo->prepare('INSERT INTO audit_logs (user_id, action, target_type, target_id, details, ip) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([$userId, $action, $targetType, $targetId, $details, $ip]);
    }

    public static function all($action, $userId, $dateFrom, $dateTo, $page, $perPage)
    {
        $pdo = getDb();

        $sql = 'SELECT audit_logs.*, users.name AS user_name
                FROM audit_logs
                LEFT JOIN users ON users.id = audit_logs.user_id
                WHERE 1 = 1';
        $params = [];

        if ($action !== '') {
            $sql .= ' AND audit_logs.action = ?';
            $params[] = $action;
        }

        if ($userId !== '') {
            $sql .= ' AND audit_logs.user_id = ?';
            $params[] = $userId;
        }

        if ($dateFrom !== '') {
            $sql .= ' AND audit_logs.created_at >= ?';
            $params[] = $dateFrom . ' 00:00:00';
        }

        if ($dateTo !== '') {
            $sql .= ' AND audit_logs.created_at <= ?';
            $params[] = $dateTo . ' 23:59:59';
        }

        $offset = ($page - 1) * $perPage;
        $sql .= ' ORDER BY audit_logs.id DESC LIMIT ' . $perPage . ' OFFSET ' . $offset;

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function countAll($action, $userId, $dateFrom, $dateTo)
    {
        $pdo = getDb();

        $sql = 'SELECT COUNT(*) FROM audit_logs WHERE 1 = 1';
        $params = [];

        if ($action !== '') {
            $sql .= ' AND action = ?';
            $params[] = $action;
        }
        if ($userId !== '') {
            $sql .= ' AND user_id = ?';
            $params[] = $userId;
        }
        if ($dateFrom !== '') {
            $sql .= ' AND created_at >= ?';
            $params[] = $dateFrom . ' 00:00:00';
        }
        if ($dateTo !== '') {
            $sql .= ' AND created_at <= ?';
            $params[] = $dateTo . ' 23:59:59';
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    public static function distinctActions()
    {
        $pdo = getDb();
        return $pdo->query('SELECT DISTINCT action FROM audit_logs ORDER BY action')->fetchAll();
    }
}