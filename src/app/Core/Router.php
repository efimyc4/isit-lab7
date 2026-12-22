<?php
// app/Core/Router.php — маршрутизатор.
// Поддерживает GET, POST, PUT, PATCH, DELETE.
// Для /api/* маршрутов ошибки 404 и 405 отдаются в JSON.

declare(strict_types=1);

namespace App\Core;

class Router
{
    private array $routes = [];

    public function get(string $path, array $handler): void    { $this->add('GET',    $path, $handler); }
    public function post(string $path, array $handler): void   { $this->add('POST',   $path, $handler); }
    public function put(string $path, array $handler): void    { $this->add('PUT',    $path, $handler); }
    public function patch(string $path, array $handler): void  { $this->add('PATCH',  $path, $handler); }
    public function delete(string $path, array $handler): void { $this->add('DELETE', $path, $handler); }

    private function add(string $method, string $path, array $handler): void
    {
        $this->routes[] = ['method' => $method, 'path' => $path, 'handler' => $handler];
    }

    public function dispatch(string $method, string $uri): void
    {
        $path = rtrim(parse_url($uri, PHP_URL_PATH) ?: '/', '/') ?: '/';
        $isApi = str_starts_with($path, '/api');

        $allowedMethods = [];

        foreach ($this->routes as $route) {
            $params = $this->match($route['path'], $path);
            if ($params === null) {
                continue;
            }
            // Путь совпал — запоминаем допустимые методы (для 405)
            $allowedMethods[] = $route['method'];

            if ($route['method'] !== $method) {
                continue;
            }

            [$class, $action] = $route['handler'];
            $controller = new $class();
            $controller->$action(...$params);
            return;
        }

        if (!empty($allowedMethods)) {
            // Путь найден, но метод не поддерживается -> 405
            header('Allow: ' . implode(', ', array_unique($allowedMethods)));
            http_response_code(405);
            if ($isApi) {
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(['error' => 'Метод не поддерживается. Допустимые: ' . implode(', ', array_unique($allowedMethods))], JSON_UNESCAPED_UNICODE);
            } else {
                view('errors/404', ['path' => $path]);
            }
            return;
        }

        // Маршрут не найден -> 404
        if ($isApi) {
            http_response_code(404);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['error' => 'Адрес не найден: ' . $path], JSON_UNESCAPED_UNICODE);
        } else {
            http_response_code(404);
            view('errors/404', ['path' => $path]);
        }
    }

    private function match(string $pattern, string $path): ?array
    {
        $regex = '#^' . preg_replace('#\{(\w+)\}#', '(?P<$1>[^/]+)', $pattern) . '$#';
        if (!preg_match($regex, $path, $matches)) {
            return null;
        }
        return array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
    }
}
