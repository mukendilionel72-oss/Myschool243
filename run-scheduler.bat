@echo off 
cd /d C:\laragon\www\eEcole 
php artisan schedule:run >> storage\logs\schedule.log 2>&1 
