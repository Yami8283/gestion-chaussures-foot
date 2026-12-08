<?php

class Customer
{
    public static function all()
    {
        $pdo = getDb();
        return $pdo->query('SELECT * FROM customers WHERE deleted_at IS NULL ORDER BY id')->fetchAll();
    }

    public static function find($id)
    {
        $pdo = getDb();
        $stmt = $pdo->prepare('SELECT * FROM customers WHERE id = ? AND deleted_at IS NULL');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public static function create($data)
    {
        $pdo = getDb();
        $stmt = $pdo->prepare('INSERT INTO customers (first_name, last_name, email, phone, address) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([$data['first_name'], $data['last_name'], $data['email'], $data['phone'], $data['address']]);
    }

    public static function update($id, $data)
    {
        $pdo = getDb();
        $stmt = $pdo->prepare('UPDATE customers SET first_name = ?, last_name = ?, email = ?, phone = ?, address = ? WHERE id = ?');
        $stmt->execute([$data['first_name'], $data['last_name'], $data['email'], $data['phone'], $data['address'], $id]);
    }

    public static function softDelete($id)
    {
        $pdo = getDb();
        $stmt = $pdo->prepare('UPDATE customers SET deleted_at = datetime(\'now\') WHERE id = ?');
        $stmt->execute([$id]);
    }

        public static function hardDelete($id)
    {
        $pdo = getDb();
        $stmt = $pdo->prepare('DELETE FROM customers WHERE id = ?');
        $stmt->execute([$id]);
    }
}