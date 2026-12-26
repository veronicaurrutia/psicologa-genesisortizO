#!/bin/sh
set -e
php artisan config:cache --quiet
. /etc/apache2/envvars
exec "$@"
