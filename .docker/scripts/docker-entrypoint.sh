#!/bin/ash
set -e

# ============================================================================
# LIS APPLICATION ENTRYPOINT
# ============================================================================

# ----------------------------------------------------------------------------
# Configuration Variables
# ----------------------------------------------------------------------------

DB_HOST="${DB_HOST:-db}"
DB_PORT="${DB_PORT:-5432}"
DEPENDENCY_DIR="${DEPENDENCY_DIR:-vendor}"
ENV_FILE="${ENV_FILE:-.env}"


# ----------------------------------------------------------------------------
# Install Dependencies (If Missing)
# ----------------------------------------------------------------------------

if [ ! -d "$DEPENDENCY_DIR" ]; then
    echo "Installing Composer dependencies..."
    composer install \
        --no-interaction \
        --prefer-dist \
        --optimize-autoloader \
        --no-dev
fi

# ----------------------------------------------------------------------------
# Wait For Database To Be Ready
# ----------------------------------------------------------------------------

echo "Waiting for database ($DB_HOST:$DB_PORT)..."

while ! nc -z "$DB_HOST" "$DB_PORT"; do
    sleep 0.2
done

echo "Database is ready."

# ----------------------------------------------------------------------------
# Database Synchronization
# ----------------------------------------------------------------------------

echo "Running database migrations..."
php artisan migrate --force

# Optional seeding (uncomment if required)
# php artisan db:seed --force

# ----------------------------------------------------------------------------
# Application Key Check
# ----------------------------------------------------------------------------

if grep -q "^APP_KEY=" "$ENV_FILE" && ! grep -q "^APP_KEY=$" "$ENV_FILE"; then
    echo "APP_KEY already exists. Skipping generation."
else
    echo "APP_KEY missing. Generating new key..."
    php artisan key:generate --force
fi

# ----------------------------------------------------------------------------
# Environment-Based Optimization
# ----------------------------------------------------------------------------

if [ "$APP_ENV" = "local" ]; then
    echo "Clearing caches..."
    php artisan optimize:clear
fi

# ----------------------------------------------------------------------------
# Start Main Container Process
# ----------------------------------------------------------------------------

echo "Entrypoint completed. Starting application..."
exec "$@"
