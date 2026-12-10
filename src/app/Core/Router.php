<?php

declare(strict_types = 1);

namespace App\Core;

class Router {
    private array $routes = [];

    public function add(string $method, string $path, callable $callback): void {
        $pattern = preg_replace(
            '/\{([a-zA-Z]+)\}/',
            '(?P<$1>[0-9]+)',
            $path
        );
        $this->routes[] = [
            'method' => strtoupper($method),
            'pattern' => '#^' . $pattern . '?#',
            'callback' => $callback
        ];
    }

    public function dispatch(string $method, string $uri): void {
        $path = parse_url($uri, PHP_URL_PATH);

        foreach($this->routes as $route) {
            if($route['method'] === strtoupper($method) &&
                preg_match($route['pattern'], $path, $matches)) {
                
                $params = array_filter(
                    $matches,
                    'is_string',
                    ARRAY_FILTER_USE_KEY
                );
                call_user_func_array($route['callback'], $params);
                return;
            }
        }

        ApiResponse::send(404, 'error', 'Ruta no encontrada', null);
    }
}

?>