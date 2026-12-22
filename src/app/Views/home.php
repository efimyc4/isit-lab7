<h1>Система учёта посещаемости студентов</h1>
<p>Добро пожаловать! Здесь ведётся учёт занятий и отметок посещаемости.</p>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-value"><?= e($stats['total']) ?></div>
        <div class="stat-label">Всего занятий</div>
    </div>
    <div class="stat-card stat-marked">
        <div class="stat-value"><?= e($stats['marked']) ?></div>
        <div class="stat-label">Отмечено</div>
    </div>
    <div class="stat-card stat-not-marked">
        <div class="stat-value"><?= e($stats['not_marked']) ?></div>
        <div class="stat-label">Не отмечено</div>
    </div>
    <div class="stat-card stat-planned">
        <div class="stat-value"><?= e($stats['planned']) ?></div>
        <div class="stat-label">Запланировано</div>
    </div>
    <div class="stat-card">
        <div class="stat-value"><?= e($stats['groups']) ?></div>
        <div class="stat-label">Учебных групп</div>
    </div>
</div>

<div class="home-links">
    <a href="/lessons" class="btn">Список занятий</a>
    <a href="/lessons/create" class="btn btn-primary">Добавить занятие</a>
    <a href="/groups" class="btn">Учебные группы</a>
</div>
