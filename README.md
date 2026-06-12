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

### 1. Клонирование репозитория

```bash
git clone https://github.com/AidarMukhitov/app-blog.git
cd app-blog
2. Установка зависимостей
bash
composer install
3. Настройка окружения
bash
cp .env.example .env
php artisan key:generate
4. Запуск миграций и сидера
bash
php artisan migrate:fresh --seed
База данных SQLite создастся автоматически.

5. Запуск сервера
bash
php artisan serve
Откройте в браузере: http://localhost:8000
