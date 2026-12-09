#!/bin/sh
set -eu

if [ "${RUN_TECHNICAL_MIGRATIONS:-true}" = "true" ]; then
    php artisan migrate --database=application --force --no-interaction
fi

exec "$@"
