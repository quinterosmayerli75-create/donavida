#!/bin/sh
# Railway › servicio "tareas" › Settings › Deploy › Custom Start Command:
#   sh ./railway/run-cron.sh
# Recordatorio 2 horas antes de la cita y aviso "¡Ya puedes donar otra vez!".
php artisan schedule:work
