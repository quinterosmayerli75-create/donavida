#!/bin/sh
# Railway › servicio "cola" › Settings › Deploy › Custom Start Command:
#   sh ./railway/run-worker.sh
# Envía los avisos push y los correos (recuperar contraseña, confirmación de cita).
php artisan queue:work --tries=3 --sleep=3
