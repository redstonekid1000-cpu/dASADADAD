FROM php:8.2-apache

# Install PostgreSQL extensions for PHP
RUN apt-get update && apt-get install -y libpq-dev \
    && docker-php-ext-install pdo pdo_pgsql

# Enable Apache rewriting
RUN a2enmod rewrite

# Copy all local project files into Apache's web root
COPY . /var/www/html/

# Set the correct working directory
WORKDIR /var/www/html/

RUN chmod 777 messages.json
