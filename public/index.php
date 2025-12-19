<?php

session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/routes.php';

$uri = $_SERVER['REQUEST_URI'];

$scriptName = dirname($_SERVER['SCRIPT_NAME']);
if ($scriptName !== '/') {
    $uri = str_replace($scriptName, '', $uri);
}

$router = new Router();
$router->dispatch($uri);

