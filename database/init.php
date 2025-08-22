<?php

require_once __DIR__ . '/../config/database.php';

$config = require __DIR__ . '/../config/database.php';
$dbFile = __DIR__ . '/ogsm.sqlite';

try {
    // Create SQLite database file if it doesn't exist
    if (!file_exists($dbFile)) {
        touch($dbFile);
        chmod($dbFile, 0777);
        
        // Initialize database with schema
        $pdo = new PDO("sqlite:$dbFile");
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Read and execute the SQL file
        $sql = file_get_contents(__DIR__ . '/init.sql');
        $pdo->exec($sql);
        
        echo "Database initialized successfully!\n";
    } else {
        echo "Database already exists. No changes were made.\n";
    }
} catch (PDOException $e) {
    die("Database initialization failed: " . $e->getMessage() . "\n");
}
