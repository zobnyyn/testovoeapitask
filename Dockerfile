FROM php:8.2-fpm

# Установка зависимостей
RUN apt-get update && apt-get install -y \
    build-essential \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    locales \
    zip \
    jpegoptim optipng pngquant gifsicle \
    unzip \
    git \
    curl \
    libonig-dev \
    libxml2-dev \
    sqlite3 \
    libsqlite3-dev \
    && rm -rf /var/lib/apt/lists/*

# Установка PHP расширений
RUN docker-php-ext-install pdo pdo_sqlite pdo_mysql mbstring exif pcntl bcmath gd

# Установка Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Установка рабочей директории
WORKDIR /var/www

# Копирование файлов проекта
COPY . .

# Установка прав доступа
RUN chown -R www-data:www-data /var/www

# Установка зависимостей PHP
RUN composer install --no-interaction --optimize-autoloader

# Генерация key для Laravel
RUN php artisan key:generate || true

# Создание директорий для хранения данных
RUN mkdir -p storage/logs && chmod -R 777 storage bootstrap/cache

# Копирование entrypoint скрипта
COPY entrypoint.sh /usr/local/bin/
RUN chmod +x /usr/local/bin/entrypoint.sh


EXPOSE 9000

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]

