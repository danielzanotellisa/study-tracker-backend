#!/bin/sh
set -e

# Copy public assets to shared volume so nginx can serve static files
if [ -d /var/www/public ]; then
    cp -rf /var/www/html/public/. /var/www/public/
fi

exec "$@"
