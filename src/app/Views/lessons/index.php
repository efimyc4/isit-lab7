<h1>Занятия</h1>

<!-- Фильтр по статусу (TODO 2.3) -->
<form method="get" action="/lessons" class="filter-form">
    <label for="status">Фильтр по статусу:</label>
    <select name="status" id="status" onchange="this.form.submit()">
        <option value="" <?= $status === '' ? 'selected' : '' ?>>Все</option>
        <option value="planned"    <?= $status === 'planned'    ? 'selected' : '' ?>>Запланировано</option>
        <option value="not_marked" <?= $status === 'not_marked' ? 'selected' : '' ?>>Не отмечено</option>
        <option value="marked"     <?= $status === 'marked'     ? 'selected' : '' ?>>Отмечено</option>
    </select>
</form>

<p>Найдено: <strong><?= count($lessons) ?></strong></p>

<?php if (empty($lessons)): ?>
    <p class="empty-msg">Занятий с таким статусом нет.</p>
<?php else: ?>
<table class="data-table">
    <thead>
        <tr>
            <th>#</th>
            <th>Дисциплина</th>
            <th>Тип</th>
            <th>Группа</th>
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
            <td><?= e($groupMap[$lesson['group_id']] ?? '?') ?></td>
            <td><?= e($lesson['date']) ?></td>
            <td><?= e($lesson['room']) ?></td>
            <td><span class="badge badge-<?= e($lesson['status']) ?>"><?= statusLabel($lesson['status']) ?></span></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>

<div class="page-actions">
    <a href="/lessons/create" class="btn btn-primary">Добавить занятие</a>
</div>

<?php
// Вспомогательная функция для отображения статуса на русском языке
function statusLabel(string $status): string
{
    return match ($status) {
        'planned'    => 'Запланировано',
        'not_marked' => 'Не отмечено',
        'marked'     => 'Отмечено',
        default      => $status,
    };
}
?>
