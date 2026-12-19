FROM node:22-alpine AS frontend
WORKDIR /app
COPY package*.json ./
RUN npm ci
COPY . .
RUN npm run build

FROM php:8.4-apache AS app
RUN apt-get update && apt-get install -y git unzip libzip-dev libonig-dev libsqlite3-dev && docker-php-ext-install pdo_sqlite zip mbstring && a2enmod rewrite && sed -i "s/Listen 80/Listen 10000/" /etc/apache2/ports.conf && sed -i "s/:80/:10000/" /etc/apache2/sites-available/000-default.conf && sed -i "s#DocumentRoot /var/www/html#DocumentRoot /var/www/html/public#" /etc/apache2/sites-available/000-default.conf && sed -i "/DocumentRoot/a\\    <Directory /var/www/html/public>\\n        AllowOverride All\\n        Require all granted\\n    </Directory>" /etc/apache2/sites-available/000-default.conf && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . .

RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader

COPY --from=frontend /app/public/build ./public/build

RUN chown -R www-data:www-data storage bootstrap/cache database && chmod -R 775 storage bootstrap/cache database

EXPOSE 10000

CMD ["bash", "-c", "touch database/database.sqlite && php artisan migrate --force && chown www-data:www-data database/database.sqlite && apache2-foreground"]