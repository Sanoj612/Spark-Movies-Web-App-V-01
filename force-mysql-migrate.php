<?php

/**
 * Force MySQL Migration
 * This will run all migrations on MySQL database
 */

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "========================================\n";
echo "Forcing MySQL Migration\n";
echo "========================================\n\n";

// Force MySQL connection
try {
    // Get MySQL connection directly
    $mysqlConfig = config('database.connections.mysql');
    
    echo "MySQL Configuration:\n";
    echo "  Host: " . ($mysqlConfig['host'] ?? 'N/A') . "\n";
    echo "  Database: " . ($mysqlConfig['database'] ?? 'N/A') . "\n";
    echo "  Username: " . ($mysqlConfig['username'] ?? 'N/A') . "\n\n";
    
    // Test connection
    echo "Testing MySQL connection...\n";
    DB::connection('mysql')->getPdo();
    echo "✓ Connection successful!\n\n";
    
    // Set MySQL as default for this session
    config(['database.default' => 'mysql']);
    DB::setDefaultConnection('mysql');
    
    echo "Running migrations on MySQL...\n";
    echo "----------------------------------------\n";
    
    // Run migrations
    Artisan::call('migrate', [
        '--database' => 'mysql',
        '--force' => true,
    ]);
    
    echo Artisan::output();
    
    echo "\n----------------------------------------\n";
    echo "✓ Migrations completed!\n\n";
    
    // Check tables
    $tables = DB::connection('mysql')->select("SHOW TABLES");
    $tableKey = "Tables_in_{$mysqlConfig['database']}";
    
    echo "Tables created in MySQL:\n";
    foreach ($tables as $table) {
        $tableName = $table->$tableKey;
        $rowCount = DB::table($tableName)->count();
        echo "  ✓ {$tableName} ({$rowCount} rows)\n";
    }
    
    echo "\n========================================\n";
    echo "✓ MySQL Database Setup Complete!\n";
    echo "========================================\n";
    echo "\nYou can now check phpMyAdmin - all tables should be visible.\n";
    
} catch (\Exception $e) {
    echo "✗ ERROR: " . $e->getMessage() . "\n\n";
    echo "Please verify:\n";
    echo "  1. Your .env file has:\n";
    echo "     DB_CONNECTION=mysql\n";
    echo "     DB_DATABASE=spark_app\n";
    echo "     DB_HOST=127.0.0.1\n";
    echo "     DB_USERNAME=root\n";
    echo "     DB_PASSWORD=your_password\n\n";
    echo "  2. MySQL server is running\n";
    echo "  3. Database 'spark_app' exists\n";
    echo "  4. User has proper permissions\n";
    exit(1);
}

