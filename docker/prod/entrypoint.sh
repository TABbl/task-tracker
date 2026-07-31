#!/bin/sh
set -e

echo "Running migrations for production..."
php artisan migrate --force --no-interaction

composer install --no-dev --optimize-autoloader
echo "Running composer install for production..."

# 2. Кэширование для максимальной производительности
echo "Caching config and routes..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

# TODO: add supervisor for queue or smth else
php artisan queue:work

# 3. Запуск основного процесса
exec "$@"
