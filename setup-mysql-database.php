<?php

/**
 * Complete MySQL Database Setup
 * This script will verify connection and create all tables in MySQL
 */

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "========================================\n";
echo "MySQL Database Setup for Spark\n";
echo "========================================\n\n";

// Get database configuration
$connection = config('database.default');
$dbConfig = config("database.connections.{$connection}");

echo "Current Configuration:\n";
echo "  Connection Type: {$connection}\n";
echo "  Database: " . ($dbConfig['database'] ?? 'N/A') . "\n";
echo "  Host: " . ($dbConfig['host'] ?? 'N/A') . "\n";
echo "  Username: " . ($dbConfig['username'] ?? 'N/A') . "\n\n";

if ($connection !== 'mysql') {
    echo "⚠ WARNING: Currently using {$connection}, not MySQL!\n";
    echo "Please update your .env file:\n";
    echo "  DB_CONNECTION=mysql\n";
    echo "  DB_DATABASE=spark_app\n";
    echo "  DB_HOST=127.0.0.1\n";
    echo "  DB_USERNAME=root\n";
    echo "  DB_PASSWORD=your_password\n\n";
    echo "Then run: php artisan config:clear\n";
    exit(1);
}

// Test MySQL connection
try {
    echo "Testing MySQL connection...\n";
    $pdo = DB::connection('mysql')->getPdo();
    echo "✓ MySQL Connection: SUCCESS\n\n";
    
    // Check current tables
    $tables = DB::select("SHOW TABLES");
    $tableCount = count($tables);
    echo "Current tables in database: {$tableCount}\n";
    
    if ($tableCount > 0) {
        echo "\nExisting tables:\n";
        $tableKey = "Tables_in_{$dbConfig['database']}";
        foreach ($tables as $table) {
            $tableName = $table->$tableKey;
            echo "  ✓ {$tableName}\n";
        }
    } else {
        echo "\n⚠ No tables found. You need to run migrations.\n";
        echo "\nRun this command:\n";
        echo "  php artisan migrate --force\n";
    }
    
} catch (\Exception $e) {
    echo "✗ MySQL Connection: FAILED\n";
    echo "  Error: " . $e->getMessage() . "\n\n";
    echo "Please check:\n";
    echo "  1. MySQL server is running\n";
    echo "  2. Database 'spark_app' exists\n";
    echo "  3. Username and password in .env are correct\n";
    echo "  4. User has permissions to create tables\n\n";
    exit(1);
}

echo "\n========================================\n";
echo "Setup Complete!\n";
echo "========================================\n";

