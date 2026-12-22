<?php
declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));
define('APP_PATH', BASE_PATH . '/app');

require APP_PATH . '/autoload.php';
require APP_PATH . '/helpers.php';

$router = new App\Core\Router();
require BASE_PATH . '/routes/web.php';

$path = rtrim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/', '/') ?: '/';
$isApi = str_starts_with($path, '/api');

try {
    $router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
} catch (Throwable $e) {
    http_response_code(500);
    if ($isApi) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['error' => 'Внутренняя ошибка сервера', 'message' => $e->getMessage()], JSON_UNESCAPED_UNICODE);
    } else {
        view('errors/500', ['message' => $e->getMessage()]);
    }
}
