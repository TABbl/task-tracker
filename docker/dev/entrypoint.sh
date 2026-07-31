#!/bin/sh
#set -e
#
## 2. Установка зависимостей
#composer install
#
## 3. Миграции
#echo "Running migrations..."
#php artisan migrate
#
## 4. Сброс всех кэшей
#echo "Clearing cache..."
#php artisan optimize:clear
#
## 5. Запуск основной команды (которая передана в CMD Dockerfile, т.е. php-fpm)
#exec "$@"
