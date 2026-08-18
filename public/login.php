<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/helpers.php';

if (is_logged_in()) {
    header('Location: index.php');
    exit;
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid CSRF token.';
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $stmt = $pdo->prepare('SELECT * FROM users WHERE username = :u OR email = :u LIMIT 1');
        $stmt->execute([':u' => $username]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password_hash']) && !$user['is_deleted'] && $user['status']) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role_id'] = $user['role_id'];
            $_SESSION['department_id'] = $user['department_id'];
            $_SESSION['last_activity'] = time();
            // audit log
            $a = $pdo->prepare('INSERT INTO audit_logs (user_id, action, object_type, object_id, ip_address) VALUES (:u,:a,NULL,NULL,:ip)');
            $a->execute([':u'=>$user['id'], ':a'=>'login', ':ip'=>$_SERVER['REMOTE_ADDR'] ?? '']);
            header('Location: index.php');
            exit;
        } else {
            $errors[] = 'Invalid login credentials.';
        }
    }
}
$csrf = csrf_token();
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Login</title></head>
<body>
  <h2>Login</h2>
  <?php foreach ($errors as $e): ?><div style="color:red;"><?php echo htmlspecialchars($e); ?></div><?php endforeach; ?>
  <form method="post" action="">
    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf); ?>">
    <div><label>Username or Email: <input name="username" required></label></div>
    <div><label>Password: <input name="password" type="password" required></label></div>
    <div><button type="submit">Login</button></div>
  </form>
</body>
</html>
