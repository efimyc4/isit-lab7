# Документация REST API

**Система:** Учёт посещаемости студентов  
**Базовый URL:** http://localhost:8000  
**Формат данных:** JSON (Content-Type: application/json)

---

## Общие правила

- Все запросы к `/api/*` возвращают JSON
- Тело POST/PUT/PATCH запросов должно быть валидным JSON
- При отсутствии тела запроса в POST возвращается 400
- При ошибках валидации возвращается 422 с объектом `details`
- Успешное удаление возвращает 204 без тела

---

## HTTP-коды

| Код | Смысл |
|---|---|
| 200 | OK |
| 201 | Created |
| 204 | No Content |
| 400 | Bad Request (некорректный JSON) |
| 404 | Not Found |
| 405 | Method Not Allowed |
| 409 | Conflict |
| 422 | Unprocessable Entity (ошибки валидации) |
| 500 | Internal Server Error |

---

## Ресурс: Занятия

### GET /api/lessons

Возвращает список всех занятий. Поддерживает фильтрацию.

**Параметры запроса (query string):**

| Параметр | Тип | Описание |
|---|---|---|
| status | string | Фильтр по статусу: planned, not_marked, marked |
| group_id | int | Фильтр по ID группы |

**Пример запроса:**
```
GET /api/lessons?status=planned
```

**Пример ответа (200):**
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
  },
  {
    "id": 2,
    "group_id": 2,
    "discipline": "Программирование",
    "type": "Практика",
    "date": "2026-10-03",
    "room": "Б-205",
    "status": "planned"
  }
]
```

---

### GET /api/lessons/{id}

Возвращает одно занятие по ID.

**Параметры пути:**

| Параметр | Тип | Описание |
|---|---|---|
| id | int | ID занятия |

**Пример запроса:**
```
GET /api/lessons/1
```

**Пример ответа (200):**
```json
{
  "id": 1,
  "group_id": 1,
  "discipline": "Базы данных",
  "type": "Лекция",
  "date": "2026-10-01",
  "room": "А-301",
  "status": "marked"
}
```

**Ошибка (404):**
```json
{
  "error": "Занятие не найдено"
}
```

---

### POST /api/lessons

Создаёт новое занятие. Возвращает 201 и заголовок Location.

**Тело запроса:**

| Поле | Тип | Обязательно | Описание |
|---|---|---|---|
| discipline | string | да | Название дисциплины (минимум 2 символа) |
| group_id | int | да | ID учебной группы (>0) |
| type | string | да | Тип: Лекция, Практика, Лабораторная, Семинар |
| date | string | да | Дата в формате YYYY-MM-DD |
| room | string | нет | Аудитория |
| status | string | нет | planned (по умолчанию) / not_marked / marked |

**Пример запроса:**
```bash
curl -X POST http://localhost:8000/api/lessons \
  -H "Content-Type: application/json" \
  -d '{"discipline":"Алгоритмы","group_id":1,"type":"Лекция","date":"2026-11-01","room":"В-100"}'
```

**Пример ответа (201):**
```json
{
  "id": 8,
  "group_id": 1,
  "discipline": "Алгоритмы",
  "type": "Лекция",
  "date": "2026-11-01",
  "room": "В-100",
  "status": "planned"
}
```

**Ошибка валидации (422):**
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

---

### PUT /api/lessons/{id}

Обновляет занятие. Можно передавать только изменяемые поля.

**Пример запроса:**
```bash
curl -X PUT http://localhost:8000/api/lessons/1 \
  -H "Content-Type: application/json" \
  -d '{"status":"marked","room":"А-302"}'
```

**Пример ответа (200):**
```json
{
  "id": 1,
  "group_id": 1,
  "discipline": "Базы данных",
  "type": "Лекция",
  "date": "2026-10-01",
  "room": "А-302",
  "status": "marked"
}
```

---

### DELETE /api/lessons/{id}

Удаляет занятие.

**Пример запроса:**
```bash
curl -X DELETE http://localhost:8000/api/lessons/8
```

**Ответ (204):** тело пустое

**Ошибка (404):**
```json
{
  "error": "Занятие не найдено"
}
```

---

## Ресурс: Группы

### GET /api/groups

Возвращает список всех учебных групп.

**Пример ответа (200):**
```json
[
  {
    "id": 1,
    "name": "ИСТ-23-1",
    "course": 3,
    "students": 25
  },
  {
    "id": 2,
    "name": "ИСТ-23-2",
    "course": 3,
    "students": 22
  }
]
```

---

### GET /api/groups/{id}

Возвращает одну группу по ID.

**Пример запроса:**
```
GET /api/groups/1
```

**Пример ответа (200):**
```json
{
  "id": 1,
  "name": "ИСТ-23-1",
  "course": 3,
  "students": 25
}
```

---

### POST /api/groups

Создаёт новую учебную группу.

**Тело запроса:**

| Поле | Тип | Обязательно | Описание |
|---|---|---|---|
| name | string | да | Название группы (минимум 2 символа) |
| course | int | да | Номер курса (1-6) |
| students | int | да | Количество студентов (>0) |

**Пример запроса:**
```bash
curl -X POST http://localhost:8000/api/groups \
  -H "Content-Type: application/json" \
  -d '{"name":"ИСТ-26-1","course":1,"students":30}'
