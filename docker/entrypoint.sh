#!/bin/sh
set -e

cd /var/www/html

if [ ! -f .env ]; then
  cp .env.example .env
fi

if [ ! -d vendor ]; then
  composer install --no-interaction --prefer-dist --optimize-autoloader
fi

if [ ! -f database/database.sqlite ]; then
  touch database/database.sqlite
fi

php artisan key:generate --force --no-interaction || true

chown -R www-data:www-data storage bootstrap/cache database/database.sqlite || true

exec "$@"
