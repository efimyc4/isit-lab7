<h1>Новое занятие</h1>
<p><a href="/lessons">&larr; К списку занятий</a></p>

<?php
// Вспомогательная функция: выводит старое значение поля (если форма была отправлена с ошибкой)
function old(string $key, array $old, string $default = ''): string
{
    return e($old[$key] ?? $default);
}
?>

<form method="post" action="/lessons" class="create-form">

    <!-- Дисциплина -->
    <div class="form-group <?= isset($errors['discipline']) ? 'has-error' : '' ?>">
        <label for="discipline">Дисциплина *</label>
        <input
            type="text"
            name="discipline"
            id="discipline"
            value="<?= old('discipline', $old) ?>"
            placeholder="Например: Базы данных"
        >
        <?php if (isset($errors['discipline'])): ?>
            <span class="error-msg"><?= e($errors['discipline']) ?></span>
        <?php endif; ?>
    </div>

    <!-- Учебная группа -->
    <div class="form-group <?= isset($errors['group_id']) ? 'has-error' : '' ?>">
        <label for="group_id">Учебная группа *</label>
        <select name="group_id" id="group_id">
            <option value="">-- выберите группу --</option>
            <?php foreach ($groups as $group): ?>
                <option
                    value="<?= e($group['id']) ?>"
                    <?= (string) ($old['group_id'] ?? '') === (string) $group['id'] ? 'selected' : '' ?>
                ><?= e($group['name']) ?> (<?= e($group['course']) ?> курс)</option>
            <?php endforeach; ?>
        </select>
        <?php if (isset($errors['group_id'])): ?>
            <span class="error-msg"><?= e($errors['group_id']) ?></span>
        <?php endif; ?>
    </div>

    <!-- Тип занятия -->
    <div class="form-group <?= isset($errors['type']) ? 'has-error' : '' ?>">
        <label for="type">Тип занятия *</label>
        <select name="type" id="type">
            <option value="">-- выберите тип --</option>
            <?php foreach (['Лекция', 'Практика', 'Лабораторная', 'Семинар'] as $t): ?>
                <option value="<?= e($t) ?>" <?= old('type', $old) === $t ? 'selected' : '' ?>><?= e($t) ?></option>
            <?php endforeach; ?>
        </select>
        <?php if (isset($errors['type'])): ?>
            <span class="error-msg"><?= e($errors['type']) ?></span>
        <?php endif; ?>
    </div>

    <!-- Дата -->
    <div class="form-group <?= isset($errors['date']) ? 'has-error' : '' ?>">
        <label for="date">Дата *</label>
        <input
            type="date"
            name="date"
            id="date"
            value="<?= old('date', $old) ?>"
        >
        <?php if (isset($errors['date'])): ?>
            <span class="error-msg"><?= e($errors['date']) ?></span>
        <?php endif; ?>
    </div>

    <!-- Аудитория -->
    <div class="form-group">
        <label for="room">Аудитория</label>
        <input
            type="text"
            name="room"
            id="room"
            value="<?= old('room', $old) ?>"
            placeholder="Например: А-101"
        >
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Сохранить</button>
        <a href="/lessons" class="btn">Отмена</a>
    </div>
</form>
