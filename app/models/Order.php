<?php

class Order
{
    public static function all()
    {
        $pdo = getDb();
        return $pdo->query('SELECT orders.*, customers.first_name, customers.last_name
                            FROM orders
                            JOIN customers ON customers.id = orders.customer_id
                            WHERE orders.deleted_at IS NULL
                            ORDER BY orders.id DESC')->fetchAll();
    }

    public static function find($id)
    {
        $pdo = getDb();
        $stmt = $pdo->prepare('SELECT orders.*, customers.first_name, customers.last_name
                               FROM orders
                               JOIN customers ON customers.id = orders.customer_id
                               WHERE orders.id = ? AND orders.deleted_at IS NULL');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public static function lines($orderId)
    {
        $pdo = getDb();
        $stmt = $pdo->prepare('SELECT order_lines.*, products.name AS product_name
                               FROM order_lines
                               JOIN products ON products.id = order_lines.product_id
                               WHERE order_lines.order_id = ?
                               ORDER BY order_lines.id');
        $stmt->execute([$orderId]);
        return $stmt->fetchAll();
    }

    public static function create($customerId, $userId, $lines)
    {
        $pdo = getDb();
        $pdo->beginTransaction();

        $total = 0;
        foreach ($lines as $line) {
            $total += $line['quantity'] * $line['unit_price'];
        }

        $stmt = $pdo->prepare('INSERT INTO orders (customer_id, user_id, status, total) VALUES (?, ?, ?, ?)');
        $stmt->execute([$customerId, $userId, 'draft', $total]);
        $orderId = $pdo->lastInsertId();

        $stmtLine = $pdo->prepare('INSERT INTO order_lines (order_id, product_id, quantity, unit_price) VALUES (?, ?, ?, ?)');
        foreach ($lines as $line) {
            $stmtLine->execute([$orderId, $line['product_id'], $line['quantity'], $line['unit_price']]);
        }

        $pdo->commit();
        return $orderId;
    }

    public static function updateStatus($id, $status)
    {
        $pdo = getDb();
        $stmt = $pdo->prepare('UPDATE orders SET status = ? WHERE id = ?');
        $stmt->execute([$status, $id]);
    }

    public static function softDelete($id)
    {
        $pdo = getDb();
        $stmt = $pdo->prepare('UPDATE orders SET deleted_at = datetime(\'now\') WHERE id = ?');
        $stmt->execute([$id]);
    }

        public static function belongsToUser($orderId, $userId)
    {
        $pdo = getDb();
        $stmt = $pdo->prepare('SELECT id FROM orders WHERE id = ? AND user_id = ? AND deleted_at IS NULL');
        $stmt->execute([$orderId, $userId]);
        return $stmt->fetch() !== false;
    }

               public static function search($q, $status, $dateFrom, $dateTo, $sort, $dir, $page, $perPage)
    {
        $pdo = getDb();

        $allowedSort = ['id', 'total', 'status', 'created_at'];
        if (!in_array($sort, $allowedSort)) {
            $sort = 'id';
        }

        $allowedDir = ['asc', 'desc'];
        if (!in_array($dir, $allowedDir)) {
            $dir = 'asc';
        }

        $offset = ($page - 1) * $perPage;

        $sql = 'SELECT orders.*, customers.first_name, customers.last_name
                FROM orders
                JOIN customers ON customers.id = orders.customer_id
                WHERE orders.deleted_at IS NULL';
        $params = [];

        if ($q !== '') {
            $sql .= ' AND LOWER(customers.first_name || \' \' || customers.last_name) LIKE ?';
$params[] = '%' . strtolower($q) . '%';
        }

        $allowedStatus = ['draft', 'validated', 'delivered', 'cancelled'];
        if ($status !== '' && in_array($status, $allowedStatus)) {
            $sql .= ' AND orders.status = ?';
            $params[] = $status;
        }

        if ($dateFrom !== '') {
            $sql .= ' AND orders.created_at >= ?';
            $params[] = $dateFrom . ' 00:00:00';
        }

        if ($dateTo !== '') {
            $sql .= ' AND orders.created_at <= ?';
            $params[] = $dateTo . ' 23:59:59';
        }

        $sql .= ' ORDER BY orders.' . $sort . ' ' . $dir . ' LIMIT ' . $perPage . ' OFFSET ' . $offset;

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function countSearch($q, $status, $dateFrom, $dateTo)
    {
        $pdo = getDb();

        $sql = 'SELECT COUNT(*)
                FROM orders
                JOIN customers ON customers.id = orders.customer_id
                WHERE orders.deleted_at IS NULL';
        $params = [];

                if ($q !== '') {
            $sql .= ' AND LOWER(customers.first_name || \' \' || customers.last_name) LIKE ?';
$params[] = '%' . strtolower($q) . '%';
        }

        $allowedStatus = ['draft', 'validated', 'delivered', 'cancelled'];
        if ($status !== '' && in_array($status, $allowedStatus)) {
            $sql .= ' AND orders.status = ?';
            $params[] = $status;
        }

        if ($dateFrom !== '') {
            $sql .= ' AND orders.created_at >= ?';
            $params[] = $dateFrom . ' 00:00:00';
        }

        if ($dateTo !== '') {
            $sql .= ' AND orders.created_at <= ?';
            $params[] = $dateTo . ' 23:59:59';
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

        public static function addStatusHistory($orderId, $oldStatus, $newStatus, $userId)
    {
        $pdo = getDb();
        $stmt = $pdo->prepare('INSERT INTO order_status_history (order_id, old_status, new_status, user_id) VALUES (?, ?, ?, ?)');
        $stmt->execute([$orderId, $oldStatus, $newStatus, $userId]);
    }

    public static function statusHistory($orderId)
    {
        $pdo = getDb();
        $stmt = $pdo->prepare('SELECT order_status_history.*, users.name AS user_name
                               FROM order_status_history
                               JOIN users ON users.id = order_status_history.user_id
                               WHERE order_id = ?
                               ORDER BY order_status_history.id ASC');
        $stmt->execute([$orderId]);
        return $stmt->fetchAll();
    }
        public static function lateOrders($days = 7)
    {
        $pdo = getDb();
        $dateLimit = date('Y-m-d H:i:s', strtotime('-' . $days . ' days'));
        $stmt = $pdo->prepare('SELECT orders.*, customers.first_name, customers.last_name
                               FROM orders
                               JOIN customers ON customers.id = orders.customer_id
                               WHERE orders.deleted_at IS NULL
                                 AND orders.status NOT IN (\'delivered\', \'cancelled\')
                                 AND orders.created_at < ?
                               ORDER BY orders.created_at ASC');
        $stmt->execute([$dateLimit]);
        return $stmt->fetchAll();
    }
}