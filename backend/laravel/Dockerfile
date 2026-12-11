FROM php:8.4-cli-bookworm

WORKDIR /var/www/html

RUN apt-get update \
    && apt-get install -y --no-install-recommends libpq-dev libonig-dev unzip \
    && docker-php-ext-install pdo_pgsql pgsql bcmath mbstring \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY composer.json composer.lock ./
RUN composer install --no-interaction --no-progress --prefer-dist --no-dev --no-scripts

COPY . .
RUN composer dump-autoload --no-interaction --no-dev --optimize

RUN useradd --create-home --uid 10001 --shell /usr/sbin/nologin appuser \
    && chown -R appuser:appuser storage bootstrap/cache

COPY docker/entrypoint.sh /usr/local/bin/3t-laravel-entrypoint
RUN chmod 0755 /usr/local/bin/3t-laravel-entrypoint

USER appuser

EXPOSE 8000
ENTRYPOINT ["3t-laravel-entrypoint"]
CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]
