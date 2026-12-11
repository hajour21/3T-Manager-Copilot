#!/bin/sh
set -eu

SEED=/seed
for file in agencies.csv clients.csv fournisseurs.csv hotels.csv exchange_rates.csv bookings.csv; do
    if [ ! -f "$SEED/$file" ]; then
        echo "Missing seed file: $SEED/$file" >&2
        exit 1
    fi
done

psql -v ON_ERROR_STOP=1 --username "$POSTGRES_USER" --dbname "$POSTGRES_DB" <<'SQL'
\copy agencies FROM '/seed/agencies.csv' WITH (FORMAT csv, HEADER true, ENCODING 'UTF8')
\copy clients FROM '/seed/clients.csv' WITH (FORMAT csv, HEADER true, ENCODING 'UTF8')
\copy fournisseurs FROM '/seed/fournisseurs.csv' WITH (FORMAT csv, HEADER true, ENCODING 'UTF8')
\copy hotels FROM '/seed/hotels.csv' WITH (FORMAT csv, HEADER true, ENCODING 'UTF8')
\copy exchange_rates FROM '/seed/exchange_rates.csv' WITH (FORMAT csv, HEADER true, ENCODING 'UTF8')
\copy bookings FROM '/seed/bookings.csv' WITH (FORMAT csv, HEADER true, ENCODING 'UTF8')
SQL

psql -v ON_ERROR_STOP=1 -v readonly_password="$BUSINESS_READONLY_PASSWORD" --username "$POSTGRES_USER" --dbname "$POSTGRES_DB" -f /docker-entrypoint-initdb.d/003_analytics.psql
