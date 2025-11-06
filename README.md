# Task Manager API

REST API для управления списком задач (To-Do List) на PHP с использованием Laravel.

## 📋 Описание

Полнофункциональное API приложение для управления задачами с поддержкой:
- ✅ Создания, чтения, обновления и удаления задач (CRUD)
- ✅ Валидации данных
- ✅ MySQL базы данных
- ✅ Docker контейнеризации
- ✅ Полного покрытия тестами (30 тестов, 94 assertion)

## 🚀 Технический стек

- **Backend**: Laravel 11 (PHP 8.2)
- **Web Server**: Nginx (Alpine)
- **Database**: MySQL 8.0
- **Testing**: PHPUnit + Laravel Testing Framework
- **Containerization**: Docker + Docker Compose

## 📦 Требования

- Docker
- Docker Compose

## 🛠️ Установка и запуск

### 1. Клонируйте репозиторий
```bash
git clone <repository-url>
cd testovoe7
```

### 2. Скопируйте конфигурацию окружения
```bash
cp .env.example .env
```

### 3. Запустите проект через Docker
```bash
docker-compose up -d
```

### 4. Проверьте статус контейнеров
```bash
docker-compose ps
```

Приложение будет доступно по адресу: **http://localhost:8000**

## 📡 API Endpoints

### Получить все задачи
```http
GET /api/tasks
```

**Ответ (200 OK):**
```json
[
  {
    "id": 1,
    "title": "Купить продукты",
    "description": "Молоко, хлеб, яйца",
    "status": "pending",
    "created_at": "2025-11-06T00:07:53.000000Z",
    "updated_at": "2025-11-06T00:07:53.000000Z"
  }
]
```

### Получить одну задачу по ID
```http
GET /api/tasks/{id}
```

**Параметры:**
- `id` (required) - ID задачи

**Ответ (200 OK):**
```json
{
  "id": 1,
  "title": "Купить продукты",
  "description": "Молоко, хлеб, яйца",
  "status": "pending",
  "created_at": "2025-11-06T00:07:53.000000Z",
  "updated_at": "2025-11-06T00:07:53.000000Z"
}
```

### Создать новую задачу
```http
POST /api/tasks
Content-Type: application/json
```

**Тело запроса:**
```json
{
  "title": "Название задачи",
  "description": "Описание задачи (опционально)",
  "status": "pending"
}
```

**Требования к полям:**
- `title` - обязательное, строка, максимум 255 символов
- `description` - опционально, строка, любая длина
- `status` - опционально, одно из: `pending`, `in_progress`, `completed` (по умолчанию: `pending`)

**Ответ (201 Created):**
```json
{
  "id": 2,
  "title": "Название задачи",
  "description": "Описание задачи",
  "status": "pending",
  "created_at": "2025-11-06T00:09:22.000000Z",
  "updated_at": "2025-11-06T00:09:22.000000Z"
}
```

### Обновить задачу
```http
PUT /api/tasks/{id}
Content-Type: application/json
```

**Параметры:**
- `id` (required) - ID задачи

**Тело запроса (опциональное):**
```json
{
  "title": "Новое название",
  "description": "Новое описание",
  "status": "completed"
}
```

**Ответ (200 OK):**
```json
{
  "id": 1,
  "title": "Новое название",
  "description": "Новое описание",
  "status": "completed",
  "created_at": "2025-11-06T00:07:53.000000Z",
  "updated_at": "2025-11-06T00:09:30.000000Z"
}
```

### Удалить задачу
```http
DELETE /api/tasks/{id}
```

**Параметры:**
- `id` (required) - ID задачи

**Ответ (204 No Content):**
```
(пустое тело)
```

## 📊 Статусы задач

| Статус | Описание |
|--------|----------|
| `pending` | ожидает выполнения (по умолчанию) |
| `in_progress` | в процессе выполнения |
| `completed` | завершена |

## 🧪 Тестирование

Проект содержит полный набор тестов с покрытием всех операций API.

### Статистика тестов
- **Всего тестов**: 30
- **Все пройдены**: ✅
- **Assertions**: 94

### Запуск тестов

**Все тесты:**
```bash
docker-compose exec app php artisan test
```

**Конкретный файл:**
```bash
docker-compose exec app php artisan test tests/Feature/TaskApiTest.php
```

**Конкретный тест:**
```bash
docker-compose exec app php artisan test --filter test_create_task
```

**С подробным выводом:**
```bash
docker-compose exec app php artisan test --verbose
```

Подробную информацию о всех тестах смотрите в файле [TESTS.md](TESTS.md)

## 📝 Примеры использования

### Создание задачи с помощью curl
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
  -d '{
    "title": "Новое название",
    "status": "completed"
  }'
```

### Удаление задачи
```bash
curl -X DELETE http://localhost:8000/api/tasks/1
```

## 🔧 Docker команды

### Запуск контейнеров
```bash
docker-compose up -d
```

### Остановка контейнеров
```bash
docker-compose down
```

### Просмотр логов приложения
```bash
docker-compose logs -f app
```

### Просмотр логов БД
```bash
docker-compose logs -f db
```

### Входе в контейнер приложения
```bash
docker-compose exec app bash
```

### Выполнение artisan команды
```bash
docker-compose exec app php artisan <команда>
```

## 📁 Структура проекта

```
.
├── app/
│   ├── Http/Controllers/
│   │   └── TaskController.php      # API контроллер
│   └── Models/
│       └── Task.php                # Модель Task
├── database/
│   ├── factories/
│   │   └── TaskFactory.php         # Factory для тестов
│   └── migrations/
│       └── *_create_tasks_table.php # Миграция таблицы
├── routes/
│   └── api.php                     # API маршруты
├── tests/
│   ├── Feature/
│   │   ├── TaskApiTest.php         # 22 теста API
│   │   └── TaskValidationTest.php  # 5 тестов валидации
│   └── Unit/
│       └── TaskModelTest.php       # 3 unit теста
├── docker-compose.yml              # Docker Compose конфигурация
├── Dockerfile                      # Docker образ
├── nginx.conf                      # Nginx конфигурация
└── README.md                       # Этот файл
```

## 🐛 Обработка ошибок

### Ошибки валидации (422)
```json
{
  "message": "The title field is required.",
  "errors": {
    "title": ["The title field is required."]
  }
}
```

### Задача не найдена (404)
```json
{
  "message": "Not Found",
  "exception": "Illuminate\\Database\\Eloquent\\ModelNotFoundException"
}
```

## 📚 Дополнительно

- Для получения информации о структуре тестов смотрите [TESTS.md](TESTS.md)
- Конфигурация приложения находится в файле `.env`
- Логи приложения находятся в директории `storage/logs/`

## 🤝 Contributing

Этот проект создан как тестовое задание для Junior PHP Developer позиции.

