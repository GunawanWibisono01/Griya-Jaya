#!/usr/bin/env bash
set -e

PORT="${PORT:-8080}"

# Dynamically configure Apache to listen on Railway's assigned $PORT
sed -ri "s/Listen [0-9]+/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

# Ensure runtime directories exist and are writable by www-data
mkdir -p /var/www/html/storage /var/www/html/public/uploads/properties /var/www/html/public/uploads/payments
chown -R www-data:www-data /var/www/html/storage /var/www/html/public/uploads

exec "$@"
