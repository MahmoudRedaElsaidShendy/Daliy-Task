<?php
// Bootstrap: load config, start session, setup DB
if (!file_exists(__DIR__ . '/config.php')) {
    throw new Exception('Please create config/config.php from config/config.sample.php');
}
$config = require __DIR__ . '/config.php';

// Session settings
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'domain' => parse_url($config['app']['url'], PHP_URL_HOST) ?: null,
    'secure' => false,
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

// CSRF token helper
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// DB connection (PDO)
$dsn = "mysql:host={$config['db']['host']};dbname={$config['db']['name']};charset={$config['db']['charset']}";
try {
    $pdo = new PDO($dsn, $config['db']['user'], $config['db']['pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo 'Database connection failed. Check config/config.php';
    exit;
}

// helper global
$GLOBALS['config'] = $config;
$GLOBALS['pdo'] = $pdo;
