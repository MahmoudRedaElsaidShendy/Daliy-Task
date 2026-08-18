<?php
// Usage: php database/test_connection.php
require_once __DIR__ . '/../config/bootstrap.php';
try {
    $stmt = $pdo->query('SELECT 1');
    echo "DB connection OK\n";
} catch (Exception $e) {
    echo "DB connection failed: " . $e->getMessage() . "\n";
}
