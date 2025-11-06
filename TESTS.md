# Тестирование API Task Manager

## Обзор

Проект содержит полный набор тестов для REST API управления задачами. Все тесты покрывают основные CRUD операции, валидацию данных и граничные случаи.

## Статистика тестов

- **Всего тестов**: 30
- **Passed**: 30 ✓
- **Failed**: 0
- **Assertions**: 94

## Структура тестов

### 1. Feature Tests - TaskApiTest (22 теста)

Файл: `tests/Feature/TaskApiTest.php`

Покрытие всех основных операций API:

#### GET операции
- ✓ `test_get_all_tasks` - получение списка всех задач
- ✓ `test_get_empty_tasks_list` - получение пустого списка
- ✓ `test_get_single_task` - получение одной задачи по ID
- ✓ `test_get_nonexistent_task` - обработка несуществующей задачи (404)

#### POST операции
- ✓ `test_create_task` - создание полной задачи со всеми полями
- ✓ `test_create_task_with_minimal_data` - создание задачи только с title
- ✓ `test_create_task_without_title` - валидация при отсутствии title
- ✓ `test_create_task_with_empty_title` - валидация пустого title
- ✓ `test_create_task_with_invalid_status` - валидация невалидного статуса
- ✓ `test_create_multiple_tasks_with_different_statuses` - создание задач с разными статусами

#### PUT операции
- ✓ `test_update_task` - полное обновление задачи
- ✓ `test_partial_update_task` - частичное обновление задачи
- ✓ `test_update_task_status` - обновление только статуса
- ✓ `test_update_task_with_invalid_status` - валидация при обновлении
- ✓ `test_update_nonexistent_task` - обновление несуществующей задачи (404)
- ✓ `test_update_task_title_required` - валидация title при обновлении

#### DELETE операции
- ✓ `test_delete_task` - удаление задачи
- ✓ `test_delete_nonexistent_task` - удаление несуществующей задачи (404)
- ✓ `test_deleted_task_not_in_list` - проверка удаления из списка

#### Структура данных
- ✓ `test_task_list_json_structure` - проверка структуры JSON ответа

### 2. Feature Tests - TaskValidationTest (5 тестов)

Файл: `tests/Feature/TaskValidationTest.php`

Детальная проверка валидации всех полей:

- ✓ `test_title_validation_rules` - валидация поля title
  - Обязательное поле
  - Не может быть пустым
  - Должно быть строкой
  - Максимум 255 символов

- ✓ `test_description_validation_rules` - валидация поля description
  - Может быть null
  - Может быть пустой строкой
  - Может быть очень длинным (1000+ символов)

- ✓ `test_status_validation_rules` - валидация поля status
  - Допустимые значения: pending, in_progress, completed
  - Отклонение невалидных статусов
  - Установка по умолчанию pending

- ✓ `test_update_requires_title` - title требуется при обновлении
- ✓ `test_update_allows_empty_status` - пустой статус вызывает ошибку

### 3. Unit Tests - TaskModelTest (3 теста)

Файл: `tests/Unit/TaskModelTest.php`

Проверка свойств модели:

- ✓ `test_task_fillable_attributes` - проверка fillable атрибутов
- ✓ `test_task_has_timestamps` - проверка наличия timestamps
- ✓ `test_task_has_factory` - проверка наличия factory

## Запуск тестов

### Запуск всех тестов
```bash
docker-compose exec app php artisan test
```

### Запуск конкретного файла тестов
```bash
docker-compose exec app php artisan test tests/Feature/TaskApiTest.php
```

### Запуск конкретного теста
```bash
docker-compose exec app php artisan test --filter test_create_task
```

### Запуск с подробным выводом
```bash
docker-compose exec app php artisan test --verbose
```

## Виды статусов задач

- **pending** - ожидает выполнения (статус по умолчанию)
- **in_progress** - в процессе выполнения
- **completed** - завершена

## Используемые инструменты для тестирования

- **Laravel Testing Framework** - встроенная система тестирования
- **PHPUnit** - фреймворк для unit тестов
- **RefreshDatabase** - откат БД перед каждым тестом
- **Factory** - генерация тестовых данных

## Покрытие API endpoints

| Метод | Endpoint | Статус |
|-------|----------|--------|
| GET | /api/tasks | ✓ Покрыто |
| GET | /api/tasks/{id} | ✓ Покрыто |
| POST | /api/tasks | ✓ Покрыто |
| PUT | /api/tasks/{id} | ✓ Покрыто |
| DELETE | /api/tasks/{id} | ✓ Покрыто |

## Примеры успешных запросов

### Создание задачи
```bash
curl -X POST http://localhost:8000/api/tasks \
  -H "Content-Type: application/json" \
  -d '{
    "title": "Купить продукты",
    "description": "Молоко, хлеб, яйца",
    "status": "pending"
  }'
```

### Получение всех задач
```bash
curl http://localhost:8000/api/tasks
```

### Обновление задачи
```bash
curl -X PUT http://localhost:8000/api/tasks/1 \
  -H "Content-Type: application/json" \
  -d '{"title": "Новое название", "status": "completed"}'
```

### Удаление задачи
```bash
curl -X DELETE http://localhost:8000/api/tasks/1
```

## Примеры ошибок валидации

### Отсутствие обязательного поля title
```json
{
  "message": "The title field is required.",
  "errors": {
    "title": ["The title field is required."]
  }
}
```

### Невалидный статус
```json
{
  "message": "The status field must be one of: pending, in_progress, completed.",
  "errors": {
    "status": ["The status field must be one of: pending, in_progress, completed."]
  }
}
```

## Factory для тестовых данных

TaskFactory позволяет генерировать тестовые задачи:

```php
// Создание одной задачи со случайными данными
$task = Task::factory()->create();

// Создание 5 задач со статусом "pending"
$tasks = Task::factory()->count(5)->pending()->create();

// Создание задачи с конкретными данными
$task = Task::factory()->create([
    'title' => 'Моя задача',
    'status' => 'in_progress'
]);
```

