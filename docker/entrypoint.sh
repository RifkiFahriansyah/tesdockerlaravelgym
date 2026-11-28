#!/usr/bin/env sh
set -e

# Support dynamic PORT environment variable (Railway, Render, Fly.io, Cloud Run)
if [ -n "${PORT:-}" ] && [ "${PORT}" != "80" ]; then
    sed -ri -e "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
    sed -ri -e "s/:80/:${PORT}/g" /etc/apache2/sites-available/000-default.conf
fi

# Ensure storage subdirectories exist (important when mounting a fresh volume)
mkdir -p \
    /var/www/html/storage/app/private/demo \
    /var/www/html/storage/app/private/payment-proofs \
    /var/www/html/storage/framework/cache/data \
    /var/www/html/storage/framework/sessions \
    /var/www/html/storage/framework/views \
    /var/www/html/storage/logs \
    /var/www/html/bootstrap/cache

chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

# Wait for MySQL database if DB_CONNECTION=mysql
if [ "${DB_CONNECTION:-mysql}" = "mysql" ] && [ -n "${DB_HOST:-}" ]; then
    echo "Menunggu koneksi MySQL di ${DB_HOST}:${DB_PORT:-3306}..."
    tries=0
    until php -r "
        try {
            new PDO(
                'mysql:host=' . getenv('DB_HOST') . ';port=' . (getenv('DB_PORT') ?: '3306') . ';dbname=' . getenv('DB_DATABASE'),
                getenv('DB_USERNAME'),
                getenv('DB_PASSWORD') ?: ''
            );
            exit(0);
        } catch (Throwable \$e) {
            exit(1);
        }
    "; do
        tries=$((tries + 1))
        if [ "$tries" -ge 30 ]; then
            echo "Gagal terhubung ke MySQL setelah 30 percobaan."
            exit 1
        fi
        sleep 2
    done
fi

# Run migrations automatically if enabled (default: true)
if [ "${RUN_MIGRATIONS:-true}" = "true" ]; then
    php artisan migrate --force
fi

# Seed demo data if explicitly enabled
if [ "${SEED_DEMO:-false}" = "true" ]; then
    php artisan db:seed --force
fi

# Cache configuration, routes, and views for production
php artisan config:cache
php artisan route:cache
php artisan view:cache

exec "$@"
