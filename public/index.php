<?php

require __DIR__ . '/../vendor/autoload.php';

$app = Flight::app();

require __DIR__ . '/../app/routes.php';

$app->start();