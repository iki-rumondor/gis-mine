#!/bin/sh
set -e

cd /var/www/html

if [ ! -f .env ]; then
    cp .env.example .env
fi

if ! grep -q "^APP_KEY=base64:" .env; then
    php artisan key:generate --force --no-interaction
fi

mkdir -p storage/framework/sessions \
         storage/framework/views \
         storage/framework/cache \
         storage/app/public/reports \
         bootstrap/cache

chown -R www-data:www-data storage bootstrap/cache

if [ ! -L public/storage ]; then
    php artisan storage:link --no-interaction
fi

php artisan migrate --force --no-interaction

USER_COUNT=$(php -r "require 'vendor/autoload.php'; \$app = require 'bootstrap/app.php'; \$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap(); echo App\Models\User::count();")
if [ "$USER_COUNT" = "0" ]; then
    php artisan db:seed --force --no-interaction
fi

php artisan optimize:clear --no-interaction

exec apache2-foreground
