# ==============================================================================
# Stage 1: Build Frontend Assets (Vite + Tailwind CSS 4)
# ==============================================================================
FROM node:22-alpine AS node-builder

WORKDIR /build

# Install dependencies first (cache layer)
COPY package.json package-lock.json ./
RUN npm ci --ignore-scripts

# Copy source and build
COPY resources/ resources/
COPY vite.config.js ./
RUN npm run build

# ==============================================================================
# Stage 2: Install PHP Dependencies
# ==============================================================================
FROM composer:2 AS composer-builder

WORKDIR /build

# Copy composer files first (cache layer)
COPY composer.json composer.lock ./

# Install dependencies without dev packages
RUN composer install \
    --no-dev \
    --no-interaction \
    --no-scripts \
    --no-autoloader \
    --prefer-dist \
    --ignore-platform-reqs

# Copy full source for autoloader generation
COPY . .

# Generate optimized autoloader
RUN composer dump-autoload --optimize --no-dev

# ==============================================================================
# Stage 3: Production Image (PHP 8.3 FPM + Nginx)
# ==============================================================================
FROM php:8.3-fpm-alpine AS production

# Install system dependencies
RUN apk add --no-cache \
    nginx \
    supervisor \
    curl \
    libpng-dev \
    libjpeg-turbo-dev \
    freetype-dev \
    libzip-dev \
    icu-dev \
    oniguruma-dev \
    libxml2-dev \
    ca-certificates \
    && update-ca-certificates

# Install PHP extensions
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
    pdo_mysql \
    mbstring \
    exif \
    pcntl \
    bcmath \
    gd \
    zip \
    intl \
    opcache \
    xml

# Configure PHP for production
RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

# PHP performance tuning
COPY docker/php-production.ini /usr/local/etc/php/conf.d/99-production.ini

# Copy Nginx configuration
COPY docker/nginx.conf /etc/nginx/http.d/default.conf

# Copy Supervisor configuration
COPY docker/supervisord.conf /etc/supervisord.conf

# Set working directory
WORKDIR /var/www/html

# Copy application code
COPY . .

# Copy built assets from previous stages
COPY --from=node-builder /build/public/build public/build/
COPY --from=composer-builder /build/vendor vendor/

# Create required directories and set permissions
RUN mkdir -p \
    storage/app/public \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

# Copy and prepare startup script
COPY docker/start.sh /start.sh
RUN chmod +x /start.sh

# Remove unnecessary files from production image
RUN rm -rf \
    node_modules \
    tests \
    .git \
    .env \
    .env.example \
    .phpunit.result.cache \
    phpunit.xml \
    README.md \
    .editorconfig \
    .gitattributes \
    .gitignore \
    docker-compose*.yml \
    stubs \
    scratch \
    scripts \
    docs

# Expose port 8080 (Fly.io default)
EXPOSE 8080

# Start application via startup script
CMD ["/start.sh"]