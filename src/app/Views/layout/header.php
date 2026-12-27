<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e(config('name')) ?></title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>

<header class="site-header">
    <div class="container">
        <a href="/" class="logo"><?= e(config('name')) ?></a>
        <nav class="main-nav">
            <a href="/">Главная</a>
            <a href="/lessons">Занятия</a>
            <a href="/groups">Группы</a>
            <a href="/lessons/create" class="btn-nav">+ Новое занятие</a>
        </nav>
    </div>
</header>

<main class="container">
