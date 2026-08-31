FROM php:8.4-fpm-alpine

RUN apk add --no-cache \
        acl \
        fcgi \
        icu-data-full \
        icu-dev \
        libzip-dev \
        postgresql-dev \
    && apk add --no-cache --virtual .build-deps $PHPIZE_DEPS linux-headers \
    && docker-php-ext-install -j$(nproc) intl pdo_pgsql pgsql zip opcache \
    && pecl install apcu \
    && docker-php-ext-enable apcu \
    && apk del .build-deps

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

COPY docker/php/conf.d/symfony.ini /usr/local/etc/php/conf.d/zz-symfony.ini

WORKDIR /var/www/html
