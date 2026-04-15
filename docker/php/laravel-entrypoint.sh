#!/bin/sh
set -e

# Bind-mounted project files are often owned by the host user; PHP-FPM workers run as
# www-data. Ensure Laravel writable paths are usable inside the container.
if [ -d /var/www/storage ]; then
    chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache 2>/dev/null || true
fi

exec docker-php-entrypoint "$@"