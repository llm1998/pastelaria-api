#
#--------------------------------------------------------------------------
# Multi-stage build for optimized Lumen image
#--------------------------------------------------------------------------
#
FROM php:8.3-fpm-alpine AS base

#
#--------------------------------------------------------------------------
# Essential packages only
#--------------------------------------------------------------------------
#
RUN apk add --no-cache \
    curl \
    zip \
    unzip \
    libpng-dev \
    libjpeg-turbo-dev \
    freetype-dev \
    libzip-dev \
    oniguruma-dev \
    libxml2-dev \
    icu-dev \
    mysql-client \
    supervisor

#
#--------------------------------------------------------------------------
# Essential PHP Extensions for Lumen
#--------------------------------------------------------------------------
#
RUN docker-php-ext-configure gd --with-freetype --with-jpeg && \
    docker-php-ext-configure intl && \
    docker-php-ext-install -j$(nproc) \
        pdo_mysql \
        mbstring \
        zip \
        bcmath \
        gd \
        intl \
        pcntl

#
#--------------------------------------------------------------------------
# Composer Installation
#--------------------------------------------------------------------------
#
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

#
#--------------------------------------------------------------------------
# PHP Configuration (minimal)
#--------------------------------------------------------------------------
#
RUN echo "memory_limit=256M" > /usr/local/etc/php/conf.d/memory.ini && \
    echo "upload_max_filesize=10M" > /usr/local/etc/php/conf.d/upload.ini && \
    echo "post_max_size=10M" >> /usr/local/etc/php/conf.d/upload.ini

#
#--------------------------------------------------------------------------
# Entrypoint Script
#--------------------------------------------------------------------------
#
COPY ./entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

# Set working directory
WORKDIR /var/www/html

# Expose port
EXPOSE 9000

# Set entrypoint
ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]

# Start PHP-FPM
CMD ["php-fpm"]