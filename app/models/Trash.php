<?php

class Trash
{
    public static function customers()
    {
        $pdo = getDb();
        return $pdo->query('SELECT * FROM customers WHERE deleted_at IS NOT NULL ORDER BY deleted_at DESC')->fetchAll();
    }

    public static function products()
    {
        $pdo = getDb();
        return $pdo->query('SELECT products.*, categories.name AS category_name
                            FROM products
                            JOIN categories ON categories.id = products.category_id
                            WHERE products.deleted_at IS NOT NULL
                            ORDER BY products.deleted_at DESC')->fetchAll();
    }

    public static function orders()
    {
        $pdo = getDb();
        return $pdo->query('SELECT orders.*, customers.first_name, customers.last_name
                            FROM orders
                            JOIN customers ON customers.id = orders.customer_id
                            WHERE orders.deleted_at IS NOT NULL
                            ORDER BY orders.deleted_at DESC')->fetchAll();
    }

    public static function restoreCustomer($id)
    {
        $pdo = getDb();
        $stmt = $pdo->prepare('UPDATE customers SET deleted_at = NULL WHERE id = ?');
        $stmt->execute([$id]);
    }

    public static function restoreProduct($id)
    {
        $pdo = getDb();
        $stmt = $pdo->prepare('UPDATE products SET deleted_at = NULL WHERE id = ?');
        $stmt->execute([$id]);
    }

    public static function restoreOrder($id)
    {
        $pdo = getDb();
        $stmt = $pdo->prepare('UPDATE orders SET deleted_at = NULL WHERE id = ?');
        $stmt->execute([$id]);
    }
}