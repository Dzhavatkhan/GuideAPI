FROM php:8.2-fpm

# Установка только самых необходимых пакетов
RUN apt-get update && apt-get install -y \
    zip \
    unzip \
    && docker-php-ext-install pdo pdo_mysql

# Установка Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Рабочая директория
WORKDIR /var/www

# Копирование только необходимых файлов
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts

# Копирование остальных файлов
COPY . .

EXPOSE 9000
CMD ["php-fpm"]