#!/bin/bash
set -e

cd /var/www/html

# Install dependencies if vendor is missing
if [ ! -d vendor ]; then
    echo "[entrypoint] Installing composer dependencies..."
    composer install --no-interaction --prefer-dist --optimize-autoloader
fi

# Fix storage permissions
chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache

# Sync env vars from Docker environment to .env so artisan can read them
sync_env() {
    local key="$1"
    local value="$2"
    if grep -q "^${key}=" .env 2>/dev/null; then
        sed -i "s|^${key}=.*|${key}=${value}|" .env
    else
        echo "${key}=${value}" >> .env
    fi
}

[ -n "$DADATA_TOKEN" ]  && sync_env "DADATA_TOKEN"  "$DADATA_TOKEN"
[ -n "$DADATA_SECRET" ] && sync_env "DADATA_SECRET" "$DADATA_SECRET"
sync_env "DB_HOST"     "${DB_HOST:-db}"
sync_env "DB_PORT"     "${DB_PORT:-3306}"
sync_env "DB_DATABASE" "${DB_DATABASE:-laravel_db}"
sync_env "DB_USERNAME" "${DB_USERNAME:-laravel_user}"
sync_env "DB_PASSWORD" "${DB_PASSWORD:-laravel_password}"

# Wait for MySQL to be ready
echo "[entrypoint] Waiting for database..."
MAX_RETRIES=30
COUNT=0
until php -r "
try {
    \$pdo = new PDO(
        'mysql:host=' . getenv('DB_HOST') . ';port=' . getenv('DB_PORT') . ';dbname=' . getenv('DB_DATABASE'),
        getenv('DB_USERNAME'),
        getenv('DB_PASSWORD'),
        [PDO::ATTR_TIMEOUT => 3]
    );
    echo 'ok';
} catch (Exception \$e) {
    exit(1);
}
" 2>/dev/null; do
    COUNT=$((COUNT + 1))
    if [ "$COUNT" -ge "$MAX_RETRIES" ]; then
        echo "[entrypoint] ERROR: Cannot connect to database after ${MAX_RETRIES} attempts."
        exit 1
    fi
    echo "[entrypoint] Attempt ${COUNT}/${MAX_RETRIES} — DB not ready, retrying in 2s..."
    sleep 2
done

echo "[entrypoint] Database is ready. Running migrations..."
php artisan migrate --force --no-interaction

echo "[entrypoint] Starting php-fpm..."
exec "$@"
