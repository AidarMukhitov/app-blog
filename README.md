# Blog App

Простое CRUD-приложение на Laravel для управления статьями блога с категориями и комментариями.

## Технологии

- PHP 8.x
- Laravel 11
- SQLite
- Blade (шаблонизатор)
- CSS

## Функционал

- Список всех статей с пагинацией
- Создание новой статьи
- Просмотр статьи с комментариями
- Редактирование статьи
- Удаление статьи
- Категории статей
- Комментарии к статьям

## Быстрый старт

```bash
git clone https://github.com/AidarMukhitov/app-blog.git
cd app-blog
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

## Откройте в браузере: http://localhost:8000
