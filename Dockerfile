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

# PHP production & memory tuning for Moodle 5.1 on 512 MB Render containers
RUN { \
    echo 'max_input_vars = 5000'; \
    echo 'memory_limit = 256M'; \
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
    echo 'opcache.memory_consumption = 96'; \
    echo 'opcache.interned_strings_buffer = 12'; \
    echo 'opcache.max_accelerated_files = 10000'; \
    echo 'opcache.validate_timestamps = 0'; \
    echo 'realpath_cache_size = 2048K'; \
    echo 'realpath_cache_ttl = 600'; \
} > /usr/local/etc/php/conf.d/nisda.ini \
    && { \
    echo '<IfModule mpm_prefork_module>'; \
    echo '    StartServers             2'; \
    echo '    MinSpareServers          1'; \
    echo '    MaxSpareServers          3'; \
    echo '    MaxRequestWorkers        6'; \
    echo '    MaxConnectionsPerChild 300'; \
    echo '</IfModule>'; \
    echo 'KeepAlive On'; \
    echo 'KeepAliveTimeout 2'; \
    echo 'MaxKeepAliveRequests 50'; \
} > /etc/apache2/mods-available/mpm_prefork.conf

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
