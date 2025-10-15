## Создание пустого проекта
Откройте терминал и перейдите в папку, где вы хотите разместить ваш сайт. Выполните команду:
```
composer create-project laravel/laravel .
```
Для включения базовой инфраструктуры API(например, маршрутов без сессий и CSRF защиты) выполните:
```
php artisan install:api
```
Чтобы настроить политику совместного использования ресурсов между разными источниками(CORS), выполните
```
php artisan config:publish cors
```
Чтобы сделать файлы из ```storage/app/public``` доступными через веб, создайте символическую ссылку в ```public/storage```
```
php artisan storage:link
```
В корне проекта создайте file ```.htaccess```
```php
RewriteEngine on
RewriteRule ^(.*)$ /public/$1   [L]
```

## Установка проекта из репозитория
1. Склонируйте репозиторий
```
git clone https://github.com/maximtdev/learn-laravel-12.local.git
```
2. Перейдите в папку проекта и установите зависимость
```
cd learn-laravel-12.local
composer install
```
3. Создайте файл конфигурации .env
```
cp .env.example .env
```
4. Сгенерируйте ключ приложения
```
php artisan key:generate
```
5. Настройте подключение к БД. Отредактируйте файл .env, указав параметры вашей MySQL-базы:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=root
DB_PASSWORD=
```
6. Также в файле .env рекомендуется явно указать драйвер сессий (особенно для API):
```
SESSION_DRIVER=file
```
7. Выполните миграции базы данных. Если в проекте есть seeder`ы и вы хотите заполнить БД тестовыми данными, добавьте флаг --seed:
```
php artisan migrate --seed
```
