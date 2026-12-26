# Imagen de producción. Sirve para la Raspberry (arm64) y para un PC (amd64).
FROM --platform=$BUILDPLATFORM composer:2 AS dependencias
WORKDIR /app
COPY . .
RUN composer install --no-dev --prefer-dist --no-interaction --no-progress --no-scripts --classmap-authoritative

FROM php:8.4-apache-trixie
RUN docker-php-ext-install -j"$(nproc)" pdo_mysql opcache \
    && a2enmod rewrite \
    && a2disconf --force other-vhosts-access-log
COPY docker/php.ini $PHP_INI_DIR/conf.d/zz-genesis.ini
COPY docker/apache.conf /etc/apache2/sites-available/000-default.conf
COPY docker/ports.conf /etc/apache2/ports.conf
COPY docker/entrada.sh /usr/local/bin/entrada

WORKDIR /var/www/html
COPY --from=dependencias /app .
# Rutas y vistas no dependen del servidor y quedan listas aquí. La configuración se prepara al arrancar.
RUN chmod 755 /usr/local/bin/entrada \
    && php artisan package:discover \
    && php artisan route:cache \
    && php artisan view:cache \
    && chown -R www-data:www-data storage bootstrap/cache

USER www-data
EXPOSE 8080
HEALTHCHECK --interval=30s --timeout=5s --start-period=30s CMD curl -fsS -o /dev/null http://127.0.0.1:8080/up
ENTRYPOINT ["entrada"]
CMD ["apache2-foreground"]
