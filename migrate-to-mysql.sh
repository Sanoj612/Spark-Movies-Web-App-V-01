#!/bin/bash

echo "========================================"
echo "MySQL Migration Script for Spark"
echo "========================================"
echo ""

echo "Step 1: Clearing configuration cache..."
php artisan config:clear
php artisan cache:clear
echo ""

echo "Step 2: Testing MySQL connection..."
php setup-mysql.php
echo ""

echo "Step 3: Running migrations..."
php artisan migrate --force
echo ""

echo "Step 4: Seeding database..."
php artisan db:seed --force
echo ""

echo "========================================"
echo "Migration Complete!"
echo "========================================"
echo ""
echo "Your MySQL database is now set up with all tables."
echo "You can now use the Spark application."
echo ""

