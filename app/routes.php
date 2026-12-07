<?php

require __DIR__ . '/db.php';
require __DIR__ . '/models/Customer.php';
require __DIR__ . '/controllers/CustomerController.php';

Flight::route('GET /', [CustomerController::class, 'index']);
Flight::route('GET /clients/new', [CustomerController::class, 'createForm']);
Flight::route('POST /clients/new', [CustomerController::class, 'create']);
Flight::route('GET /clients/@id', [CustomerController::class, 'show']);
Flight::route('GET /clients/@id/edit', [CustomerController::class, 'editForm']);
Flight::route('POST /clients/@id/edit', [CustomerController::class, 'edit']);
Flight::route('GET /clients/@id/delete', [CustomerController::class, 'deleteForm']);
Flight::route('POST /clients/@id/delete', [CustomerController::class, 'delete']);