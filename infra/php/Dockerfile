# syntax=docker/dockerfile:1
FROM composer:2 AS composer
FROM php:8.3-fpm-bookworm AS runtime
RUN apt-get update && apt-get install -y --no-install-recommends nginx supervisor git unzip libsqlite3-dev libzip-dev libonig-dev libxml2-dev libicu-dev libpng-dev libjpeg62-turbo-dev libfreetype6-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) pdo_mysql pdo_sqlite mbstring bcmath zip pcntl dom sockets intl gd \
    && pecl install redis && docker-php-ext-enable redis \
    && rm -rf /var/lib/apt/lists/*
COPY --from=composer /usr/bin/composer /usr/local/bin/composer
WORKDIR /app
ARG SERVICE_PATH
COPY ${SERVICE_PATH}/composer.json ${SERVICE_PATH}/composer.lock ./
RUN --mount=type=cache,target=/tmp/composer-cache COMPOSER_CACHE_DIR=/tmp/composer-cache composer install --no-dev --prefer-dist --no-scripts --no-autoloader --no-interaction
COPY ${SERVICE_PATH}/ ./
COPY infra/php/nginx.conf /etc/nginx/nginx.conf
COPY infra/php/supervisord.conf /etc/supervisor/conf.d/app.conf
RUN printf 'clear_env = no\n' >> /usr/local/etc/php-fpm.d/www.conf \
    && composer dump-autoload --no-dev --optimize --no-interaction \
    && chown -R www-data:www-data storage bootstrap/cache
EXPOSE 80
CMD ["/usr/bin/supervisord", "-n", "-c", "/etc/supervisor/conf.d/app.conf"]

FROM runtime AS test
RUN --mount=type=cache,target=/tmp/composer-cache COMPOSER_CACHE_DIR=/tmp/composer-cache composer install --prefer-dist --no-interaction
RUN touch .env
CMD ["php", "artisan", "test"]
