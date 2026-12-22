<?php
// app/Controllers/Api/GroupApiController.php
// REST API для ресурса "Учебные группы" (groups).
//
// Маршруты:
//   GET    /api/groups              -> index()
//   GET    /api/groups/{id}         -> show($id)
//   POST   /api/groups              -> store()
//   PUT    /api/groups/{id}         -> update($id)
//   PATCH  /api/groups/{id}         -> update($id)
//   DELETE /api/groups/{id}         -> destroy($id)
//   GET    /api/groups/{id}/lessons -> lessons($id)

declare(strict_types=1);

namespace App\Controllers\Api;

use App\Models\GroupRepository;
use App\Models\LessonRepository;

class GroupApiController
{
    // GET /api/groups
    public function index(): void
    {
        $repo = new GroupRepository();
        json_response($repo->all());
    }

    // GET /api/groups/{id}
    public function show(string $id): void
    {
        $repo  = new GroupRepository();
        $group = $repo->find((int) $id);
        if ($group === null) {
            json_error('Группа не найдена', 404);
        }
        json_response($group);
    }

    // POST /api/groups
    // Тело: {"name":"ИСТ-25-1","course":1,"students":30}
    public function store(): void
    {
        $data   = json_input();
        $errors = $this->validate($data);
        if (!empty($errors)) {
            json_error('Ошибка валидации', 422, $errors);
        }

        $repo  = new GroupRepository();
        $group = $repo->add($this->clean($data));

        header('Location: /api/groups/' . $group['id']);
        json_response($group, 201);
    }

    // PUT/PATCH /api/groups/{id}
    public function update(string $id): void
    {
        $repo  = new GroupRepository();
        $group = $repo->find((int) $id);
        if ($group === null) {
            json_error('Группа не найдена', 404);
        }

        $data   = json_input();
        $merged = array_merge($group, $this->clean($data));
        $errors = $this->validate($merged);
        if (!empty($errors)) {
            json_error('Ошибка валидации', 422, $errors);
        }

        $updated = $repo->update((int) $id, $this->clean($data));
        json_response($updated);
    }

    // DELETE /api/groups/{id}
    // Удаление группы с занятиями запрещено (409 Conflict).
    public function destroy(string $id): void
    {
        $groupRepo  = new GroupRepository();
        $lessonRepo = new LessonRepository();

        $group = $groupRepo->find((int) $id);
        if ($group === null) {
            json_error('Группа не найдена', 404);
        }

        // Проверяем, есть ли занятия у группы
        $lessons = $lessonRepo->byGroup((int) $id);
        if (!empty($lessons)) {
            json_error('Невозможно удалить группу: у неё есть занятия (' . count($lessons) . ' шт.)', 409);
        }

        $groupRepo->delete((int) $id);
        no_content();
    }

    // GET /api/groups/{id}/lessons — занятия конкретной группы
    public function lessons(string $id): void
    {
        $groupRepo  = new GroupRepository();
        $lessonRepo = new LessonRepository();

        $group = $groupRepo->find((int) $id);
        if ($group === null) {
            json_error('Группа не найдена', 404);
        }

        json_response($lessonRepo->byGroup((int) $id));
    }

    private function validate(array $data): array
    {
        $errors = [];
        if (empty($data['name']) || mb_strlen(trim($data['name'])) < 2) {
            $errors['name'] = 'Название группы обязательно (не менее 2 символов)';
        }
        if (!isset($data['course']) || (int) $data['course'] < 1 || (int) $data['course'] > 6) {
            $errors['course'] = 'Курс должен быть от 1 до 6';
        }
        if (!isset($data['students']) || (int) $data['students'] < 1) {
            $errors['students'] = 'Укажите количество студентов (больше 0)';
        }
        return $errors;
    }

    private function clean(array $data): array
    {
        $allowed = ['name', 'course', 'students'];
        $result = [];
        foreach ($allowed as $key) {
            if (array_key_exists($key, $data)) {
                $result[$key] = in_array($key, ['course', 'students']) ? (int) $data[$key] : (string) $data[$key];
            }
        }
        return $result;
    }
}
