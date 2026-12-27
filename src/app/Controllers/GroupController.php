<?php
// app/Controllers/GroupController.php — управление учебными группами.

declare(strict_types=1);

namespace App\Controllers;

use App\Models\GroupRepository;
use App\Models\LessonRepository;

class GroupController
{
    // GET /groups — список всех групп
    public function index(): void
    {
        $repo   = new GroupRepository();
        $groups = $repo->all();
        view('groups/index', ['groups' => $groups]);
    }

    // GET /groups/{id} — карточка группы и её занятия
    public function show(string $id): void
    {
        $groupRepo  = new GroupRepository();
        $lessonRepo = new LessonRepository();

        $group = $groupRepo->find((int) $id);

        if ($group === null) {
            // Группа не найдена — отдаём 404
            http_response_code(404);
            view('errors/404', ['path' => '/groups/' . $id]);
            return;
        }

        $lessons = $lessonRepo->byGroup((int) $id);
        view('groups/show', ['group' => $group, 'lessons' => $lessons]);
    }
}
