FROM php:8.1-fpm

# 1. Устанавливаем системные зависимости через apt-get
# В Debian пакеты называются иначе (часто заканчиваются на -dev)
RUN apt-get update && apt-get install -y \
    libpq-dev \
    libpng-dev \
    libzip-dev \
    postgresql-client \
    zip \
    unzip \
    git \
    curl \
    && rm -rf /var/lib/apt/lists/*

# 2. Устанавливаем расширения PHP
# Обратите внимание: $PHPIZE_DEPS в Debian-образах уже часто встроен,
# но docker-php-ext-install сам позовет компилятор, если нужно.
RUN docker-php-ext-install pdo_pgsql bcmath gd zip exif

RUN git config --global --add safe.directory /var/www

COPY --from=composer:2.8.10 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

#COPY docker/dev/entrypoint.sh /usr/local/bin/entrypoint.sh
#RUN chmod +x /usr/local/bin/entrypoint.sh

RUN chown -R www-data:www-data /var/www

EXPOSE 9000

#ENTRYPOINT ["entrypoint.sh"]
CMD ["php-fpm"]
