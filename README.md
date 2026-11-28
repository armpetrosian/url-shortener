# URL Shortener

Веб-приложение на Laravel 11 + Filament v3 для создания коротких ссылок,
отслеживания переходов и управления ссылками через личный кабинет.

## Стек

- Laravel 11
- Filament v3 (личный кабинет: регистрация, логин, управление ссылками, статистика)
- SQLite

## Возможности

- Регистрация и вход
- Восстановление пароля («Забыли пароль?» на странице входа)
- Создание короткой ссылки из оригинального URL
- Редирект по короткой ссылке (`GET /{shortCode}`) с записью перехода (IP, дата/время)
- Список своих ссылок, удаление ссылки
- Просмотр статистики переходов по каждой ссылке и общего количества кликов

## Установка

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
php artisan serve
```

Приложение будет доступно на `http://127.0.0.1:8000`. Корневой URL (`/`)
перенаправляет в личный кабинет `/app`, где можно зарегистрироваться.

## Восстановление пароля

По умолчанию `MAIL_MAILER=log`: письмо со ссылкой для сброса пароля не отправляется,
а пишется в `storage/logs/laravel.log`. Для реальной отправки укажите SMTP в `.env`
(`MAIL_MAILER=smtp`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`).

## Тесты

```bash
php artisan test
```

## Структура

- `App\Models\Link` — короткая ссылка (`original_url`, `short_code`, принадлежит `User`)
- `App\Models\LinkClick` — зафиксированный переход (`ip_address`, `created_at`, принадлежит `Link`)
- `App\Http\Controllers\RedirectController` — публичный редирект + запись клика
- `App\Filament\Resources\LinkResource` — CRUD ссылок и статистика в личном кабинете
