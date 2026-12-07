<?php

require __DIR__ . '/db.php';

Flight::route('GET /', function () {
    $pdo = getDb();
    $customers = $pdo->query('SELECT * FROM customers ORDER BY id')->fetchAll();

    $html = '<h1>Liste des clients</h1>';
    $html .= '<ul>';
    foreach ($customers as $c) {
        $html .= '<li>' . $c['id'] . ' - ' . $c['first_name'] . ' ' . $c['last_name'] . ' (' . $c['email'] . ')</li>';
    }
    $html .= '</ul>';

    echo $html;
});