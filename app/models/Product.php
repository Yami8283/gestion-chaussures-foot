<?php

class Product
{
    public static function all()
    {
        $pdo = getDb();
        return $pdo->query('SELECT products.*, categories.name AS category_name
                            FROM products
                            JOIN categories ON categories.id = products.category_id
                            WHERE products.deleted_at IS NULL
                            ORDER BY products.id')->fetchAll();
    }

    public static function find($id)
    {
        $pdo = getDb();
        $stmt = $pdo->prepare('SELECT products.*, categories.name AS category_name
                               FROM products
                               JOIN categories ON categories.id = products.category_id
                               WHERE products.id = ? AND products.deleted_at IS NULL');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public static function create($data)
    {
        $pdo = getDb();
        $stmt = $pdo->prepare('INSERT INTO products (category_id, name, brand, size, price, stock) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([$data['category_id'], $data['name'], $data['brand'], $data['size'], $data['price'], $data['stock']]);
    }

    public static function update($id, $data)
    {
        $pdo = getDb();
        $stmt = $pdo->prepare('UPDATE products SET category_id = ?, name = ?, brand = ?, size = ?, price = ?, stock = ? WHERE id = ?');
        $stmt->execute([$data['category_id'], $data['name'], $data['brand'], $data['size'], $data['price'], $data['stock'], $id]);
    }

    public static function softDelete($id)
    {
        $pdo = getDb();
        $stmt = $pdo->prepare('UPDATE products SET deleted_at = datetime(\'now\') WHERE id = ?');
        $stmt->execute([$id]);
    }

        public static function hardDelete($id)
    {
        $pdo = getDb();
        $stmt = $pdo->prepare('DELETE FROM products WHERE id = ?');
        $stmt->execute([$id]);
    }
}