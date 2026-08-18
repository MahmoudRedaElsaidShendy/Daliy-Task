<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../includes/auth_middleware.php';

require_role('Administrator');

$page = max(1, (int)($_GET['page'] ?? 1));
$per = 50;
$offset = ($page-1)*$per;

$stmt = $pdo->prepare('SELECT a.*,u.full_name FROM audit_logs a LEFT JOIN users u ON a.user_id=u.id ORDER BY a.created_at DESC LIMIT :o,:p');
$stmt->bindValue(':o', $offset, PDO::PARAM_INT);
$stmt->bindValue(':p', $per, PDO::PARAM_INT);
$stmt->execute();
$logs = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Audit Logs</title></head>
<body style="font-family:Arial; padding:20px;">
<h2>Audit Logs</h2>
<table border="1" cellpadding="6">
<thead><tr><th>User</th><th>Action</th><th>Object</th><th>ID</th><th>IP</th><th>Time</th></tr></thead>
<tbody>
<?php foreach($logs as $log): ?>
<tr>
<td><?php echo htmlspecialchars($log['full_name']); ?></td>
<td><?php echo htmlspecialchars($log['action']); ?></td>
<td><?php echo htmlspecialchars($log['object_type']); ?></td>
<td><?php echo htmlspecialchars($log['object_id']); ?></td>
<td><?php echo htmlspecialchars($log['ip_address']); ?></td>
<td><?php echo htmlspecialchars($log['created_at']); ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<p><a href="?page=<?php echo $page+1; ?>">Next</a></p>
</body>
</html>
