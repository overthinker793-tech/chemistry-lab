FROM php:8.3-apache
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf \
 && a2enmod headers
COPY docker/security.conf /etc/apache2/conf-enabled/security-headers.conf
COPY . /var/www/html
RUN mkdir -p /var/www/html/data && chown -R www-data:www-data /var/www/html/data
HEALTHCHECK --interval=30s --timeout=3s CMD curl -fs http://localhost/api/health.php || exit 1
EXPOSE 80
