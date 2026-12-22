<?php
// app/Controllers/Api/LessonApiController.php
// REST API для ресурса "Занятия" (lessons).
//
// Маршруты:
//   GET    /api/lessons             -> index()
//   GET    /api/lessons/{id}        -> show($id)
//   POST   /api/lessons             -> store()
//   PUT    /api/lessons/{id}        -> update($id)
//   PATCH  /api/lessons/{id}        -> update($id)
//   DELETE /api/lessons/{id}        -> destroy($id)

declare(strict_types=1);

namespace App\Controllers\Api;

use App\Models\LessonRepository;
use App\Models\GroupRepository;

class LessonApiController
{
    // GET /api/lessons[?status=marked][?group_id=2]
    // Возвращает массив занятий с необязательными фильтрами.
    public function index(): void
    {
        $repo    = new LessonRepository();
        $lessons = $repo->all();

        // Фильтр по статусу
        $status = $_GET['status'] ?? '';
        if ($status !== '') {
            $lessons = array_values(array_filter($lessons, fn($l) => $l['status'] === $status));
        }

        // Фильтр по группе
        $groupId = isset($_GET['group_id']) ? (int) $_GET['group_id'] : 0;
        if ($groupId > 0) {
            $lessons = array_values(array_filter($lessons, fn($l) => (int) $l['group_id'] === $groupId));
        }

        json_response($lessons);
    }

    // GET /api/lessons/{id}
    public function show(string $id): void
    {
        $repo   = new LessonRepository();
        $lesson = $repo->find((int) $id);
        if ($lesson === null) {
            json_error('Занятие не найдено', 404);
        }
        json_response($lesson);
    }

    // POST /api/lessons
    // Тело: {"group_id":1,"discipline":"БД","type":"Лекция","date":"2026-11-01","room":"А-101","status":"planned"}
    public function store(): void
    {
        $data   = json_input();
        $errors = $this->validate($data);
        if (!empty($errors)) {
            json_error('Ошибка валидации', 422, $errors);
        }

        $repo   = new LessonRepository();
        $lesson = $repo->add($this->clean($data));

        header('Location: /api/lessons/' . $lesson['id']);
        json_response($lesson, 201);
    }

    // PUT/PATCH /api/lessons/{id}
    // PATCH позволяет обновлять только часть полей.
    public function update(string $id): void
    {
        $repo   = new LessonRepository();
        $lesson = $repo->find((int) $id);
        if ($lesson === null) {
            json_error('Занятие не найдено', 404);
        }

        $data   = json_input();
        $merged = array_merge($lesson, $this->clean($data));
        $errors = $this->validate($merged);
        if (!empty($errors)) {
            json_error('Ошибка валидации', 422, $errors);
        }

        $updated = $repo->update((int) $id, $this->clean($data));
        json_response($updated);
    }

    // DELETE /api/lessons/{id}
    public function destroy(string $id): void
    {
        $repo   = new LessonRepository();
        $lesson = $repo->find((int) $id);
        if ($lesson === null) {
            json_error('Занятие не найдено', 404);
        }
        $repo->delete((int) $id);
        no_content();
    }

    // Проверка обязательных полей
    private function validate(array $data): array
    {
        $errors = [];
        if (empty($data['discipline']) || mb_strlen(trim($data['discipline'])) < 2) {
            $errors['discipline'] = 'Название дисциплины обязательно (не менее 2 символов)';
        }
        if (empty($data['group_id']) || (int) $data['group_id'] <= 0) {
            $errors['group_id'] = 'Укажите корректный ID группы';
        }
        if (empty($data['type'])) {
            $errors['type'] = 'Укажите тип занятия';
        }
        if (empty($data['date'])) {
            $errors['date'] = 'Укажите дату';
        }
        $allowedStatuses = ['planned', 'not_marked', 'marked'];
        if (!empty($data['status']) && !in_array($data['status'], $allowedStatuses, true)) {
            $errors['status'] = 'Статус должен быть: planned, not_marked или marked';
        }
        return $errors;
    }

    // Оставляем только допустимые поля (защита от подделки id и лишних ключей)
    private function clean(array $data): array
    {
        $allowed = ['group_id', 'discipline', 'type', 'date', 'room', 'status'];
        $result = [];
        foreach ($allowed as $key) {
            if (array_key_exists($key, $data)) {
                $result[$key] = $key === 'group_id' ? (int) $data[$key] : (string) $data[$key];
            }
        }
        return $result;
    }
}
