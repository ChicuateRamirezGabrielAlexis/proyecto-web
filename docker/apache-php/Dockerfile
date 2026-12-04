FROM php:8.2-apache

RUN docker-php-ext-install pdo pdo_mysql mysqli \
    && a2enmod rewrite proxy proxy_http headers

COPY apache-site.conf /etc/apache2/sites-available/000-default.conf

WORKDIR /var/www/html
