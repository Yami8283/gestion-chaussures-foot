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
        $stmt->execute([$customerId, $userId, 'en_attente', $total]);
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
}