FROM php:8.4.28-apache

RUN docker-php-ext-install mysqli \
    && a2enmod rewrite

COPY ./siruka-web/ /var/www/html/

RUN chown -R www-data:www-data /var/www/html

EXPOSE 80
