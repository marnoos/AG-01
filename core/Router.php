<?php

declare(strict_types=1);

namespace Core;

/**
 * OOP Router untuk memetakan route ke Controller dan Method.
 */
class Router
{
    /** @var array<string, array<string, array{0: class-string, 1: string}>> */
    private array $routes = [
        'GET' => [],
        'POST' => [],
    ];

    public function get(string $path, string $controller, string $action): void
    {
        $this->routes['GET'][trim($path, '/')] = [$controller, $action];
    }

    public function post(string $path, string $controller, string $action): void
    {
        $this->routes['POST'][trim($path, '/')] = [$controller, $action];
    }

    public function match(array $methods, string $path, string $controller, string $action): void
    {
        foreach ($methods as $method) {
            $this->routes[strtoupper($method)][trim($path, '/')] = [$controller, $action];
        }
    }

    public function dispatch(): void
    {
        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        $route = $this->resolveRoute();

        $handler = $this->routes[$method][$route] ?? null;

        if ($handler === null && $method === 'POST') {
            $handler = $this->routes['GET'][$route] ?? null;
        }

        if ($handler === null) {
            http_response_code(404);
            echo View::render('errors/404', ['route' => $route]);
            return;
        }

        [$controllerClass, $action] = $handler;
        $controller = new $controllerClass();
        $controller->$action();
    }

    private function resolveRoute(): string
    {
        if (isset($_GET['r'])) {
            return trim((string) $_GET['r'], '/');
        }

        $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');

        if ($scriptDir !== '' && $scriptDir !== '/' && str_starts_with($uri, $scriptDir)) {
            $uri = substr($uri, strlen($scriptDir));
        }

        $uri = trim($uri, '/');
        if ($uri === '' || $uri === 'index.php') {
            return '';
        }

        return $uri;
    }
}
