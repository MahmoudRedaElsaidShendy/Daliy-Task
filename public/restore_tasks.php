<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../includes/auth_middleware.php';

require_role('Administrator');

$deleted = $pdo->query('SELECT * FROM tasks WHERE is_deleted=1 ORDER BY updated_at DESC')->fetchAll();
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Restore Tasks</title></head>
<body style="font-family:Arial; padding:20px;">
<h2>Restore Deleted Tasks</h2>
<table border="1" cellpadding="6">
<thead><tr><th>Task No</th><th>Title</th><th>Deleted</th><th>Action</th></tr></thead>
<tbody>
<?php foreach($deleted as $t): ?>
<tr>
<td><?php echo htmlspecialchars($t['task_no']); ?></td>
<td><?php echo htmlspecialchars($t['title']); ?></td>
<td><?php echo htmlspecialchars($t['updated_at']); ?></td>
<td><a href="?restore=<?php echo $t['id']; ?>" onclick="return confirm('Restore?')">Restore</a></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<?php
if (isset($_GET['restore'])) {
    $id = (int)$_GET['restore'];
    $stmt = $pdo->prepare('UPDATE tasks SET is_deleted=0 WHERE id=:id');
    $stmt->execute([':id'=>$id]);
    header('Location: restore_tasks.php');
    exit;
}
?>
</body>
</html>
