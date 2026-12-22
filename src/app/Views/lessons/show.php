<?php
function showStatusLabel(string $s): string {
    return match ($s) {
        'planned'    => 'Запланировано',
        'not_marked' => 'Не отмечено',
        'marked'     => 'Отмечено',
        default      => $s,
    };
}
?>

<h1><?= e($lesson['discipline']) ?></h1>
<p><a href="/lessons">&larr; К списку занятий</a></p>

<table class="detail-table">
    <tr><th>ID</th><td><?= e($lesson['id']) ?></td></tr>
    <tr><th>Дисциплина</th><td><?= e($lesson['discipline']) ?></td></tr>
    <tr><th>Тип</th><td><?= e($lesson['type']) ?></td></tr>
    <tr>
        <th>Группа</th>
        <td>
            <?php if ($group): ?>
                <a href="/groups/<?= e($group['id']) ?>"><?= e($group['name']) ?></a>
            <?php else: ?>
                Не найдена
            <?php endif; ?>
        </td>
    </tr>
    <tr><th>Дата</th><td><?= e($lesson['date']) ?></td></tr>
    <tr><th>Аудитория</th><td><?= e($lesson['room']) ?></td></tr>
    <tr>
        <th>Статус</th>
        <td><span class="badge badge-<?= e($lesson['status']) ?>"><?= showStatusLabel($lesson['status']) ?></span></td>
    </tr>
</table>
