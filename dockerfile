FROM php:8.2-cli

RUN apt-get update && apt-get install -y \
    unzip git zip libzip-dev && \
    docker-php-ext-install pdo pdo_mysql

WORKDIR /app
