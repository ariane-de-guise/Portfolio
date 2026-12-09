FROM node:22.23.5-alpine@sha256:4e5e4d771c83a7427bf92fa7706b43a3bb0e0374ff2583319a4af2e46e05e694 AS assets
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci --no-audit --no-fund
COPY vite.config.js ./
COPY resources ./resources
COPY config/projets.php ./config/projets.php
RUN npm run build

FROM composer:2.11.3@sha256:faffbcaa22e8687143d4d26d474105f78a9ab13cd2835e3292b52d2768d75e50 AS composer

FROM dunglas/frankenphp:1.14.1-php8.3-alpine@sha256:f1983d35c85df99dd00a784479c6290322290af6c255e7e2b6ec722b0243147a AS base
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
