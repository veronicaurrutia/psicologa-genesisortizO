#!/bin/sh
# Crea la base la primera vez y luego arranca MariaDB.
set -e
datos=/var/lib/mysql/datos
nueva=/var/lib/mysql/nueva

if [ ! -d "$datos" ]; then
    # Se prepara aparte y se mueve al final: si se corta a medias, la próxima vez empieza de cero.
    rm -rf "$nueva"
    mariadb-install-db --datadir="$nueva" --skip-test-db --auth-root-authentication-method=socket >/dev/null
    mariadbd --datadir="$nueva" --bootstrap <<SQL
FLUSH PRIVILEGES;
CREATE DATABASE \`$DB_DATABASE\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER '$DB_USERNAME'@'%' IDENTIFIED BY '$DB_PASSWORD';
GRANT ALL ON \`$DB_DATABASE\`.* TO '$DB_USERNAME'@'%';
SQL
    mv "$nueva" "$datos"
fi

exec mariadbd "$@"
