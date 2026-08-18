<?php
// CLI script to create initial admin user.
// Usage: php scripts/create_admin.php

if (php_sapi_name() !== 'cli') {
    echo "Run this script from CLI.\n"; exit;
}

$configPath = __DIR__ . '/../config/config.php';
if (!file_exists($configPath)) {
    echo "Please create config/config.php from config/config.sample.php first.\n"; exit;
}
require_once __DIR__ . '/../config/bootstrap.php';

echo "Create Admin User\n";
echo "Full name: "; $fullname = trim(fgets(STDIN));
echo "Username: "; $username = trim(fgets(STDIN));
echo "Email: "; $email = trim(fgets(STDIN));
echo "Password: "; 
if (defined('SHELL')) {
    $password = trim(fgets(STDIN));
} else {
    // fallback
    $password = trim(fgets(STDIN));
}
$hash = password_hash($password, PASSWORD_DEFAULT);

$roleStmt = $pdo->prepare('SELECT id FROM roles WHERE name = :n LIMIT 1');
$roleStmt->execute([':n'=>'Administrator']);
$role = $roleStmt->fetch();
if (!$role) {
    echo "Administrator role not found. Run database/seeds.sql first.\n"; exit;
}

$insert = $pdo->prepare('INSERT INTO users (full_name, username, email, password_hash, role_id, status) VALUES (:fn,:u,:e,:p,:r,1)');
$insert->execute([':fn'=>$fullname, ':u'=>$username, ':e'=>$email, ':p'=>$hash, ':r'=>$role['id']]);
echo "Admin user created with ID: " . $pdo->lastInsertId() . "\n";
