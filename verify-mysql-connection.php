<?php

/**
 * Verify MySQL Connection to spark_app
 */

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "========================================\n";
echo "Verifying MySQL Connection\n";
echo "========================================\n\n";

$connection = config('database.default');
$dbConfig = config("database.connections.{$connection}");

echo "Current Configuration:\n";
echo "  Connection: {$connection}\n";
echo "  Database: " . ($dbConfig['database'] ?? 'N/A') . "\n";
echo "  Host: " . ($dbConfig['host'] ?? 'N/A') . "\n\n";

try {
    DB::connection()->getPdo();
    echo "✓ Database Connection: SUCCESS\n\n";
    
    $tables = DB::select("SHOW TABLES");
    $dbName = $dbConfig['database'];
    $tableKey = "Tables_in_{$dbName}";
    
    echo "Tables in '{$dbName}' database:\n";
    foreach ($tables as $table) {
        $tableName = $table->$tableKey;
        $rowCount = DB::table($tableName)->count();
        echo "  ✓ {$tableName} ({$rowCount} rows)\n";
    }
    
    echo "\n✓ All tables are accessible!\n";
    
} catch (\Exception $e) {
    echo "✗ Connection Failed: " . $e->getMessage() . "\n";
}

echo "\n========================================\n";

