#!/bin/sh
set -e
php artisan config:cache --quiet
exec docker-php-entrypoint "$@"
