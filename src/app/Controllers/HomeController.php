<?php
// app/Controllers/HomeController.php — главная страница.

declare(strict_types=1);

namespace App\Controllers;

use App\Models\LessonRepository;
use App\Models\GroupRepository;

class HomeController
{
    public function index(): void
    {
        $lessons = new LessonRepository();
        $groups  = new GroupRepository();

        // Считаем статистику для главной страницы
        $allLessons = $lessons->all();
        $stats = [
            'total'      => count($allLessons),
            'marked'     => count(array_filter($allLessons, fn($l) => $l['status'] === 'marked')),
            'not_marked' => count(array_filter($allLessons, fn($l) => $l['status'] === 'not_marked')),
            'planned'    => count(array_filter($allLessons, fn($l) => $l['status'] === 'planned')),
            'groups'     => count($groups->all()),
        ];

        view('home', ['stats' => $stats]);
    }
}
