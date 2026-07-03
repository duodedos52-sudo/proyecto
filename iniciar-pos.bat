@echo off
REM ============================================================
REM  Lanzador de POS Extra
REM  Doble clic para arrancar la base de datos + el servidor web
REM  y abrir la pagina en el navegador.
REM ============================================================
title POS Extra - Lanzador

echo.
echo  Iniciando MariaDB...
tasklist /FI "IMAGENAME eq mysqld.exe" | find /I "mysqld.exe" >nul
if errorlevel 1 (
    start "MariaDB" /min "C:\xampp\mysql\bin\mysqld.exe" --defaults-file="C:\xampp\mysql\bin\my.ini" --standalone
    timeout /t 4 /nobreak >nul
) else (
    echo  MariaDB ya estaba corriendo.
)

echo  Preparando la aplicacion (caches de Laravel)...
cd /d "%~dp0"
php artisan config:cache >nul
php artisan route:cache >nul
php artisan view:cache >nul

echo  Iniciando servidor web (Laravel)...
tasklist /FI "IMAGENAME eq php.exe" | find /I "php.exe" >nul
if errorlevel 1 (
    start "POS Extra - servidor" php artisan serve
    timeout /t 3 /nobreak >nul
) else (
    echo  El servidor ya estaba corriendo.
)

echo  Abriendo la pagina...
start "" http://127.0.0.1:8000/ingresar

echo.
echo  Listo. La pagina esta en http://127.0.0.1:8000/ingresar
echo  Deja abiertas las ventanas "MariaDB" y "POS Extra - servidor".
echo.
pause
