<?php

/**
 * MySQL Database Setup Script
 * Run this to verify and set up MySQL connection
 */

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== MySQL Database Setup ===\n\n";

// Check current database configuration
$defaultConnection = config('database.default');
$dbName = config("database.connections.{$defaultConnection}.database");
$dbHost = config("database.connections.{$defaultConnection}.host");
$dbUser = config("database.connections.{$defaultConnection}.username");

echo "Current Configuration:\n";
echo "  Connection: {$defaultConnection}\n";
echo "  Database: {$dbName}\n";
echo "  Host: {$dbHost}\n";
echo "  Username: {$dbUser}\n\n";

// Test MySQL connection
if ($defaultConnection === 'mysql') {
    try {
        DB::connection('mysql')->getPdo();
        echo "✓ MySQL Connection: SUCCESS\n\n";
        
        // Check if database exists
        $tables = DB::select('SHOW TABLES');
        $tableCount = count($tables);
        echo "✓ Tables found: {$tableCount}\n\n";
        
        if ($tableCount > 0) {
            echo "Existing tables:\n";
            foreach ($tables as $table) {
                $tableName = array_values((array)$table)[0];
                echo "  - {$tableName}\n";
            }
        } else {
            echo "⚠ No tables found. Run migrations:\n";
            echo "  php artisan migrate\n";
        }
        
    } catch (\Exception $e) {
        echo "✗ MySQL Connection: FAILED\n";
        echo "  Error: " . $e->getMessage() . "\n\n";
        echo "Please check your .env file (lines 23-29):\n";
        echo "  DB_CONNECTION=mysql\n";
        echo "  DB_HOST=127.0.0.1\n";
        echo "  DB_PORT=3306\n";
        echo "  DB_DATABASE=your_database_name\n";
        echo "  DB_USERNAME=your_username\n";
        echo "  DB_PASSWORD=your_password\n";
    }
} else {
    echo "⚠ Currently using: {$defaultConnection}\n";
    echo "To switch to MySQL, update your .env file:\n";
    echo "  DB_CONNECTION=mysql\n";
}

echo "\n=== Setup Complete ===\n";

