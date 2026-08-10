<?php

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../src/Core/Database.php';

use Core\Database;

try {
    echo "Running Database Migration...\n";
    $db = Database::getInstance();
    $sql = file_get_contents(__DIR__ . '/schema.sql');
    $db->exec($sql);
    echo "Database Migration Completed Successfully!\n";
} catch (\Exception $e) {
    echo "Migration Error: " . $e->getMessage() . "\n";
    exit(1);
}
