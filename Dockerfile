
FROM php:8.2-apache

# Install PHP MySQL extensions
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Enable Apache rewrite module
RUN a2enmod rewrite

# Configure Apache to listen on Render port 10000
RUN sed -i 's/Listen 80/Listen 10000/' /etc/apache2/ports.conf

RUN sed -i 's/<VirtualHost \*:80>/<VirtualHost *:10000>/' \
    /etc/apache2/sites-available/000-default.conf

# Copy project files
COPY . /var/www/html/

# Set project permissions
RUN chown -R www-data:www-data /var/www/html

# Render web service port
EXPOSE 10000

# Start Apache
CMD ["apache2-foreground"]
