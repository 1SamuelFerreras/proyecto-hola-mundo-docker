FROM php:8.2-apache
# Instalamos la extensión mysqli para PHP
RUN docker-php-ext-install mysqli && docker-php-ext-enable mysqli