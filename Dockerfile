# Imágenes de producción. Todo sale de Ubuntu porque sus paquetes de PHP y MariaDB existen también para
# ARM de 32 bits, que es lo que usa la Raspberry, y así no hay que compilar nada.
# Sirve también con el constructor clásico de Docker, sin BuildKit: evita COPY --chmod y $BUILDPLATFORM.
#   docker build --target db  → base de datos
#   docker build --target web → página
FROM ubuntu:24.04 AS db
RUN apt-get update \
    && DEBIAN_FRONTEND=noninteractive apt-get install -y --no-install-recommends mariadb-server tzdata \
    && rm -rf /var/lib/apt/lists/* /var/lib/mysql \
    && install -d -o mysql -g mysql /var/lib/mysql /run/mysqld
COPY docker/mariadb.cnf /etc/mysql/mariadb.conf.d/99-genesis.cnf
COPY docker/entrada-db.sh /usr/local/bin/entrada
RUN chmod 755 /usr/local/bin/entrada
USER mysql
VOLUME /var/lib/mysql
ENTRYPOINT ["entrada"]

FROM composer:2 AS dependencias
WORKDIR /app
COPY . .
RUN composer install --no-dev --prefer-dist --no-interaction --no-progress --no-scripts --classmap-authoritative

FROM ubuntu:24.04 AS web
RUN apt-get update \
    && DEBIAN_FRONTEND=noninteractive apt-get install -y --no-install-recommends \
        apache2 ca-certificates curl libapache2-mod-php8.3 php8.3-curl php8.3-mbstring php8.3-mysql php8.3-opcache php8.3-xml \
    && rm -rf /var/lib/apt/lists/* \
    && a2enmod rewrite \
    && a2disconf other-vhosts-access-log \
    && install -d -o www-data -g www-data /run/apache2 /run/lock/apache2 /var/log/apache2
COPY docker/php.ini /etc/php/8.3/apache2/conf.d/99-genesis.ini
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
HEALTHCHECK --interval=60s --timeout=10s --start-period=60s CMD curl -fsS -o /dev/null http://127.0.0.1:8080/up
ENTRYPOINT ["entrada"]
CMD ["apache2", "-DFOREGROUND"]
