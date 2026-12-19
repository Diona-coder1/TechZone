# PHP 8.3 + Apache. Multi-architecture official image (works on Apple Silicon arm64, Intel, Windows and Linux).
FROM php:8.3-apache

# PDO MySQL driver for MariaDB; mod_rewrite for clean URLs.
RUN docker-php-ext-install pdo pdo_mysql \
    && a2enmod rewrite

COPY docker/php/apache-site.conf /etc/apache2/sites-available/000-default.conf
COPY docker/php/entrypoint.sh /usr/local/bin/techzone-entrypoint
RUN chmod +x /usr/local/bin/techzone-entrypoint

WORKDIR /var/www/app
COPY . /var/www/app

ENTRYPOINT ["/usr/local/bin/techzone-entrypoint"]
CMD ["apache2-foreground"]
