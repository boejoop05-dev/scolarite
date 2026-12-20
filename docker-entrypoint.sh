#!/bin/sh
set -e

# Render indique le port à utiliser dans la variable PORT
PORT="${PORT:-10000}"
sed -i "s/Listen 80/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/:80>/:${PORT}>/" /etc/apache2/sites-available/000-default.conf

# Création des tables
php artisan migrate --force

# Comptes de démonstration : seulement si RUN_SEED=true
if [ "$RUN_SEED" = "true" ]; then
    php artisan db:seed --force || true
fi

php artisan config:cache
php artisan route:cache
php artisan view:cache

chown -R www-data:www-data storage bootstrap/cache

exec apache2-foreground
