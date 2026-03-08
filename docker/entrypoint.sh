#!/bin/bash
set -e

echo "🚀 Starting antrian-admin container..."

# Sync public assets to the shared volume
# The Docker volume mounts empty over /var/www/html/public,
# so we copy the built files from public_build on every startup
echo "📋 Syncing public assets to shared volume..."
cp -a /var/www/html/public_build/. /var/www/html/public/
chown -R www-data:www-data /var/www/html/public

# Wait for MySQL to be ready
echo "⏳ Waiting for MySQL..."
max_retries=30
counter=0
until php -r "try { new PDO('mysql:host=${DB_HOST:-mysql};port=${DB_PORT:-3306}', '${DB_USERNAME:-antrian}', '${DB_PASSWORD:-}'); echo 'ok'; } catch(Exception \$e) { exit(1); }" 2>/dev/null; do
    counter=$((counter + 1))
    if [ $counter -ge $max_retries ]; then
        echo "❌ MySQL not ready after ${max_retries} attempts. Starting anyway..."
        break
    fi
    echo "   Attempt ${counter}/${max_retries}..."
    sleep 2
done
echo "✅ MySQL is ready!"

# Run migrations
echo "📦 Running migrations..."
php artisan migrate --force

# Create admin user via Filament (only on first run)
echo "👤 Creating admin user..."
php artisan make:filament-user --name=Admin --email=admin@admin.com --password=password 2>/dev/null || echo "   Admin user already exists, skipping."

# Publish Filament assets
echo "📦 Publishing Filament assets..."
php artisan filament:assets

# Cache configuration for production
echo "⚡ Caching configuration..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Create storage link if not exists
php artisan storage:link 2>/dev/null || true

echo "✅ Application ready!"

# Start PHP-FPM
exec php-fpm
