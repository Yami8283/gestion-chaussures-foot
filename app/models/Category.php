<?php

class Category
{
    public static function all()
    {
        $pdo = getDb();
        return $pdo->query('SELECT * FROM categories ORDER BY name')->fetchAll();
    }

    public static function find($id)
    {
        $pdo = getDb();
        $stmt = $pdo->prepare('SELECT * FROM categories WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
}