<?php

$dbPath = __DIR__ . '/data/app.db';

if (file_exists($dbPath)) {
    unlink($dbPath);
}

$pdo = new PDO('sqlite:' . $dbPath);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$schema = file_get_contents(__DIR__ . '/database/schema.sql');
$pdo->exec($schema);

$seed = file_get_contents(__DIR__ . '/database/seed.sql');
$pdo->exec($seed);

echo 'Base creee : ' . $dbPath . PHP_EOL;