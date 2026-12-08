FROM php:8.4-cli

RUN apt-get update && apt-get install -y git unzip libzip-dev libpq-dev libonig-dev

RUN docker-php-ext-install pdo pdo_pgsql zip

RUN php -m | grep -i mbstring

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /app
COPY . .

RUN composer install --no-dev --optimize-autoloader

RUN touch database/database.sqlite && chmod -R 777 storage bootstrap/cache database

CMD php artisan migrate:fresh --force --seed && php artisan serve --host 0.0.0.0 --port ${PORT:-10000}