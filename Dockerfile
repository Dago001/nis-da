FROM php:8.4-apache

# Install system dependencies required by Moodle 5.1 & PostgreSQL
RUN apt-get update && apt-get install -y --no-install-recommends \
    libpq-dev \
    libicu-dev \
    libzip-dev \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    libxml2-dev \
    libsodium-dev \
    libxslt1-dev \
    unzip \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
        pgsql \
        pdo_pgsql \
        intl \
        soap \
        sodium \
        gd \
        zip \
        exif \
        opcache \
        xsl \
    && a2enmod rewrite headers deflate expires \
    && rm -rf /var/lib/apt/lists/*

# PHP production & performance tuning for Moodle 5.1
RUN { \
    echo 'max_input_vars = 5000'; \
    echo 'memory_limit = 512M'; \
    echo 'upload_max_filesize = 32M'; \
    echo 'post_max_size = 32M'; \
    echo 'max_execution_time = 120'; \
    echo 'expose_php = Off'; \
    echo 'zend.exception_ignore_args = On'; \
    echo 'display_errors = Off'; \
    echo 'log_errors = On'; \
    echo 'zlib.output_compression = On'; \
    echo 'zlib.output_compression_level = 6'; \
    echo 'opcache.enable = 1'; \
    echo 'opcache.memory_consumption = 256'; \
    echo 'opcache.interned_strings_buffer = 32'; \
    echo 'opcache.max_accelerated_files = 20000'; \
    echo 'opcache.validate_timestamps = 1'; \
    echo 'opcache.revalidate_freq = 60'; \
    echo 'realpath_cache_size = 4096K'; \
    echo 'realpath_cache_ttl = 600'; \
} > /usr/local/etc/php/conf.d/nisda.ini

WORKDIR /var/www/html

# Copy Moodle 5.1 application (including theme_nisda, plugins & CLI scripts)
COPY moodle /var/www/html/moodle

# Install Composer production dependencies for Moodle 5.1
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
RUN cd /var/www/html/moodle && composer install --no-dev --classmap-authoritative --no-interaction --optimize-autoloader

# Install dynamic Render + Neon PostgreSQL config.php
COPY docker/moodle-config.php /var/www/html/moodle/config.php

# Configure Apache vhost pointing to Moodle 5.1 public/ directory
COPY docker/apache-nisda.conf /etc/apache2/sites-available/000-default.conf

# Install startup entrypoint script
COPY docker/start.sh /usr/local/bin/start-nisda.sh
RUN sed -i 's/\r$//' /usr/local/bin/start-nisda.sh \
    && chmod +x /usr/local/bin/start-nisda.sh \
    && mkdir -p /var/www/moodledata \
    && chown -R www-data:www-data /var/www/moodledata /var/www/html/moodle

EXPOSE 8080

CMD ["/usr/local/bin/start-nisda.sh"]
