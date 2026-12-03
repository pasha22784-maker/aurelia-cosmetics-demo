@echo off
title Aurelia Botanics — Cosmetic E-Commerce Demo Server
echo ======================================================
echo  Starting Aurelia Botanics Live Demo on Port 8080...
echo  Storefront: http://127.0.0.1:8080
echo  Admin Panel: http://127.0.0.1:8080/admin/login
echo ======================================================
echo.
start "" http://127.0.0.1:8080
"C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe" -S 127.0.0.1:8080 -t "%~dp0public" "%~dp0public\router.php"
