<?php
function grpStatusLabel(string $s): string {
    return match ($s) {
        'planned'    => 'Запланировано',
        'not_marked' => 'Не отмечено',
        'marked'     => 'Отмечено',
        default      => $s,
    };
}
?>

<h1>Группа <?= e($group['name']) ?></h1>
<p><a href="/groups">&larr; К списку групп</a></p>

<table class="detail-table">
    <tr><th>Название</th><td><?= e($group['name']) ?></td></tr>
    <tr><th>Курс</th><td><?= e($group['course']) ?></td></tr>
    <tr><th>Студентов</th><td><?= e($group['students']) ?></td></tr>
</table>

<h2>Занятия группы</h2>

<?php if (empty($lessons)): ?>
    <p class="empty-msg">У этой группы нет занятий.</p>
<?php else: ?>
<table class="data-table">
    <thead>
        <tr>
            <th>#</th>
            <th>Дисциплина</th>
            <th>Тип</th>
            <th>Дата</th>
            <th>Аудитория</th>
            <th>Статус</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($lessons as $lesson): ?>
        <tr>
            <td><?= e($lesson['id']) ?></td>
            <td><a href="/lessons/<?= e($lesson['id']) ?>"><?= e($lesson['discipline']) ?></a></td>
            <td><?= e($lesson['type']) ?></td>
            <td><?= e($lesson['date']) ?></td>
            <td><?= e($lesson['room']) ?></td>
            <td><span class="badge badge-<?= e($lesson['status']) ?>"><?= grpStatusLabel($lesson['status']) ?></span></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>
