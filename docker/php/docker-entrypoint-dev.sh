#!/bin/sh
set -e

# Auto-install composer dependencies on first boot if vendor is missing
if [ ! -f /var/www/html/vendor/autoload.php ]; then
    echo "[entrypoint] vendor/ not found — running composer install..."
    composer install --no-interaction --prefer-dist
fi

exec "$@"
