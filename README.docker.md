# Docker для локальной разработки Laravel 12

Этот проект настроен для использования Docker с MySQL для локальной разработки.

## Настройка окружения

### Учетные данные для базы данных

В файле `.env` настроены следующие учетные данные для подключения к MySQL:

```
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=laravel_user
DB_PASSWORD=laravel_password
```

Для доступа к базе данных с правами root:

```
User: root
Password: root_password
```

## Запуск проекта

1. Запустите контейнеры Docker:

```bash
docker-compose up -d
```

2. Выполните миграции базы данных:

```bash
php artisan migrate
```

3. Запустите локальный сервер разработки Laravel:

```bash
php artisan serve
```

## Доступ к phpMyAdmin

Для управления базой данных через phpMyAdmin:

- URL: http://localhost:8080
- Сервер: mysql
- Пользователь: laravel_user
- Пароль: laravel_password

Или используйте учетные данные root:

- Пользователь: root
- Пароль: root_password

## Остановка контейнеров

```bash
docker-compose down
```

## Удаление данных

Для полного удаления томов с данными:

```bash
docker-compose down -v
```