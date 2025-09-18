FROM php:8.2-cli

RUN apt-get update && apt-get install -y unzip git zip

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app
COPY . .

RUN composer install
