#!/bin/bash

# Установка переменных окружения
export DB_HOST=${DB_HOST:-db}
export DB_PORT=${DB_PORT:-3306}
export DB_USERNAME=${DB_USERNAME:-testovoe7}
export DB_PASSWORD=${DB_PASSWORD:-password}
export DB_DATABASE=${DB_DATABASE:-testovoe7}

# Ожидание запуска MySQL (простая проверка через PHP)
until php -r "
try {
    \$pdo = new PDO('mysql:host=$DB_HOST;port=$DB_PORT', '$DB_USERNAME', '$DB_PASSWORD');
    echo 'Connected';
} catch (Exception \$e) {
    throw new Exception('Failed to connect');
}
" 2>/dev/null; do
  echo "Ожидание подключения к MySQL..."
  sleep 3
done

echo "MySQL готова! Выполняю миграции..."

# Выполнение миграций
php artisan migrate --force

echo "Миграции завершены! Запускаю PHP-FPM..."

# Запуск PHP-FPM
exec php-fpm

