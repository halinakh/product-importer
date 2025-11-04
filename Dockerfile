FROM php:8.3-cli-alpine

# Install system dependencies and PHP extensions
RUN apk add --no-cache \
    git \
    unzip \
    curl \
    libzip-dev \
    zip \
    oniguruma-dev \
    mysql-client \
    && docker-php-ext-install pdo_mysql mysqli zip opcache \
    && docker-php-ext-enable pdo_mysql mysqli

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Set working directory
WORKDIR /var/www/html

# Copy composer files
COPY composer.json composer.lock ./

# Install PHP dependencies (including dev for now, can optimize later)
RUN composer install --optimize-autoloader --no-interaction --no-scripts

# Copy application files
COPY . .

# Run composer scripts
RUN composer dump-autoload --optimize

# Create var directory and set permissions
RUN mkdir -p /var/www/html/var/cache /var/www/html/var/log \
    && chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html/var

# Keep container running (commands will be executed via docker-compose exec)
CMD ["tail", "-f", "/dev/null"]

