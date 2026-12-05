#!/bin/sh
# ---------------------------------------------------------------------------
# Container start-up for the Laravel API and the scheduler.
#   1. APP_KEY: use the provided value, otherwise generate one once and keep it
#      in the shared storage volume (the API and the scheduler share it).
#   2. Wait until MySQL accepts connections (in addition to the compose healthcheck).
#   3. RUN_MIGRATIONS=true  -> php artisan migrate --force
#      SEED_DEMO=true       -> demo data, only when the database is empty.
# ---------------------------------------------------------------------------
set -e
cd /var/www/html

if [ -z "$APP_KEY" ]; then
    KEY_FILE=storage/app/.app_key
    if [ ! -s "$KEY_FILE" ]; then
        php -r 'echo "base64:".base64_encode(random_bytes(32));' > "$KEY_FILE"
        echo "[entrypoint] APP_KEY generated and stored in $KEY_FILE"
    fi
    export APP_KEY="$(cat "$KEY_FILE")"
fi

echo "[entrypoint] Waiting for MySQL at ${DB_HOST}:${DB_PORT:-3306}..."
i=0
until php -r 'try { new PDO("mysql:host=".getenv("DB_HOST").";port=".(getenv("DB_PORT") ?: 3306).";dbname=".getenv("DB_DATABASE"), getenv("DB_USERNAME"), getenv("DB_PASSWORD")); } catch (Throwable $e) { exit(1); }'; do
    i=$((i + 1))
    if [ "$i" -ge 60 ]; then
        echo "[entrypoint] MySQL is still unreachable after 120 s, aborting." >&2
        exit 1
    fi
    sleep 2
done
echo "[entrypoint] MySQL is ready."

if [ "${RUN_MIGRATIONS:-false}" = "true" ]; then
    php artisan migrate --force
    if [ "${SEED_DEMO:-false}" = "true" ]; then
        php artisan demo:seed-si-vide
    fi
fi

chown -R www-data:www-data storage bootstrap/cache 2>/dev/null || true

exec "$@"
