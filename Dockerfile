FROM php:8.2-fpm-alpine

RUN apk add --no-cache $PHPIZE_DEPS \
    && docker-php-ext-install pdo pdo_mysql \
    && pecl install redis \
    && docker-php-ext-enable redis

WORKDIR /var/www/html

COPY app /var/www/html
COPY app/php.ini /usr/local/etc/php/conf.d/app.ini