<?php
require_once __DIR__ . '/../includes/helpers.php';
function is_logged_in() {
    if (!empty($_SESSION['user_id'])) {
        // session timeout
        $timeout = $GLOBALS['config']['app']['session_timeout'] ?? 1800;
        if (!empty($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $timeout)) {
            session_unset(); session_destroy(); return false;
        }
        $_SESSION['last_activity'] = time();
        return true;
    }
    return false;
}
function current_user() {
    if (empty($_SESSION['user_id'])) return null;
    // cached
    if (!empty($_SESSION['__user'])) return $_SESSION['__user'];
    $stmt = $GLOBALS['pdo']->prepare('SELECT u.*, r.name as role_name FROM users u LEFT JOIN roles r ON u.role_id = r.id WHERE u.id = :id LIMIT 1');
    $stmt->execute([':id'=>$_SESSION['user_id']]);
    $u = $stmt->fetch() ?: null;
    $_SESSION['__user'] = $u;
    return $u;
}
function require_role($roleName) {
    $u = current_user();
    if (!$u || $u['role_name'] !== $roleName) {
        http_response_code(403);
        echo 'Forbidden';
        exit;
    }
}
