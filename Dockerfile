FROM php:8.3.7-cli

RUN apt-get update && apt-get install -y \
    git unzip zip libzip-dev libpq-dev libicu-dev \
    && docker-php-ext-install pdo pdo_pgsql zip intl

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY . .

RUN composer create-project symfony/skeleton:"7.*" .
RUN composer require webapp

RUN composer install

CMD ["php", "-S", "0.0.0.0:8000", "-t", "public"]
