#!/bin/sh
set -e
cd /var/www/html

# The volume is mounted at runtime and hides the folders baked into the image
mkdir -p storage/app/public storage/app/private/license-proofs \
         storage/framework/cache storage/framework/sessions storage/framework/views \
         storage/logs bootstrap/cache

php artisan package:discover --ansi
php artisan storage:link --force || true

# The database may still be starting on a first deploy, so retry migrations a few times
i=0
until php artisan migrate --force; do
    i=$((i+1))
    if [ "$i" -ge 10 ]; then
        echo "Migrations failed after 10 attempts"
        exit 1
    fi
    echo "Database not ready, retrying in 5s..."
    sleep 5
done

# Set SEED_DEMO=true for the first deploy only, then remove the variable
if [ "$SEED_DEMO" = "true" ]; then
    php artisan db:seed --class=DemoDataSeeder --force
fi

php artisan config:cache
php artisan view:cache

# Artisan ran as root, so hand the writable folders back to Apache's user
chown -R www-data:www-data storage bootstrap/cache

exec apache2-foreground