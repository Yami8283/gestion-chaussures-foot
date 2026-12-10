<?php

require __DIR__ . '/../vendor/autoload.php';

$app = Flight::app();
Flight::set('flight.debug', true);
Flight::set('flight.views.path', __DIR__ . '/../app/views');

require __DIR__ . '/../app/routes.php';

$app->start();