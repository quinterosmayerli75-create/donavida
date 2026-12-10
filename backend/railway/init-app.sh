#!/bin/sh
# Railway › servicio "backend" › Settings › Deploy › Pre-Deploy Command:
#   sh ./railway/init-app.sh
# Se ejecuta antes de cada despliegue: crea o actualiza las tablas y,
# solo la primera vez, carga los tipos de sangre y las cuentas de prueba.
set -e

php artisan migrate --force
php artisan donavida:preparar-base
