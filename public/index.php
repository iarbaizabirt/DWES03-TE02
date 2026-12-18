<?php

declare(strict_types = 1);

require_once __DIR__ . '/../src/vendor/autoload.php';

use App\Controllers\EjercicioController;
use App\Core\Router;

$router = new Router();
$controller = new EjercicioController();

$router->add('GET', '/ejercicios', [$controller, 'index']);
$router->add('GET', '/ejercicios/{id}', [$controller, 'show']);
$router->add('POST', '/ejercicios', [$controller, 'store']);
$router->add('PUT', '/ejercicios/{id}', [$controller, 'update']);
$router->add('DELETE', '/ejercicios/{id}', [$controller, 'destroy']);

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);

?>