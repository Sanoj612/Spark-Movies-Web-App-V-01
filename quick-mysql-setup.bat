@echo off
echo ========================================
echo Quick MySQL Setup for Spark
echo ========================================
echo.
echo This script will:
echo 1. Clear configuration cache
echo 2. Verify MySQL connection
echo 3. Show database status
echo.
pause

cd spark-app

echo.
echo Step 1: Clearing cache...
php artisan config:clear
php artisan cache:clear
echo.

echo Step 2: Verifying MySQL connection...
php verify-mysql-connection.php
echo.

echo ========================================
echo Setup Complete!
echo ========================================
echo.
echo IMPORTANT: Make sure your .env file has:
echo   DB_CONNECTION=mysql
echo   DB_DATABASE=spark_app
echo.
pause

