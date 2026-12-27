<h1>Учебные группы</h1>

<?php if (empty($groups)): ?>
    <p class="empty-msg">Группы не найдены.</p>
<?php else: ?>
<table class="data-table">
    <thead>
        <tr>
            <th>#</th>
            <th>Название</th>
            <th>Курс</th>
            <th>Студентов</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($groups as $group): ?>
        <tr>
            <td><?= e($group['id']) ?></td>
            <td><a href="/groups/<?= e($group['id']) ?>"><?= e($group['name']) ?></a></td>
            <td><?= e($group['course']) ?></td>
            <td><?= e($group['students']) ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>
