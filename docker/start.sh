#!/bin/sh
# =============================================================================
# Masarat Platform — Startup Script
# =============================================================================
set -e

echo "=========================================="
echo "  🚀 Starting Masarat Platform..."
echo "=========================================="

cd /var/www/html

# --------------------------------------------------------------------------
# 1. Storage Directories & Link
# --------------------------------------------------------------------------
echo "📁 Initializing storage directories..."
mkdir -p /var/www/html/storage/app/public
mkdir -p /var/www/html/storage/app/livewire-tmp
chown -R www-data:www-data /var/www/html/storage/app

if [ ! -L public/storage ]; then
    echo "📁 Creating storage symlink..."
    php artisan storage:link --force
fi

# --------------------------------------------------------------------------
# 2. Cache Configuration (for production performance)
# --------------------------------------------------------------------------
echo "⚡ Caching configuration..."
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

# --------------------------------------------------------------------------
# 3. Run Migrations (only in production, non-destructive)
# --------------------------------------------------------------------------
echo "🗄️ Running database migrations..."
php artisan migrate --force --no-interaction

# --------------------------------------------------------------------------
# 4. Set Permissions
# --------------------------------------------------------------------------
echo "🔒 Setting permissions..."
chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache

# --------------------------------------------------------------------------
# 5. Start Supervisor (Nginx + PHP-FPM + Queue Worker)
# --------------------------------------------------------------------------
echo "=========================================="
echo "  ✅ Platform ready! Starting services..."
echo "=========================================="

exec /usr/bin/supervisord -c /etc/supervisord.conf
