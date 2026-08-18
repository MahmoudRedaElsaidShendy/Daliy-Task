<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../includes/auth_middleware.php';
require_once __DIR__ . '/../includes/csrf.php';

if (!is_logged_in()) { header('Location: login.php'); exit; }
$user = current_user();
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) { $msg = 'Invalid CSRF token.'; }
    else {
        $current = $_POST['current_password'] ?? '';
        $new = $_POST['new_password'] ?? '';
        if (!password_verify($current, $user['password_hash'])) { $msg = 'Current password incorrect.'; }
        elseif (strlen($new) < 8) { $msg = 'New password too short.'; }
        else {
            $h = password_hash($new, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('UPDATE users SET password_hash = :h WHERE id = :id');
            $stmt->execute([':h'=>$h, ':id'=>$user['id']]);
            $msg = 'Password changed successfully.';
        }
    }
}
$csrf = csrf_token();
?>
<!doctype html><html><head><meta charset="utf-8"><title>Change Password</title></head><body>
  <h2>Change Password</h2>
  <?php if ($msg): ?><div><?php echo htmlspecialchars($msg); ?></div><?php endif; ?>
  <form method="post">
    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf); ?>">
    <div><label>Current: <input name="current_password" type="password" required></label></div>
    <div><label>New: <input name="new_password" type="password" required></label></div>
    <div><button type="submit">Change</button></div>
  </form>
</body></html>
