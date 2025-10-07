# Use official PHP Apache image
FROM php:8.2-apache

# Install required extensions
RUN docker-php-ext-install pdo pdo_mysql mysqli

# Enable Apache mod_rewrite
RUN a2enmod rewrite

# Set working directory
WORKDIR /var/www/html

# Copy project files into container
COPY ./src /var/www/html

# Set permissions
RUN chown -R www-data:www-data /var/www/html