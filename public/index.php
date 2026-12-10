<?php

declare(strict_types = 1);

require_once __DIR__ . '/../src/vendor/autoload.php';

use App\Controllers\EjercicioController;
use App\Core\Router;

$router = new Router();
$controller = new EjercicioController();

$router->add('GET', '/api/ejercicios', [$controller, 'index']);
$router->add('GET', '/api/ejercicios/{id}', [$controller, 'show']);
$router->add('POST', '/api/ejercicios', [$controller, 'store']);
$router->add('PUT', '/api/ejercicios/{id}', [$controller, 'update']);
$router->add('DELETE', '/api/ejercicios/{id}', [$controller, 'destroy']);

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);

?>