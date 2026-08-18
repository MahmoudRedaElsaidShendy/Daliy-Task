<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/password_helpers.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $message = 'Invalid CSRF token.';
    } else {
        $email = trim($_POST['email'] ?? '');
        $stmt = $pdo->prepare('SELECT id,email FROM users WHERE email = :e LIMIT 1');
        $stmt->execute([':e'=>$email]);
        $user = $stmt->fetch();
        if ($user) {
            $token = create_password_reset_token($user['id'], $pdo);
            // In production: email the token link to user. For now show it.
            $link = ($GLOBALS['config']['app']['url'] ?? '') . '/reset_password.php?token=' . $token;
            $message = 'A reset link was generated (for demo): ' . htmlspecialchars($link);
        } else {
            $message = 'If that email exists, a reset link will be sent.';
        }
    }
}
$csrf = csrf_token();
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Forgot Password</title></head><body>
  <h2>Forgot Password</h2>
  <?php if ($message): ?><div><?php echo $message; ?></div><?php endif; ?>
  <form method="post">
    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf); ?>">
    <div><label>Email: <input name="email" type="email" required></label></div>
    <div><button type="submit">Send Reset Link</button></div>
  </form>
</body></html>
