#!/bin/sh
set -e

# Make Yii writable directories owned by the php-fpm worker user.
mkdir -p /app/application/runtime /app/application/web/assets
chown -R www-data:www-data /app/application/runtime /app/application/web/assets
chmod -R ug+rwX /app/application/runtime /app/application/web/assets

exec "$@"
