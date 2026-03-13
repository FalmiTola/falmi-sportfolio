# Use PHP with Apache
FROM php:8.1-apache

# Enable Apache mod_rewrite for clean URLs
RUN a2enmod rewrite

# Set the working directory
WORKDIR /var/www/html

# Copy all project files into the container
COPY . /var/www/html

# Ensure Apache serves from the correct directory (root contains index.php)
# Your index.php is in the root, so no need to change DocumentRoot

# Expose port 80
EXPOSE 80

# Start Apache
CMD ["apache2-foreground"]