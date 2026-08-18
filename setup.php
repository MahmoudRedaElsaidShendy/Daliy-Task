<?php
// Interactive setup wizard for initial installation
echo "=== DAILY IT Tasks — Setup Wizard ===\n\n";

$configPath = __DIR__ . '/config/config.php';
if (!file_exists($configPath)) {
    echo "[1] Creating config/config.php from sample...\n";
    copy(__DIR__ . '/config/config.sample.php', $configPath);
    echo "✓ Created. Please edit config/config.php with your DB credentials.\n\n";
}

require_once __DIR__ . '/config/bootstrap.php';

echo "[2] Checking database connection...\n";
try {
    $stmt = $pdo->query('SELECT 1');
    echo "✓ DB connection successful.\n\n";
} catch (Exception $e) {
    echo "✗ DB connection failed: " . $e->getMessage() . "\n";
    exit(1);
}

echo "[3] Checking tables...\n";
$tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
if (in_array('roles', $tables)) {
    echo "✓ Tables exist.\n";
} else {
    echo "✗ Tables not found. Import database/schema.sql first.\n";
    exit(1);
}

echo "[4] Checking roles...\n";
$roles = $pdo->query('SELECT COUNT(*) FROM roles')->fetchColumn();
if ($roles > 0) {
    echo "✓ Roles populated ($roles roles).\n";
} else {
    echo "✗ No roles found. Import database/seeds.sql.\n";
    exit(1);
}

echo "[5] Checking admin user...\n";
$admin = $pdo->query('SELECT COUNT(*) FROM users WHERE role_id=(SELECT id FROM roles WHERE name="Administrator")')
    ->fetchColumn();
if ($admin > 0) {
    echo "✓ Admin user(s) exist.\n";
} else {
    echo "⚠ No admin user. Run: php scripts/create_admin.php\n";
}

echo "\n=== Setup Complete ===\n";
echo "Visit: " . ($GLOBALS['config']['app']['url'] ?? 'http://localhost') . "/public/\n";
