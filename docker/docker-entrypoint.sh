#!/bin/bash
set -e

# Create .env from example if it doesn't exist
if [ ! -f .env ]; then
    echo "Creating .env file..."
    cp .env.example .env
fi

# Install dependencies if vendor directory is missing
if [ ! -d "vendor" ]; then
    echo "Installing Composer dependencies..."
    composer install --no-interaction --optimize-autoloader
fi

# Generate Setup Key if not set
if grep -q "APP_KEY=" .env && [ -z "$(grep "APP_KEY=" .env | cut -d '=' -f 2)" ]; then
    echo "Generating Application Key..."
    php artisan key:generate
fi

# Run Migrations
echo "Running Migrations..."
php artisan migrate --force

# Link Storage
if [ ! -d "public/storage" ]; then
    echo "Linking Storage..."
    php artisan storage:link
fi

# Ensure permissions are correct
echo "Fixing permissions..."
chown -R dev:dev /var/www/storage /var/www/bootstrap/cache

# Execute the CMD (Supervisor)
exec "$@"
