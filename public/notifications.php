<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../includes/auth_middleware.php';

if (!is_logged_in()) { header('Location: login.php'); exit; }
$user = current_user();

$notifications = $pdo->prepare('SELECT * FROM notifications WHERE user_id=:u ORDER BY created_at DESC LIMIT 20');
$notifications->execute([':u'=>$user['id']]);
$notifs = $notifications->fetchAll();
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Notifications</title></head>
<body style="font-family:Arial; padding:20px;">
<h2>Notifications</h2>
<?php if (count($notifs)>0): ?>
<ul style="list-style:none; padding:0;">
<?php foreach($notifs as $n): ?>
<li style="padding:8px; border-bottom:1px solid #eee; <?php echo $n['is_read']?'opacity:0.6':''; ?>">
<strong><?php echo htmlspecialchars($n['type']); ?></strong> — <?php echo htmlspecialchars($n['created_at']); ?>
<?php if (!$n['is_read']): ?>
<a href="?mark=<?php echo $n['id']; ?>" style="margin-left:10px;">Mark as read</a>
<?php endif; ?>
</li>
<?php endforeach; ?>
</ul>
<?php else: echo '<p>No notifications</p>'; endif; ?>
</body>
</html>
