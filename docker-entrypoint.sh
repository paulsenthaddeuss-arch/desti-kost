#!/bin/sh
set -e

PORT="${PORT:-8000}"

# Bind Apache to the port provided by the hosting platform (e.g. Render $PORT)
sed -i "s/^Listen .*/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:[0-9]*>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

# Ensure Laravel writable directories exist
mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

# Symlink public/storage -> storage/app/public
if [ ! -L public/storage ]; then
    php artisan storage:link || true
fi

# Cache configuration and Blade views
php artisan config:cache
php artisan view:cache

# Run pending database migrations and seed demo data only if users table is empty
php artisan migrate --force
if php -r '
require "vendor/autoload.php";
$app = require "bootstrap/app.php";
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
exit(App\Models\User::count() === 0 ? 0 : 1);
'; then
    php artisan db:seed --force
fi

exec apache2-foreground
