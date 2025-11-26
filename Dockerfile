# Use PHP FPM base image
FROM php:8.2-fpm

# Install system dependencies & PHP extensions
RUN apt-get update && apt-get install -y \
    git \
    curl \
    zip \
    unzip \
    libzip-dev \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    npm \
    nodejs \
    default-mysql-client \
    && docker-php-ext-install pdo_mysql zip

# Install Composer
COPY --from=composer:2.6 /usr/bin/composer /usr/bin/composer

# Set working directory inside container
WORKDIR /var/www

# Copy all project files into container
COPY . .

# Set proper permissions and required folders
RUN mkdir -p storage/app/public \
    && mkdir -p storage/app/public/application-webgl/unzipped \
    && mkdir -p bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

# ✅ PHP upload limits (for large files like WebGL/360 video)
RUN echo "upload_max_filesize=2G\npost_max_size=2G\nmemory_limit=512M" > /usr/local/etc/php/conf.d/uploads.ini

# Install PHP dependencies & create symlink
RUN composer install --no-interaction --prefer-dist --optimize-autoloader --no-scripts \
    && php artisan storage:link

# Install Node dependencies & build frontend assets
RUN npm install && npm run prod

# Expose port expected by Railway
EXPOSE 8080

# ✅ Laravel final prep (after Railway injects .env)
CMD php artisan config:clear && \
    php artisan config:cache && \
    php artisan route:cache && \
    php artisan view:cache && \
    php artisan migrate --force && \
    chmod -R 775 storage bootstrap/cache public/storage && \
    php -S 0.0.0.0:8080 -t public
