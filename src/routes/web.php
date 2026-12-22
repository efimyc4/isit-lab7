<?php
// routes/web.php — таблица маршрутов приложения.
// ВАЖНО: /lessons/create должен стоять ПЕРЕД /lessons/{id}

use App\Controllers\GroupController;
use App\Controllers\HomeController;
use App\Controllers\LessonController;

// ===== Маршруты сайта (HTML) =====
$router->get('/', [HomeController::class, 'index']);
$router->get('/lessons', [LessonController::class, 'index']);
$router->get('/lessons/create', [LessonController::class, 'create']);
$router->post('/lessons', [LessonController::class, 'store']);
$router->get('/lessons/{id}', [LessonController::class, 'show']);
$router->get('/groups', [GroupController::class, 'index']);
$router->get('/groups/{id}', [GroupController::class, 'show']);

// ===== REST API =====

use App\Controllers\Api\LessonApiController;
use App\Controllers\Api\GroupApiController;
use App\Controllers\Api\AttendanceApiController;

// --- TODO 1.1. Маршруты занятий ---
$router->get('/api/lessons',          [LessonApiController::class, 'index']);
$router->post('/api/lessons',         [LessonApiController::class, 'store']);
$router->get('/api/lessons/{id}',     [LessonApiController::class, 'show']);
$router->put('/api/lessons/{id}',     [LessonApiController::class, 'update']);
$router->patch('/api/lessons/{id}',   [LessonApiController::class, 'update']);
$router->delete('/api/lessons/{id}',  [LessonApiController::class, 'destroy']);

// --- TODO 1.2. Маршруты групп (включая вложенный) ---
$router->get('/api/groups',                    [GroupApiController::class, 'index']);
$router->post('/api/groups',                   [GroupApiController::class, 'store']);
$router->get('/api/groups/{id}/lessons',       [GroupApiController::class, 'lessons']); // вложенный ПЕРЕД /{id}
$router->get('/api/groups/{id}',               [GroupApiController::class, 'show']);
$router->put('/api/groups/{id}',               [GroupApiController::class, 'update']);
$router->patch('/api/groups/{id}',             [GroupApiController::class, 'update']);
$router->delete('/api/groups/{id}',            [GroupApiController::class, 'destroy']);

// --- Маршруты отметок посещаемости ---
$router->get('/api/attendances',           [AttendanceApiController::class, 'index']);
$router->post('/api/attendances',          [AttendanceApiController::class, 'store']);
$router->get('/api/attendances/{id}',      [AttendanceApiController::class, 'show']);
$router->put('/api/attendances/{id}',      [AttendanceApiController::class, 'update']);
$router->patch('/api/attendances/{id}',    [AttendanceApiController::class, 'update']);
$router->delete('/api/attendances/{id}',   [AttendanceApiController::class, 'destroy']);
