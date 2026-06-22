FROM php:8.3-apache

# Install system dependencies
RUN apt-get update && apt-get install -y \
    libpq-dev \
    git \
    unzip \
    curl \
    libpng-dev \
    libjpeg-dev \
    libwebp-dev \
    libzip-dev \
    && rm -rf /var/lib/apt/lists/*

RUN docker-php-ext-configure gd --with-jpeg --with-webp
    
# Install PHP extensions
RUN docker-php-ext-install -j$(nproc) gd pdo pdo_pgsql zip

# Install Xdebug
RUN pecl install xdebug && docker-php-ext-enable xdebug

# Enable Apache modules
RUN a2enmod rewrite headers

# Configure Apache
COPY 000-default.conf /etc/apache2/sites-available/000-default.conf

# Set error logging
RUN echo "log_errors = On" >> /usr/local/etc/php/conf.d/error-logging.ini && \
    echo "error_log = /dev/stderr" >> /usr/local/etc/php/conf.d/error-logging.ini

# Set permissions
RUN chown -R www-data:www-data /var/www/html && \
    chmod -R 755 /var/www/html

EXPOSE 80