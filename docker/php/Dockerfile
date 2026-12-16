FROM php:7.2-fpm-alpine

# Extensions required by Yii 2 and the basic app template
RUN apk add --no-cache icu-dev oniguruma-dev libpng-dev freetype-dev libjpeg-turbo-dev \
    && docker-php-ext-configure gd --with-freetype-dir=/usr/include --with-jpeg-dir=/usr/include \
    && docker-php-ext-install -j"$(nproc)" intl mbstring pdo_mysql gd opcache \
    && rm -rf /var/cache/apk/*

# Composer 2.2 LTS is the last line that supports PHP 7.2
RUN apk add --no-cache curl git unzip \
    && curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer --2.2 \
    && rm -rf /root/.composer/cache

# Pass container environment variables (DB_HOST, ...) through to PHP
RUN sed -ri 's/^;clear_env = no/clear_env = no/' /usr/local/etc/php-fpm.d/www.conf

COPY php.ini /usr/local/etc/php/conf.d/app.ini
COPY entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

WORKDIR /app

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
CMD ["php-fpm"]
