#!/usr/bin/env bash
set -euo pipefail

PORT="${PORT:-8080}"

# Bind Apache dynamically to Render's assigned $PORT
echo "Listen ${PORT}" > /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:[0-9]*>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

# Ensure moodledata exists and is writable by Apache
mkdir -p "${MOODLE_DATAROOT:-/var/www/moodledata}"
chown -R www-data:www-data "${MOODLE_DATAROOT:-/var/www/moodledata}"

exec apache2-foreground
