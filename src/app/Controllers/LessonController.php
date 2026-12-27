<?php
// app/Controllers/LessonController.php — управление занятиями.

declare(strict_types=1);

namespace App\Controllers;

use App\Models\GroupRepository;
use App\Models\LessonRepository;

class LessonController
{
    // GET /lessons?status=... — список занятий с фильтром по статусу
    public function index(): void
    {
        $repo   = new LessonRepository();
        $groups = new GroupRepository();

        $lessons = $repo->all();

        // --- TODO 2.3. Фильтр по строке запроса ---
        // Если передан параметр ?status=..., оставляем только занятия с этим статусом.
        $status = $_GET['status'] ?? '';
        if ($status !== '') {
            $lessons = array_values(array_filter(
                $lessons,
                fn($l) => $l['status'] === $status
            ));
        }

        // Словарь id -> name для отображения названия группы в таблице
        $groupMap = [];
        foreach ($groups->all() as $g) {
            $groupMap[$g['id']] = $g['name'];
        }

        view('lessons/index', [
            'lessons'  => $lessons,
            'groupMap' => $groupMap,
            'status'   => $status,
        ]);
    }

    // GET /lessons/{id} — страница просмотра одного занятия
    public function show(string $id): void
    {
        $lessonRepo = new LessonRepository();
        $groupRepo  = new GroupRepository();

        $lesson = $lessonRepo->find((int) $id);

        if ($lesson === null) {
            // Занятие не найдено
            http_response_code(404);
            view('errors/404', ['path' => '/lessons/' . $id]);
            return;
        }

        $group = $groupRepo->find((int) $lesson['group_id']);
        view('lessons/show', ['lesson' => $lesson, 'group' => $group]);
    }

    // GET /lessons/create — форма добавления занятия
    public function create(): void
    {
        $groups = new GroupRepository();
        view('lessons/create', ['groups' => $groups->all(), 'errors' => [], 'old' => []]);
    }

    // POST /lessons — сохранение нового занятия
    public function store(): void
    {
        // --- TODO 3.5. Валидация и сохранение ---

        $discipline = trim($_POST['discipline'] ?? '');
        $groupId    = (int) ($_POST['group_id'] ?? 0);
        $type       = trim($_POST['type'] ?? '');
        $date       = trim($_POST['date'] ?? '');
        $room       = trim($_POST['room'] ?? '');

        // Проверяем обязательные поля
        $errors = [];
        if ($discipline === '') {
            $errors['discipline'] = 'Укажите название дисциплины';
        }
        if ($groupId === 0) {
            $errors['group_id'] = 'Выберите учебную группу';
        }
        if ($type === '') {
            $errors['type'] = 'Выберите тип занятия';
        }
        if ($date === '') {
            $errors['date'] = 'Укажите дату';
        }

        if (!empty($errors)) {
            // Данные не прошли проверку: возвращаем форму с кодом 422
            $groups = new GroupRepository();
            http_response_code(422);
            view('lessons/create', [
                'groups' => $groups->all(),
                'errors' => $errors,
                'old'    => $_POST,   // заполнить форму введёнными данными
            ]);
            return;
        }

        $repo = new LessonRepository();
        $repo->add([
            'group_id'   => $groupId,
            'discipline' => $discipline,
            'type'       => $type,
            'date'       => $date,
            'room'       => $room,
            'status'     => 'planned',
        ]);

        // После успешного сохранения — редирект (паттерн POST/Redirect/GET)
        redirect('/lessons');
    }
}
