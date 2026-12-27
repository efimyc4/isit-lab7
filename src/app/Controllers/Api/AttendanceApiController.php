<?php
// app/Controllers/Api/AttendanceApiController.php
// REST API для ресурса "Отметки посещаемости" (attendances).
//
// Маршруты:
//   GET    /api/attendances              -> index()
//   GET    /api/attendances/{id}         -> show($id)
//   POST   /api/attendances              -> store()
//   PUT    /api/attendances/{id}         -> update($id)
//   PATCH  /api/attendances/{id}         -> update($id)
//   DELETE /api/attendances/{id}         -> destroy($id)

declare(strict_types=1);

namespace App\Controllers\Api;

use App\Models\AttendanceRepository;
use App\Models\LessonRepository;

class AttendanceApiController
{
    // GET /api/attendances[?lesson_id=1][?status=present]
    public function index(): void
    {
        $repo  = new AttendanceRepository();
        $items = $repo->all();

        $lessonId = isset($_GET['lesson_id']) ? (int) $_GET['lesson_id'] : 0;
        if ($lessonId > 0) {
            $items = array_values(array_filter($items, fn($a) => (int) $a['lesson_id'] === $lessonId));
        }

        $status = $_GET['status'] ?? '';
        if ($status !== '') {
            $items = array_values(array_filter($items, fn($a) => $a['status'] === $status));
        }

        json_response($items);
    }

    // GET /api/attendances/{id}
    public function show(string $id): void
    {
        $repo = new AttendanceRepository();
        $item = $repo->find((int) $id);
        if ($item === null) {
            json_error('Отметка не найдена', 404);
        }
        json_response($item);
    }

    // POST /api/attendances
    // Тело: {"lesson_id":1,"student_name":"Иванов Иван","status":"present","note":""}
    public function store(): void
    {
        $data   = json_input();
        $errors = $this->validate($data);
        if (!empty($errors)) {
            json_error('Ошибка валидации', 422, $errors);
        }

        // Проверяем, существует ли занятие
        $lessonRepo = new LessonRepository();
        if ($lessonRepo->find((int) ($data['lesson_id'] ?? 0)) === null) {
            json_error('Занятие с таким ID не найдено', 422, ['lesson_id' => 'Занятие не существует']);
        }

        $repo = new AttendanceRepository();
        $item = $repo->add($this->clean($data));

        header('Location: /api/attendances/' . $item['id']);
        json_response($item, 201);
    }

    // PUT/PATCH /api/attendances/{id}
    public function update(string $id): void
    {
        $repo = new AttendanceRepository();
        $item = $repo->find((int) $id);
        if ($item === null) {
            json_error('Отметка не найдена', 404);
        }

        $data   = json_input();
        $merged = array_merge($item, $this->clean($data));
        $errors = $this->validate($merged);
        if (!empty($errors)) {
            json_error('Ошибка валидации', 422, $errors);
        }

        $lessonRepo = new LessonRepository();
        if ($lessonRepo->find((int) $merged['lesson_id']) === null) {
            json_error('Занятие с таким ID не найдено', 422, ['lesson_id' => 'Занятие не существует']);
        }

        $updated = $repo->update((int) $id, $this->clean($data));
        json_response($updated);
    }

    // DELETE /api/attendances/{id}
    public function destroy(string $id): void
    {
        $repo = new AttendanceRepository();
        if ($repo->find((int) $id) === null) {
            json_error('Отметка не найдена', 404);
        }
        $repo->delete((int) $id);
        no_content();
    }

    private function validate(array $data): array
    {
        $errors = [];
        if (empty($data['lesson_id']) || (int) $data['lesson_id'] <= 0) {
            $errors['lesson_id'] = 'Укажите ID занятия';
        }
        if (empty($data['student_name']) || mb_strlen(trim($data['student_name'])) < 2) {
            $errors['student_name'] = 'Имя студента обязательно (не менее 2 символов)';
        }
        $allowed = ['present', 'absent', 'late'];
        if (!empty($data['status']) && !in_array($data['status'], $allowed, true)) {
            $errors['status'] = 'Статус должен быть: present, absent или late';
        }
        return $errors;
    }

    private function clean(array $data): array
    {
        $result = [];
        if (array_key_exists('lesson_id', $data))     $result['lesson_id']     = (int) $data['lesson_id'];
        if (array_key_exists('student_name', $data))  $result['student_name']  = (string) $data['student_name'];
        if (array_key_exists('status', $data))        $result['status']        = (string) $data['status'];
        if (array_key_exists('note', $data))          $result['note']          = (string) $data['note'];
        return $result;
    }
}
