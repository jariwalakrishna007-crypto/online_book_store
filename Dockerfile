FROM php:8.2-apache

RUN docker-php-ext-install mysqli \
    && docker-php-ext-enable mysqli \
    && a2enmod rewrite

WORKDIR /var/www/html

COPY . /var/www/html/

RUN chown -R www-data:www-data /var/www/html/uploads \
    && chmod -R 775 /var/www/html/uploads

EXPOSE 80

CMD ["sh", "-c", "PORT=${PORT:-80}; sed -i -E \"s/^Listen [0-9]+/Listen ${PORT}/\" /etc/apache2/ports.conf; sed -i -E \"s/<VirtualHost \\*:[0-9]+>/<VirtualHost *:${PORT}>/\" /etc/apache2/sites-available/000-default.conf; php /var/www/html/includes/config.php || true; exec apache2-foreground"]
