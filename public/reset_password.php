<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/password_helpers.php';

$message = '';
$token = $_GET['token'] ?? '';
$valid = null;
if ($token) $valid = find_password_reset($token, $pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $message = 'Invalid CSRF token.';
    } else {
        $token = $_POST['token'] ?? '';
        $pr = find_password_reset($token, $pdo);
        if (!$pr) { $message = 'Invalid or expired token.'; }
        else {
            $pw = $_POST['password'] ?? '';
            if (strlen($pw) < 8) { $message = 'Password must be at least 8 chars.'; }
            else {
                $hash = password_hash($pw, PASSWORD_DEFAULT);
                $u = $pdo->prepare('UPDATE users SET password_hash = :h WHERE id = :id');
                $u->execute([':h'=>$hash, ':id'=>$pr['user_id']]);
                mark_password_reset_used($pr['id'], $pdo);
                $message = 'Password updated. You may now login.';
            }
        }
    }
}
$csrf = csrf_token();
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Reset Password</title></head><body>
  <h2>Reset Password</h2>
  <?php if ($message): ?><div><?php echo htmlspecialchars($message); ?></div><?php endif; ?>
  <?php if ($valid || $_SERVER['REQUEST_METHOD'] === 'POST'): ?>
  <form method="post">
    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf); ?>">
    <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
    <div><label>New password: <input name="password" type="password" required></label></div>
    <div><button type="submit">Change Password</button></div>
  </form>
  <?php else: ?>
    <div>Invalid or expired token.</div>
  <?php endif; ?>
</body></html>
