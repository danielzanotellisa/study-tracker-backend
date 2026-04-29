# ─── Stage: deps — install prod composer dependencies ─────────────────────────
FROM composer:2 AS deps

WORKDIR /app

COPY composer.json composer.lock* ./

RUN composer install \
    --no-dev \
    --no-interaction \
    --no-autoloader \
    --prefer-dist \
    --ignore-platform-reqs

COPY . .

RUN composer dump-autoload --no-dev --optimize --classmap-authoritative

# ─── Stage: base — shared PHP extensions ──────────────────────────────────────
FROM php:8.2-fpm-alpine AS base

RUN apk add --no-cache \
        bash \
        libpng-dev \
        libjpeg-turbo-dev \
        libwebp-dev \
        libzip-dev \
        libxml2-dev \
        oniguruma-dev \
        icu-dev \
        curl \
    && docker-php-ext-configure gd --with-jpeg --with-webp \
    && docker-php-ext-install -j$(nproc) \
        pdo_mysql \
        mbstring \
        exif \
        pcntl \
        bcmath \
        gd \
        zip \
        intl \
        xml \
    && rm -rf /tmp/*

WORKDIR /var/www/html

# ─── Stage: dev — adds composer + xdebug; code via volume mount ───────────────
FROM base AS dev

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

RUN apk add --no-cache --virtual .build-deps $PHPIZE_DEPS linux-headers \
    && pecl install xdebug \
    && docker-php-ext-enable xdebug \
    && apk del .build-deps \
    && rm -rf /tmp/* \
    && printf "[xdebug]\nxdebug.mode=develop,debug\nxdebug.client_host=host.docker.internal\nxdebug.client_port=9003\nxdebug.start_with_request=yes\n" \
       > /usr/local/etc/php/conf.d/98-xdebug.ini

COPY docker/php/php.ini       /usr/local/etc/php/conf.d/99-custom.ini
COPY docker/php/php-fpm.conf  /usr/local/etc/php-fpm.d/zzz-custom.conf
COPY docker/php/docker-entrypoint-dev.sh /usr/local/bin/docker-entrypoint.sh

RUN chmod +x /usr/local/bin/docker-entrypoint.sh

EXPOSE 9000
ENTRYPOINT ["docker-entrypoint.sh"]
CMD ["php-fpm"]

# ─── Stage: prod — code + vendor baked in; OPcache enabled ────────────────────
FROM base AS prod

COPY docker/php/php.ini       /usr/local/etc/php/conf.d/99-custom.ini
COPY docker/php/opcache.ini   /usr/local/etc/php/conf.d/98-opcache.ini
COPY docker/php/php-fpm.conf  /usr/local/etc/php-fpm.d/zzz-custom.conf
COPY docker/php/entrypoint.sh /entrypoint.sh

RUN chmod +x /entrypoint.sh

# Vendor from deps stage (prod deps, optimized autoloader)
COPY --from=deps /app/vendor ./vendor

# App code (vendor/ excluded via .dockerignore)
COPY --chown=www-data:www-data . .

RUN mkdir -p storage/framework/{sessions,views,cache} storage/logs bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

USER www-data
EXPOSE 9000
ENTRYPOINT ["/entrypoint.sh"]
CMD ["php-fpm"]
