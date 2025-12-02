<?php

/**
 * Setup spark_app MySQL Database
 * This will create spark_app database and run all migrations
 */

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "========================================\n";
echo "Setting up spark_app MySQL Database\n";
echo "========================================\n\n";

$dbName = 'spark_app'; // Force spark_app database
$dbHost = '127.0.0.1';
$dbUser = 'root';
$dbPass = '';

// Try to get credentials from .env
if (file_exists(__DIR__ . '/.env')) {
    $envContent = file_get_contents(__DIR__ . '/.env');
    if (preg_match('/DB_HOST=(.+)/', $envContent, $matches)) {
        $dbHost = trim($matches[1]);
    }
    if (preg_match('/DB_USERNAME=(.+)/', $envContent, $matches)) {
        $dbUser = trim($matches[1]);
    }
    if (preg_match('/DB_PASSWORD=(.+)/', $envContent, $matches)) {
        $dbPass = trim($matches[1]);
    }
}

echo "Configuration:\n";
echo "  Host: {$dbHost}\n";
echo "  Database: {$dbName}\n";
echo "  Username: {$dbUser}\n\n";

try {
    // Step 1: Connect to MySQL server
    echo "Step 1: Connecting to MySQL server...\n";
    $pdo = new PDO(
        "mysql:host={$dbHost}",
        $dbUser,
        $dbPass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    echo "✓ Connected to MySQL server\n\n";
    
    // Step 2: Create database if it doesn't exist
    echo "Step 2: Creating database '{$dbName}'...\n";
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "✓ Database '{$dbName}' ready\n\n";
    
    // Step 3: Update Laravel config to use spark_app
    config(['database.connections.mysql.database' => $dbName]);
    config(['database.connections.mysql.host' => $dbHost]);
    config(['database.connections.mysql.username' => $dbUser]);
    config(['database.connections.mysql.password' => $dbPass]);
    config(['database.default' => 'mysql']);
    
    DB::purge('mysql');
    DB::setDefaultConnection('mysql');
    
    // Step 4: Connect to spark_app database
    echo "Step 3: Connecting to '{$dbName}' database...\n";
    $pdo = new PDO(
        "mysql:host={$dbHost};dbname={$dbName}",
        $dbUser,
        $dbPass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    echo "✓ Connected to '{$dbName}' database\n\n";
    
    // Step 5: Check existing tables
    echo "Step 4: Checking existing tables...\n";
    $tables = DB::connection('mysql')->select("SHOW TABLES");
    $tableKey = "Tables_in_{$dbName}";
    $existingTables = [];
    foreach ($tables as $table) {
        $existingTables[] = $table->$tableKey;
    }
    
    if (count($existingTables) > 0) {
        echo "  Found " . count($existingTables) . " existing tables\n";
    } else {
        echo "  No tables found - will create them\n";
    }
    echo "\n";
    
    // Step 6: Run migrations
    echo "Step 5: Running migrations on '{$dbName}'...\n";
    echo "----------------------------------------\n";
    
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
    
    // Step 7: Run seeders
    echo "Step 6: Seeding database...\n";
    Artisan::call('db:seed', ['--force' => true]);
    $seedOutput = Artisan::output();
    if (!empty(trim($seedOutput))) {
        echo $seedOutput;
    }
    echo "\n";
    
    // Step 8: Verify all tables
    echo "Step 7: Verifying tables in '{$dbName}'...\n";
    $tables = DB::connection('mysql')->select("SHOW TABLES");
    $tableKey = "Tables_in_{$dbName}";
    
    echo "\n✓ All tables in '{$dbName}' database:\n";
    foreach ($tables as $table) {
        $tableName = $table->$tableKey;
        $rowCount = DB::table($tableName)->count();
        echo "  ✓ {$tableName} ({$rowCount} rows)\n";
    }
    
    echo "\n========================================\n";
    echo "✓ SUCCESS! spark_app database ready!\n";
    echo "========================================\n";
    echo "\nYou can now check phpMyAdmin:\n";
    echo "  http://localhost/phpmyadmin/index.php?route=/database/structure&db=spark_app\n";
    echo "\nAll tables are now visible in the spark_app database.\n";
    
} catch (PDOException $e) {
    echo "✗ Database Error: " . $e->getMessage() . "\n\n";
    echo "Please check:\n";
    echo "  1. MySQL server is running\n";
    echo "  2. Username and password are correct\n";
    echo "  3. User has CREATE DATABASE permission\n";
    exit(1);
} catch (\Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    exit(1);
}

