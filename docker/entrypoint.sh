#!/bin/sh
set -e
cd /var/www/html

# Exactly one Apache MPM, enforced again at runtime
rm -f /etc/apache2/mods-enabled/mpm_*.load /etc/apache2/mods-enabled/mpm_*.conf
a2enmod mpm_prefork > /dev/null

echo "== Apache MPM state =="
ls -la /etc/apache2/mods-enabled | grep -i mpm || true
grep -rn "LoadModule mpm" /etc/apache2 2>/dev/null || true
apache2ctl -t 2>&1 || true
echo "== end MPM state =="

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

# Set RUN_SEED=true for the first deploy only, then remove the variable
if [ "$RUN_SEED" = "true" ]; then
    php artisan db:seed --force
fi

# Set SEED_DEMO=true for the first deploy only, then remove the variable
if [ "$SEED_DEMO" = "true" ]; then
    php artisan db:seed --class=DemoDataSeeder --force
fi

php artisan config:cache
php artisan view:cache

# Artisan ran as root, so hand the writable folders back to Apache's user
chown -R www-data:www-data storage bootstrap/cache

exec apache2-foreground