#!/usr/bin/env bash
set -e

PORT="${PORT:-8080}"
sed -i "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -i "s/:80/:${PORT}/g" /etc/apache2/sites-available/000-default.conf

DB_CONN="${DB_CONNECTION:-sqlite}"
if [ "$DB_CONN" = "sqlite" ] && [ ! -f /var/www/html/database/database.sqlite ]; then
    touch /var/www/html/database/database.sqlite
fi

php artisan storage:link || true
php artisan migrate --force

# Only run initial seed when the database has no users yet
NEEDS_SEED=$(php <<'PHP'
<?php
require '/var/www/html/vendor/autoload.php';
$app = require '/var/www/html/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
echo \App\Models\User::count() === 0 ? '1' : '0';
PHP
)
if [ "$NEEDS_SEED" = "1" ]; then
    php artisan db:seed --force
fi

# Ensure Apache (www-data) owns storage, cache, and sqlite database directory
chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache /var/www/html/database

php artisan config:cache
php artisan route:cache
php artisan view:cache

exec apache2-foreground
