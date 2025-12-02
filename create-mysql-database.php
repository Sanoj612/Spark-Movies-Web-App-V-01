<?php

/**
 * Create MySQL Database and Run Migrations
 * This will create the database if it doesn't exist, then run all migrations
 */

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "========================================\n";
echo "MySQL Database Setup for Spark\n";
echo "========================================\n\n";

// Get MySQL configuration - Force spark_app database
$mysqlConfig = config('database.connections.mysql');
$dbName = env('DB_DATABASE', 'spark_app'); // Use spark_app from .env or default
$dbHost = $mysqlConfig['host'] ?? '127.0.0.1';
$dbUser = $mysqlConfig['username'] ?? 'root';
$dbPass = $mysqlConfig['password'] ?? '';

// If .env has different name, use that
if (file_exists(__DIR__ . '/.env')) {
    $envContent = file_get_contents(__DIR__ . '/.env');
    if (preg_match('/DB_DATABASE=(.+)/', $envContent, $matches)) {
        $dbName = trim($matches[1]);
    }
}

echo "Configuration:\n";
echo "  Host: {$dbHost}\n";
echo "  Database: {$dbName}\n";
echo "  Username: {$dbUser}\n\n";

try {
    // Connect to MySQL without selecting database
    echo "Step 1: Connecting to MySQL server...\n";
    $pdo = new PDO(
        "mysql:host={$dbHost}",
        $dbUser,
        $dbPass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    echo "✓ Connected to MySQL server\n\n";
    
    // Check if database exists
    echo "Step 2: Checking if database '{$dbName}' exists...\n";
    $stmt = $pdo->query("SHOW DATABASES LIKE '{$dbName}'");
    $exists = $stmt->rowCount() > 0;
    
    if (!$exists) {
        echo "  Database doesn't exist. Creating it...\n";
        $pdo->exec("CREATE DATABASE `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        echo "✓ Database '{$dbName}' created successfully\n\n";
    } else {
        echo "✓ Database '{$dbName}' already exists\n\n";
    }
    
    // Now connect to the specific database
    echo "Step 3: Connecting to database '{$dbName}'...\n";
    $pdo = new PDO(
        "mysql:host={$dbHost};dbname={$dbName}",
        $dbUser,
        $dbPass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    echo "✓ Connected to database\n\n";
    
    // Update Laravel config to use the correct database
    config(['database.connections.mysql.database' => $dbName]);
    DB::purge('mysql');
    
    // Check existing tables
    echo "Step 4: Checking existing tables...\n";
    $tables = DB::connection('mysql')->select("SHOW TABLES");
    $tableKey = "Tables_in_{$dbName}";
    $existingTables = [];
    foreach ($tables as $table) {
        $existingTables[] = $table->$tableKey;
    }
    
    if (count($existingTables) > 0) {
        echo "  Found " . count($existingTables) . " existing tables:\n";
        foreach ($existingTables as $table) {
            echo "    - {$table}\n";
        }
        echo "\n";
    } else {
        echo "  No tables found\n\n";
    }
    
    // Run migrations
    echo "Step 5: Running migrations...\n";
    echo "----------------------------------------\n";
    
    // Set MySQL as default
    config(['database.default' => 'mysql']);
    DB::setDefaultConnection('mysql');
    
    // Run migrations
    Artisan::call('migrate', [
        '--database' => 'mysql',
        '--force' => true,
    ]);
    
    $output = Artisan::output();
    if (!empty(trim($output))) {
        echo $output;
    } else {
        echo "  All migrations are up to date\n";
    }
    
    echo "----------------------------------------\n\n";
    
    // Verify tables
    echo "Step 6: Verifying tables...\n";
    $tables = DB::connection('mysql')->select("SHOW TABLES");
    $tableKey = "Tables_in_{$dbName}";
    
    echo "\nAll tables in '{$dbName}' database:\n";
    foreach ($tables as $table) {
        $tableName = $table->$tableKey;
        $rowCount = DB::table($tableName)->count();
        echo "  ✓ {$tableName} ({$rowCount} rows)\n";
    }
    
    echo "\n========================================\n";
    echo "✓ SUCCESS! Database setup complete!\n";
    echo "========================================\n";
    echo "\nYou can now check phpMyAdmin:\n";
    echo "  http://localhost/phpmyadmin/index.php?route=/database/structure&db={$dbName}\n";
    echo "\nAll tables should now be visible.\n";
    
} catch (PDOException $e) {
    echo "✗ Database Error: " . $e->getMessage() . "\n\n";
    echo "Please check:\n";
    echo "  1. MySQL server is running\n";
    echo "  2. Username and password in .env are correct\n";
    echo "  3. User has CREATE DATABASE permission\n";
    exit(1);
} catch (\Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    exit(1);
}

