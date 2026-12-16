#!/bin/sh
set -e

# Make Yii writable directories owned by the php-fpm worker user.
mkdir -p /app/runtime /app/web/assets
chown -R www-data:www-data /app/runtime /app/web/assets
chmod -R ug+rwX /app/runtime /app/web/assets

exec "$@"
