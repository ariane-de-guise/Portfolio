FROM node:22.24.0-alpine@sha256:2dcba0c1231f6aeb65339ab6c76a46f4c1e5f697de5a48243abdcbf50edbc498 AS assets
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci --no-audit --no-fund
COPY vite.config.js ./
COPY resources ./resources
COPY config/projets.php ./config/projets.php
RUN npm run build

FROM composer:2.11.4@sha256:e9b7acaf51666397cca0df2e570b7e1bf01a3bb8154737244025b6e215baaa0e AS composer

FROM dunglas/frankenphp:1.14.3-php8.3-alpine@sha256:de39e297bd212bed71bf6989653fb9fdfd8576e0c82c21e0a799432d38855e6c AS base
RUN install-php-extensions opcache \
    && cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

FROM base AS vendor
COPY --from=composer /usr/bin/composer /usr/bin/composer
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction --no-progress
COPY . .
RUN composer dump-autoload --no-dev --optimize --classmap-authoritative --no-interaction \
    && rm /usr/bin/composer

FROM base
ENV SERVER_NAME=:8080 \
    APP_ENV=production \
    APP_DEBUG=false \
    LOG_CHANNEL=stderr
WORKDIR /app
RUN adduser -D -u 10001 adegiz \
    && setcap -r /usr/local/bin/frankenphp \
    && chown -R adegiz:adegiz /data/caddy /config/caddy
COPY --from=vendor --chown=adegiz:adegiz /app /app
COPY --from=assets --chown=adegiz:adegiz /app/public/build /app/public/build
USER adegiz
EXPOSE 8080
HEALTHCHECK --interval=30s --timeout=5s --start-period=10s --retries=3 \
    CMD wget -q -O /dev/null http://127.0.0.1:8080/up || exit 1
