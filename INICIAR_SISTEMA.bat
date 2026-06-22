@echo off
title La Chilala - Sistema de Ventas
color 0A

echo =========================================
echo   LA CHILALA CEVICHERIA - Sistema POS
echo =========================================
echo.

:: Verificar si XAMPP está instalado
if exist "C:\xampp\xampp-control.exe" (
    set XAMPP_PATH=C:\xampp
) else if exist "D:\xampp\xampp-control.exe" (
    set XAMPP_PATH=D:\xampp
) else (
    echo [ERROR] No se encontro XAMPP instalado.
    echo Por favor instale XAMPP desde: https://www.apachefriends.org
    pause
    exit
)

echo [1/3] Iniciando Apache...
"%XAMPP_PATH%\apache\bin\httpd.exe" -k start 2>nul
timeout /t 2 /nobreak >nul

echo [2/3] Iniciando MySQL...
"%XAMPP_PATH%\mysql\bin\mysqld.exe" --standalone 2>nul &
timeout /t 3 /nobreak >nul

echo [3/3] Abriendo el sistema...
timeout /t 1 /nobreak >nul

:: Abrir el navegador con el sistema
start "" "http://localhost/chilala/index.php"

echo.
echo =========================================
echo  Sistema iniciado correctamente!
echo  Abierto en: http://localhost/chilala/
echo =========================================
echo.
echo Para cerrar el sistema, cierre esta ventana
echo y detenga XAMPP desde el panel de control.
echo.
pause
