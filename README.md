```markdown
# Blog App

Простое CRUD-приложение на Laravel для управления статьями блога с категориями и комментариями.

## Технологии

- PHP 8.x
- Laravel 11
- SQLite
- Blade (шаблонизатор)
- CSS (без фреймворков)

## Функционал

- Список всех статей с пагинацией
- Создание новой статьи
- Просмотр статьи с комментариями
- Редактирование статьи
- Удаление статьи
- Категории статей
- Комментарии к статьям
- Flash-сообщения об успехе

## Быстрый старт

### 1. Клонирование репозитория

```bash
git clone https://github.com/AidarMukhitov/app-blog.git
cd app-blog
```

### 2. Установка зависимостей

```bash
composer install
```

### 3. Настройка окружения

```bash
cp .env.example .env
php artisan key:generate
```

### 4. Запуск миграций и сидера

```bash
php artisan migrate:fresh --seed
```

База данных SQLite создастся автоматически. Сидер создаст:
- 5 категорий
- 25-50 статей
- 50-100 комментариев

### 5. Запуск сервера

```bash
php artisan serve
```

Откройте в браузере: **http://localhost:8000**

## Структура базы данных

```sql
categories
- id
- name
- slug
- timestamps

posts
- id
- category_id (foreign key)
- title
- slug
- content
- timestamps

comments
- id
- post_id (foreign key)
- author
- content
- timestamps
```

## Связи моделей

- **Category** имеет много **Post**
- **Post** принадлежит **Category**
- **Post** имеет много **Comment**
- **Comment** принадлежит **Post**

## Маршруты

| Method | URI | Name | Description |
|--------|-----|------|-------------|
| GET | / | posts.index | Список статей |
| GET | posts/create | posts.create | Форма создания |
| POST | posts | posts.store | Сохранение статьи |
| GET | posts/{post} | posts.show | Просмотр статьи |
| GET | posts/{post}/edit | posts.edit | Форма редактирования |
| PUT | posts/{post} | posts.update | Обновление статьи |
| DELETE | posts/{post} | posts.destroy | Удаление статьи |

## Требования

- PHP >= 8.1
- Composer
- Расширение pdo_sqlite
```