```

**Пример ответа (201):**
```json
{
  "id": 5,
  "name": "ИСТ-26-1",
  "course": 1,
  "students": 30
}
```

---

### PUT /api/groups/{id}

Обновляет данные группы.

**Пример запроса:**
```bash
curl -X PUT http://localhost:8000/api/groups/5 \
  -H "Content-Type: application/json" \
  -d '{"students":31}'
```

**Пример ответа (200):**
```json
{
  "id": 5,
  "name": "ИСТ-26-1",
  "course": 1,
  "students": 31
}
```

---

### DELETE /api/groups/{id}

Удаляет группу. Если у группы есть занятия, возвращает 409.

**Пример запроса:**
```bash
curl -X DELETE http://localhost:8000/api/groups/5
```

**Ответ (204):** тело пустое

**Ошибка (409 Conflict):**
```json
{
  "error": "Нельзя удалить группу: у неё есть занятия"
}
```

---

### GET /api/groups/{id}/lessons

Возвращает все занятия указанной группы.

**Пример запроса:**
```
GET /api/groups/1/lessons
```

**Пример ответа (200):**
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

---

## Ресурс: Посещаемость

### GET /api/attendances

Возвращает список записей о посещаемости. Поддерживает фильтрацию.

**Параметры запроса:**

| Параметр | Тип | Описание |
|---|---|---|
| lesson_id | int | Фильтр по ID занятия |
| status | string | Фильтр: present, absent, late |

**Пример запроса:**
```
GET /api/attendances?lesson_id=1&status=present
```

**Пример ответа (200):**
```json
[
  {
    "id": 1,
    "lesson_id": 1,
    "student_name": "Иванов Иван",
    "status": "present",
    "note": ""
  }
]
```

---

### GET /api/attendances/{id}

Возвращает одну запись по ID.

**Пример ответа (200):**
```json
{
  "id": 1,
  "lesson_id": 1,
  "student_name": "Иванов Иван",
  "status": "present",
  "note": ""
}
```

---

### POST /api/attendances

Создаёт новую запись о посещаемости.

**Тело запроса:**

| Поле | Тип | Обязательно | Описание |
|---|---|---|---|
| lesson_id | int | да | ID занятия (должно существовать) |
| student_name | string | да | Имя студента (минимум 2 символа) |
| status | string | да | present / absent / late |
| note | string | нет | Примечание |

**Пример запроса:**
```bash
curl -X POST http://localhost:8000/api/attendances \
  -H "Content-Type: application/json" \
  -d '{"lesson_id":1,"student_name":"Петров Пётр","status":"present"}'
```

**Пример ответа (201):**
```json
{
  "id": 8,
  "lesson_id": 1,
  "student_name": "Петров Пётр",
  "status": "present",
  "note": ""
}
```

**Ошибка (404) — занятие не существует:**
```json
{
  "error": "Занятие с id=999 не найдено"
}
```

---

### PUT /api/attendances/{id}

Обновляет запись о посещаемости.

**Пример запроса:**
```bash
curl -X PUT http://localhost:8000/api/attendances/1 \
  -H "Content-Type: application/json" \
  -d '{"status":"late","note":"Опоздал на 10 минут"}'
```

**Пример ответа (200):**
```json
{
  "id": 1,
  "lesson_id": 1,
  "student_name": "Иванов Иван",
  "status": "late",
  "note": "Опоздал на 10 минут"
}
```

---

### DELETE /api/attendances/{id}

Удаляет запись о посещаемости.

**Пример запроса:**
```bash
curl -X DELETE http://localhost:8000/api/attendances/8
```

**Ответ (204):** тело пустое

---

## Обработка ошибок

### 400 Bad Request

Возвращается если тело запроса не является корректным JSON:

```json
{
  "error": "Тело запроса должно быть корректным JSON-объектом"
}
```

### 405 Method Not Allowed

Возвращается если HTTP-метод не поддерживается. Заголовок `Allow` содержит допустимые методы:

```
HTTP/1.1 405 Method Not Allowed
Allow: GET, POST
Content-Type: application/json

{
  "error": "Метод не поддерживается для этого маршрута"
}
```

### 500 Internal Server Error

```json
{
  "error": "Внутренняя ошибка сервера",
  "message": "описание ошибки"
}
```
