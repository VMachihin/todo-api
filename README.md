# To-Do List API

Простое REST API для управления списком задач, реализованное на Laravel.

## Требования

- PHP 8+
- Composer
- SQLite

## Установка и запуск

1. Клонировать репозиторий:

```bash
git clone <ссылка-на-репозиторий>
cd <имя-проекта>
```

2. Установить зависимости:

```bash
composer install
```

3. Создать файл окружения:

```bash
cp .env.example .env
```

4. Сгенерировать ключ приложения:

```bash
php artisan key:generate
```

5. Создать файл базы данных SQLite:

```bash
touch database/database.sqlite
```

6. Указать настройки базы данных в .env:

```bash
DB_CONNECTION=sqlite
DB_DATABASE=/абсолютный/путь/до/проекта/database/database.sqlite
```

7. Выполнить миграции:

```bash
php artisan migrate
```

8. Запустить сервер:

```bash
php artisan serve
```

Приложение будет доступно по адресу:

```bash
http://127.0.0.1:8000
```

### API маршруты

Получить список всех задач
GET /api/tasks

Получить одну задачу
GET /api/tasks/{id}

Создать задачу
POST /api/tasks

Тело запроса:
{
"title": "Купить продукты",
"description": "Молоко, хлеб, яйца",
"status": "pending"
}

Обновить задачу
PUT /api/tasks/{id}
{
"title": "Купить продукты и воду",
"description": "Молоко, хлеб, яйца, вода",
"status": "done"
}

Удалить задачу
DELETE /api/tasks/{id}

### Валидация

- title обязателен
- status обязателен
  -допустимые значения status:
  - pending
  - in_progress
  - done

### Использованные технологии

Laravel
PHP
SQLite
