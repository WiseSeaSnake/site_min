# site_min

Заготовка Laravel-сайта: роли, посты, админка (в разработке).

## Стек
- PHP 8.2, Laravel 12/13, MySQL 8.0, OpenServer 6
- Bootstrap 5 (планируется)
- Pint + Larastan (level 5)

## Установка
1. `composer install`
2. Скопировать `.env.example` → `.env`, настроить БД
3. `php artisan key:generate`
4. `php artisan migrate --seed`
5. `composer format` / `composer analyse`

## Структура
- `app/Models` — User, Role, Post
- `database/migrations` — users, roles, role_user, posts
- `database/seeders/RoleSeeder` — роли admin/editor/user