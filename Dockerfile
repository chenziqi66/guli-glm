FROM php:7.4-apache

RUN apt-get update && apt-get install -y \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install gd pdo pdo_mysql mysqli

RUN a2enmod rewrite

ENV DB_HOST=db
ENV DB_NAME=incentive_system
ENV DB_USER=incentive_user
ENV DB_PASS=incentive_pass

WORKDIR /var/www/html
