FROM composer:2 AS composer

FROM php:8.3-fpm-alpine

WORKDIR /var/www/html

RUN apk add --no-cache bash icu-dev libzip-dev mysql-client oniguruma-dev \
    && docker-php-ext-install bcmath intl mbstring pdo_mysql zip \
    && addgroup -g 1000 laravel \
    && adduser -D -G laravel -u 1000 laravel

COPY --from=composer /usr/bin/composer /usr/bin/composer

USER laravel

CMD ["php-fpm"]
