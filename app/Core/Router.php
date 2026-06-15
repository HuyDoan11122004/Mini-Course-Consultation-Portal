<?php

declare(strict_types=1);

namespace App\Core;

class Router
{
    private array $routes = [];

    /**
     * Register a route.
     */
    public function add(string $method, string $path, array $handler): void
    {
        $this->routes[] = [
            'method' => strtoupper($method),
            'path'   => $path,
            'handler' => $handler,
        ];
    }

    /**
     * Dispatch the current request.
     */
    public function dispatch(string $method, string $uri): void
    {
        $method = strtoupper($method);
        $uri    = '/' . trim(parse_url($uri, PHP_URL_PATH), '/');
        if ($uri === '') {
            $uri = '/';
        }

        $pathMatched = false;

        foreach ($this->routes as $route) {
            if ($route['path'] !== $uri) {
                continue;
            }
            // Path matched
            $pathMatched = true;

            if ($route['method'] !== $method) {
                continue;
            }

            // Full match — dispatch
            [$class, $action] = $route['handler'];
            $controller = new $class();
            $controller->$action();
            return;
        }

        if ($pathMatched) {
            // Path exists but wrong method
            http_response_code(405);
            $this->renderError('errors/405');
        } else {
            // Path not found
            http_response_code(404);
            $this->renderError('errors/404');
        }
    }

    private function renderError(string $view): void
    {
        $viewFile = __DIR__ . '/../../views/' . $view . '.php';
        $contentFile = $viewFile;
        require __DIR__ . '/../../views/layout.php';
    }
}
