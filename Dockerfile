FROM php:8.3-cli

WORKDIR /var/www/html

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

COPY . .

WORKDIR /var/www/html/src
RUN composer install --no-dev --optimize-autoloader

RUN mkdir -p /var/www/html/src/data \
    && chmod -R 775 /var/www/html/src/data

WORKDIR /var/www/html

CMD php -S 0.0.0.0:${PORT:-10000} -t public public/index.php
