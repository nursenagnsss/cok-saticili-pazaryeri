@echo off
chcp 65001 >nul
cd /d "%~dp0"
echo [1/3] Veritabani ve ornek veriler hazirlaniyor...
php bin/seed.php
echo [2/3] Tarayici aciliyor (http://localhost:8000)...
start "" "http://localhost:8000"
echo [3/3] Sanal Carsi sunucusu baslatildi. Kapatmak icin bu pencereyi kapatin.
php -S localhost:8000 -t public public/index.php
pause