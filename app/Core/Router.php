<?php

declare(strict_types=1);

namespace App\Core;

class Router
{
    /** @var array<string, array<int, array{pattern: string, regex: string, handler: callable|array}>> */
    private array $routes = ['GET' => [], 'POST' => []];

    public function get(string $pattern, callable|array $handler): void
    {
        $this->add('GET', $pattern, $handler);
    }

    public function post(string $pattern, callable|array $handler): void
    {
        $this->add('POST', $pattern, $handler);
    }

    private function add(string $method, string $pattern, callable|array $handler): void
    {
        $normalized = '/' . trim($pattern, '/');
        if ($normalized === '//') {
            $normalized = '/';
        }
        $regex = preg_replace_callback('/\{([a-zA-Z_][a-zA-Z0-9_]*)\}/', function (array $matches): string {
            return '(?P<' . $matches[1] . '>[^/]+)';
        }, $normalized);
        $this->routes[$method][] = [
            'pattern' => $normalized,
            'regex' => '#^' . $regex . '$#',
            'handler' => $handler,
        ];
    }

    public function dispatch(string $method, string $uri): void
    {
        $method = strtoupper($method);
        if ($method === 'HEAD') {
            $method = 'GET';
        }

        $path = parse_url($uri, PHP_URL_PATH) ?: '/';
        $path = rawurldecode($path);
        if ($path !== '/') {
            $path = rtrim($path, '/');
        }
        if ($path === '') {
            $path = '/';
        }

        $allowedMethods = [];
        foreach ($this->routes as $routeMethod => $routes) {
            foreach ($routes as $route) {
                if ($routeMethod !== $method) {
                    if (preg_match($route['regex'], $path)) {
                        $allowedMethods[] = $routeMethod;
                    }
                    continue;
                }
                if (!preg_match($route['regex'], $path, $matches)) {
                    continue;
                }

                $params = [];
                foreach ($matches as $key => $value) {
                    if (is_string($key)) {
                        $params[$key] = $value;
                    }
                }

                $handler = $route['handler'];
                if (is_array($handler)) {
                    [$class, $action] = $handler;
                    $controller = new $class();
                    $controller->{$action}(...array_values($params));
                    return;
                }
                $handler(...array_values($params));
                return;
            }
        }

        if ($allowedMethods) {
            http_response_code(405);
            View::render('errors/405', ['title' => 'Metode tidak diizinkan'], 'layouts/app');
            return;
        }

        http_response_code(404);
        View::render('errors/404', ['title' => 'Halaman tidak ditemukan'], 'layouts/app');
    }
}
