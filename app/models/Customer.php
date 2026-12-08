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

            public static function search($q, $sort, $dir, $page, $perPage)
    {
        $pdo = getDb();

        $allowedSort = ['id', 'first_name', 'last_name', 'email'];
        if (!in_array($sort, $allowedSort)) {
            $sort = 'id';
        }

        $allowedDir = ['asc', 'desc'];
        if (!in_array($dir, $allowedDir)) {
            $dir = 'asc';
        }

        $offset = ($page - 1) * $perPage;

        $sql = 'SELECT * FROM customers WHERE deleted_at IS NULL';
        $params = [];

        if ($q !== '') {
            $sql .= ' AND (first_name LIKE ? OR last_name LIKE ? OR email LIKE ?)';
            $params[] = '%' . $q . '%';
            $params[] = '%' . $q . '%';
            $params[] = '%' . $q . '%';
        }

        $sql .= ' ORDER BY ' . $sort . ' ' . $dir . ' LIMIT ' . $perPage . ' OFFSET ' . $offset;

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function countSearch($q)
    {
        $pdo = getDb();

        $sql = 'SELECT COUNT(*) FROM customers WHERE deleted_at IS NULL';
        $params = [];

        if ($q !== '') {
            $sql .= ' AND (first_name LIKE ? OR last_name LIKE ? OR email LIKE ?)';
            $params[] = '%' . $q . '%';
            $params[] = '%' . $q . '%';
            $params[] = '%' . $q . '%';
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }
}