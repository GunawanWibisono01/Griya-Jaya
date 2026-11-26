FROM php:8.3-apache

# Install system dependencies & PHP extensions for MySQL, SQLite, GD, Intl
RUN apt-get update && apt-get install -y --no-install-recommends \
    libsqlite3-dev \
    libpng-dev \
    libjpeg62-turbo-dev \
    libwebp-dev \
    libfreetype6-dev \
    libicu-dev \
    libzip-dev \
    unzip \
    && docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
    && docker-php-ext-install -j$(nproc) \
        pdo \
        pdo_mysql \
        pdo_sqlite \
        mysqli \
        gd \
        intl \
        zip \
        opcache \
    && a2enmod rewrite headers expires \
    && rm -rf /var/lib/apt/lists/*

# Configure Apache DocumentRoot to /var/www/html/public
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf \
    && printf '<Directory /var/www/html/public>\n    Options -Indexes +FollowSymLinks\n    AllowOverride All\n    Require all granted\n</Directory>\n' > /etc/apache2/conf-available/griya-jaya.conf \
    && a2enconf griya-jaya

# PHP production recommendations
RUN printf "upload_max_filesize=12M\npost_max_size=16M\nmemory_limit=256M\ndate.timezone=Asia/Jakarta\nexpose_php=Off\n" > /usr/local/etc/php/conf.d/griya-jaya.ini

WORKDIR /var/www/html
COPY . /var/www/html

# Ensure writable storage and uploads folders
RUN mkdir -p /var/www/html/storage /var/www/html/public/uploads/properties /var/www/html/public/uploads/payments \
    && chown -R www-data:www-data /var/www/html/storage /var/www/html/public/uploads \
    && chmod +x /var/www/html/docker-entrypoint.sh

EXPOSE 8080

ENTRYPOINT ["/var/www/html/docker-entrypoint.sh"]
CMD ["apache2-foreground"]
