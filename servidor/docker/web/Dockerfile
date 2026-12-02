
ARG DEBIAN_FRONTEND=noninteractive
FROM php:8.5.13-apache

RUN a2enmod rewrite

RUN echo "<Directory /var/www/html>" >> /etc/apache2/sites-available/000-default.conf \
    && echo "Options Indexes FollowSymLinks" >> /etc/apache2/sites-available/000-default.conf \
    && echo "AllowOverride All" >> /etc/apache2/sites-available/000-default.conf \
    && echo "Require all granted" >> /etc/apache2/sites-available/000-default.conf \
    && echo "</Directory>" >> /etc/apache2/sites-available/000-default.conf

RUN apt-get update \
    && apt-get install -y libzip-dev \
    && docker-php-ext-install zip \
    && rm -rf /var/lib/apt/lists/*

RUN pecl install xdebug \
    && docker-php-ext-enable xdebug


COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

VOLUME /var/www/html
WORKDIR /var/www/html
EXPOSE 80
