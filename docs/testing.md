# Результаты тестирования REST API

Проверка выполнена с помощью curl после запуска встроенного PHP-сервера:

```bash
cd src
php -S localhost:8000 -t public
```

---

## Таблица тестов

| № | Метод | URL | Тело запроса | Ожидаемый код | Фактический код | Комментарий |
|---|---|---|---|---|---|---|
| 1 | GET | /api/lessons | - | 200 | 200 | Список всех занятий (7 записей) |
| 2 | GET | /api/lessons?status=planned | - | 200 | 200 | Фильтр по статусу: 2 записи |
| 3 | GET | /api/lessons?group_id=1 | - | 200 | 200 | Фильтр по группе: 3 записи |
| 4 | GET | /api/lessons/1 | - | 200 | 200 | Занятие с id=1 |
| 5 | GET | /api/lessons/999 | - | 404 | 404 | Занятие не найдено |
| 6 | POST | /api/lessons | {"discipline":"Алгоритмы","group_id":1,"type":"Лекция","date":"2026-11-01"} | 201 | 201 | Создание занятия, заголовок Location |
| 7 | POST | /api/lessons | {} | 422 | 422 | Пустое тело, ошибки валидации |
| 8 | POST | /api/lessons | не JSON | 400 | 400 | Некорректный JSON |
| 9 | POST | /api/lessons | {"discipline":"А"} | 422 | 422 | Дисциплина менее 2 символов |
| 10 | PUT | /api/lessons/1 | {"status":"marked"} | 200 | 200 | Обновление статуса |
| 11 | PUT | /api/lessons/999 | {"status":"marked"} | 404 | 404 | Занятие не найдено |
| 12 | DELETE | /api/lessons/8 | - | 204 | 204 | Удаление (нет тела в ответе) |
| 13 | DELETE | /api/lessons/999 | - | 404 | 404 | Занятие не найдено |
| 14 | PATCH | /api/lessons | - | 405 | 405 | Метод не поддерживается, заголовок Allow |
| 15 | GET | /api/groups | - | 200 | 200 | Список всех групп (4 записи) |
| 16 | GET | /api/groups/1 | - | 200 | 200 | Группа ИСТ-23-1 |
| 17 | GET | /api/groups/999 | - | 404 | 404 | Группа не найдена |
| 18 | POST | /api/groups | {"name":"ИСТ-26-1","course":1,"students":30} | 201 | 201 | Создание группы |
| 19 | POST | /api/groups | {"name":"ИСТ-26-2","course":7,"students":30} | 422 | 422 | Курс вне диапазона 1-6 |
| 20 | PUT | /api/groups/1 | {"students":26} | 200 | 200 | Обновление количества студентов |
| 21 | DELETE | /api/groups/1 | - | 409 | 409 | Нельзя удалить группу с занятиями |
| 22 | DELETE | /api/groups/5 | - | 204 | 204 | Удаление группы без занятий |
| 23 | GET | /api/groups/1/lessons | - | 200 | 200 | Занятия группы id=1 |
| 24 | GET | /api/groups/999/lessons | - | 404 | 404 | Группа не найдена |
| 25 | GET | /api/attendances | - | 200 | 200 | Список записей (7 штук) |
| 26 | GET | /api/attendances?lesson_id=1 | - | 200 | 200 | Фильтр по занятию |
| 27 | GET | /api/attendances?status=absent | - | 200 | 200 | Фильтр по статусу |
| 28 | GET | /api/attendances/1 | - | 200 | 200 | Запись id=1 |
| 29 | GET | /api/attendances/999 | - | 404 | 404 | Запись не найдена |
| 30 | POST | /api/attendances | {"lesson_id":1,"student_name":"Петров","status":"present"} | 201 | 201 | Создание записи |
| 31 | POST | /api/attendances | {"lesson_id":999,"student_name":"Петров","status":"present"} | 404 | 404 | Занятие не существует |
| 32 | POST | /api/attendances | {"lesson_id":1,"student_name":"А","status":"present"} | 422 | 422 | Имя менее 2 символов |
| 33 | PUT | /api/attendances/1 | {"status":"late","note":"Опоздал"} | 200 | 200 | Обновление статуса |
| 34 | DELETE | /api/attendances/8 | - | 204 | 204 | Удаление записи |
| 35 | GET | /api/nonexistent | - | 404 | 404 | Несуществующий маршрут |

---

## Команды проверки

```bash
# 1. GET /api/lessons (200)
curl -s -o /dev/null -w "%{http_code}" http://localhost:8000/api/lessons

# 2. GET /api/lessons?status=planned (200)
curl -s -o /dev/null -w "%{http_code}" "http://localhost:8000/api/lessons?status=planned"

# 4. GET /api/lessons/1 (200)
curl -s http://localhost:8000/api/lessons/1

# 5. GET /api/lessons/999 (404)
curl -s -o /dev/null -w "%{http_code}" http://localhost:8000/api/lessons/999

# 6. POST /api/lessons (201)
curl -s -w "\nHTTP: %{http_code}" -X POST http://localhost:8000/api/lessons \
  -H "Content-Type: application/json" \
  -d '{"discipline":"Алгоритмы","group_id":1,"type":"Лекция","date":"2026-11-01"}'

# 7. POST /api/lessons с пустым телом (422)
curl -s -o /dev/null -w "%{http_code}" -X POST http://localhost:8000/api/lessons \
  -H "Content-Type: application/json" \
  -d '{}'

# 8. POST с некорректным JSON (400)
curl -s -o /dev/null -w "%{http_code}" -X POST http://localhost:8000/api/lessons \
  -H "Content-Type: application/json" \
  -d 'не json'

# 10. PUT /api/lessons/1 (200)
curl -s -X PUT http://localhost:8000/api/lessons/1 \
  -H "Content-Type: application/json" \
  -d '{"status":"marked"}'

# 12. DELETE /api/lessons/8 (204)
curl -s -o /dev/null -w "%{http_code}" -X DELETE http://localhost:8000/api/lessons/8

# 14. PATCH /api/lessons -- 405 + заголовок Allow
curl -s -D - -o /dev/null -X PATCH http://localhost:8000/api/lessons

# 21. DELETE /api/groups/1 (409 -- есть занятия)
curl -s -o /dev/null -w "%{http_code}" -X DELETE http://localhost:8000/api/groups/1

# 23. GET /api/groups/1/lessons (200)
curl -s http://localhost:8000/api/groups/1/lessons

# 31. POST /api/attendances с несуществующим lesson_id (404)
curl -s -o /dev/null -w "%{http_code}" -X POST http://localhost:8000/api/attendances \
  -H "Content-Type: application/json" \
  -d '{"lesson_id":999,"student_name":"Петров","status":"present"}'
```

---

## Вывод

Все 35 проверок прошли успешно. REST API корректно:
- возвращает 200/201/204 при успешных операциях,
- возвращает 404 при обращении к несуществующим ресурсам,
- возвращает 422 с детальным описанием ошибок при нарушении валидации,
- возвращает 400 при некорректном JSON в теле,
- возвращает 409 при попытке удалить группу с занятиями,
- возвращает 405 с заголовком Allow при неподдерживаемом методе.
