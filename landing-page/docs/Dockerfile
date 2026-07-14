FROM php:8.2-apache

WORKDIR /var/www/html

RUN a2enmod headers rewrite

COPY . /var/www/html/

RUN chown -R www-data:www-data /var/www/html

EXPOSE 80

HEALTHCHECK --interval=30s --timeout=5s --start-period=10s --retries=3 \
  CMD php -r "exit(@file_get_contents('http://127.0.0.1/') === false ? 1 : 0);"
