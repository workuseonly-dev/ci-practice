FROM php:8.5.12-fpm-alpine
RUN apk add --no-cache libpq-dev && docker-php-ext-install pdo_pgsql pcntl
RUN apk add --no-cache --virtual .build-deps $PHPIZE_DEPS \
    && pecl install redis \
    && docker-php-ext-enable redis \
    && apk del .build-deps
WORKDIR /app
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts
COPY . .
RUN composer dump-autoload --no-dev
RUN chown -R www-data:www-data storage bootstrap/cache
