# TODO: review

FROM php:8.1-fpm-alpine

# Системные зависимости
RUN apk add --no-cache postgresql-dev libpng-dev libzip-dev zip unzip netcat-openbsd

# Сборка расширений
RUN apk add --no-cache --virtual .build-deps $PHPIZE_DEPS \
    && docker-php-ext-install pdo_pgsql bcmath gd zip \
    && pecl install redis \
    && docker-php-ext-enable redis \
    && apk del .build-deps

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

# --- ВОТ ТУТ ГЛАВНЫЕ ИЗМЕНЕНИЯ ---

# 1. Копируем только файлы зависимостей
COPY composer.json composer.lock ./

# 2. Ставим зависимости без dev-пакетов и с оптимизацией
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist

# 3. Теперь копируем весь остальной код
COPY . .

# 4. Финализируем автозагрузку Composer (теперь, когда код на месте)
RUN composer dump-autoload --optimize --no-dev --classmap-authoritative

# 5. Настройка прав и entrypoint
COPY docker/prod/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

# Даем права на папки (в проде лучше рекурсивно на всё рабочее окружение)
RUN chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache

EXPOSE 9000

ENTRYPOINT ["entrypoint.sh"]
CMD ["php-fpm"]
