# Лабораторная работа №7. REST API на PHP

**Дисциплина:** Информационные системы и информационные технологии  
**Вариант:** 10. Система учёта посещаемости студентов  
**Выполнил:** Литвинцев Ефим

---

## Цель

Расширить серверную часть из лабораторной работы №6 и реализовать REST API:
- три ресурса с полным набором CRUD-операций,
- JSON-ответы с правильными HTTP-кодами (200, 201, 204, 400, 404, 405, 409, 422),
- документация API в docs/api.md,
- результаты тестирования в docs/testing.md.

---

## Структура проекта

```
ist-lab7/
  src/
    public/
      index.php                  -- front controller
      css/style.css              -- стили
    app/
      Core/Router.php            -- маршрутизатор (GET/POST/PUT/PATCH/DELETE + 405)
      helpers.php                -- вспомогательные функции (json_response, json_error и др.)
      Controllers/
        HomeController.php
        LessonController.php
        GroupController.php
        Api/
          LessonApiController.php    -- REST API занятий
          GroupApiController.php     -- REST API групп
          AttendanceApiController.php -- REST API посещаемости
      Models/
        LessonRepository.php
        GroupRepository.php
        AttendanceRepository.php   -- новая модель (добавлена в лабе 7)
      Views/
        ...
    routes/web.php                 -- все маршруты (HTML + API)
    storage/
      lessons.json
      groups.json
      attendances.json             -- новое хранилище (добавлено в лабе 7)
  docs/
    api.md                         -- описание API
    testing.md                     -- результаты тестирования
  images/                          -- скриншоты страниц и API-ответов
```

---

## Запуск

```bash
cd src
php -S localhost:8000 -t public
```

После этого открыть в браузере: http://localhost:8000

API доступен по адресу: http://localhost:8000/api/...

---

## Ресурсы API

| Ресурс | Базовый URL | Описание |
|---|---|---|
| Занятия | /api/lessons | Занятия по дисциплинам |
| Группы | /api/groups | Учебные группы |
| Посещаемость | /api/attendances | Записи о посещаемости |

---

## Эндпоинты API

### Занятия (/api/lessons)

| Метод | URL | Действие |
|---|---|---|
| GET | /api/lessons | Список занятий |
| POST | /api/lessons | Создать занятие |
| GET | /api/lessons/{id} | Получить занятие |
| PUT | /api/lessons/{id} | Обновить занятие |
| DELETE | /api/lessons/{id} | Удалить занятие |

### Группы (/api/groups)

| Метод | URL | Действие |
|---|---|---|
| GET | /api/groups | Список групп |
| POST | /api/groups | Создать группу |
| GET | /api/groups/{id} | Получить группу |
| PUT | /api/groups/{id} | Обновить группу |
| DELETE | /api/groups/{id} | Удалить группу |
| GET | /api/groups/{id}/lessons | Занятия группы |

### Посещаемость (/api/attendances)

| Метод | URL | Действие |
|---|---|---|
| GET | /api/attendances | Список записей |
| POST | /api/attendances | Создать запись |
| GET | /api/attendances/{id} | Получить запись |
| PUT | /api/attendances/{id} | Обновить запись |
| DELETE | /api/attendances/{id} | Удалить запись |

---

## Примеры запросов

### Получить список занятий

```bash
curl http://localhost:8000/api/lessons
```

Ответ (200):
```json
[
  {
    "id": 1,
    "group_id": 1,
    "discipline": "Базы данных",
    "type": "Лекция",
    "date": "2026-10-01",
    "room": "А-301",
    "status": "marked"
  }
]
```

### Создать новое занятие

```bash
curl -X POST http://localhost:8000/api/lessons \
  -H "Content-Type: application/json" \
  -d '{"discipline":"Алгоритмы","group_id":1,"type":"Лекция","date":"2026-11-01","room":"Б-200"}'
```

Ответ (201):
```json
{
  "id": 8,
  "group_id": 1,
  "discipline": "Алгоритмы",
  "type": "Лекция",
  "date": "2026-11-01",
  "room": "Б-200",
  "status": "planned"
}
```

### Ошибка валидации

```bash
curl -X POST http://localhost:8000/api/lessons \
  -H "Content-Type: application/json" \
  -d '{}'
```

Ответ (422):
```json
{
  "error": "Ошибка валидации",
  "details": {
    "discipline": "Название дисциплины обязательно (не менее 2 символов)",
    "group_id": "Укажите корректный ID группы",
    "type": "Укажите тип занятия",
    "date": "Укажите дату"
  }
}
```

### Ресурс не найден

```bash
curl http://localhost:8000/api/lessons/999
```

Ответ (404):
```json
{
  "error": "Занятие не найдено"
}
```

### Удаление группы с занятиями (409 Conflict)

```bash
curl -X DELETE http://localhost:8000/api/groups/1
```

Ответ (409):
```json
{
  "error": "Нельзя удалить группу: у неё есть занятия"
}
```

---

## HTTP-коды ответов

| Код | Когда возвращается |
|---|---|
| 200 | Успешный GET, PUT/PATCH |
| 201 | Успешный POST (создание ресурса) |
| 204 | Успешный DELETE (нет тела ответа) |
| 400 | Тело запроса не является корректным JSON |
| 404 | Ресурс или маршрут не найден |
| 405 | HTTP-метод не поддерживается для этого URL |
| 409 | Конфликт (например, удаление группы с занятиями) |
| 422 | Ошибка валидации полей |
| 500 | Необработанное исключение в коде |

---

## Хранение данных

Данные хранятся в JSON-файлах в каталоге `storage/`:

- `lessons.json` — занятия
- `groups.json` — учебные группы
- `attendances.json` — записи о посещаемости (добавлено в лабе 7)

При записи используется `LOCK_EX` для предотвращения конкурентного доступа.

---

## Вывод

В лабораторной работе №7 реализован REST API для системы учёта посещаемости студентов на основе PHP MVC из лабораторной работы №6:

- маршрутизатор расширен методами PUT, PATCH, DELETE и возвращает 405 с заголовком Allow при неподдерживаемом методе,
- добавлены три ресурса API: занятия, группы, посещаемость,
- все операции CRUD реализованы и возвращают корректные HTTP-коды,
- реализована валидация JSON-тела запроса с подробными сообщениями об ошибках,
- добавлена защита от удаления группы при наличии у неё занятий (код 409),
- вся функциональность проверена через curl-запросы.
