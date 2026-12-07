<?php

require __DIR__ . '/db.php';
require __DIR__ . '/auth.php';
require __DIR__ . '/models/Customer.php';
require __DIR__ . '/controllers/AuthController.php';
require __DIR__ . '/controllers/CustomerController.php';

Flight::route('GET /login', [AuthController::class, 'loginForm']);
Flight::route('POST /login', [AuthController::class, 'login']);
Flight::route('GET /logout', [AuthController::class, 'logout']);
Flight::route('GET /register', [AuthController::class, 'registerForm']);
Flight::route('POST /register', [AuthController::class, 'register']);

Flight::route('GET /', function () {
    requireLogin();
    (new CustomerController())->index();
});

Flight::route('GET /clients/new', function () {
    requireLogin();
    (new CustomerController())->createForm();
});

Flight::route('POST /clients/new', function () {
    requireLogin();
    (new CustomerController())->create();
});

Flight::route('GET /clients/@id', function ($id) {
    requireLogin();
    (new CustomerController())->show($id);
});

Flight::route('GET /clients/@id/edit', function ($id) {
    requireLogin();
    requireAnyRole(['gestionnaire', 'administrateur']);
    (new CustomerController())->editForm($id);
});

Flight::route('POST /clients/@id/edit', function ($id) {
    requireLogin();
    requireAnyRole(['gestionnaire', 'administrateur']);
    (new CustomerController())->edit($id);
});

Flight::route('GET /clients/@id/delete', function ($id) {
    requireLogin();
    requireAnyRole(['gestionnaire', 'administrateur']);
    (new CustomerController())->deleteForm($id);
});

Flight::route('POST /clients/@id/delete', function ($id) {
    requireLogin();
    requireAnyRole(['gestionnaire', 'administrateur']);
    (new CustomerController())->delete($id);
});

Flight::map('notFound', function () {
    Flight::render('404');
});