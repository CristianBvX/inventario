#!/usr/bin/env bash
set -euo pipefail

PORT_TO_USE="${PORT:-80}"

sed -ri "s/^Listen [0-9]+/Listen ${PORT_TO_USE}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${PORT_TO_USE}>/" /etc/apache2/sites-available/000-default.conf

mkdir -p \
  /var/www/html/htdocs/assets \
  /var/www/html/htdocs/admin/assets \
  /var/www/html/htdocs/uploads/equipos \
  /var/www/html/app/backend/runtime \
  /var/www/html/app/frontend/runtime \
  /var/www/html/app/console/runtime

chown -R www-data:www-data \
  /var/www/html/htdocs/assets \
  /var/www/html/htdocs/admin/assets \
  /var/www/html/htdocs/uploads \
  /var/www/html/app/backend/runtime \
  /var/www/html/app/frontend/runtime \
  /var/www/html/app/console/runtime

exec apache2-foreground
