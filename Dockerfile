FROM php:8.4-fpm

WORKDIR /var/www/html

COPY . .

CMD ["php-fpm"]