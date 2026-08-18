<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../includes/auth_middleware.php';

if (!is_logged_in()) { header('Location: login.php'); exit; }
$user = current_user();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $pdo->prepare('SELECT t.*,ts.name as status_name,p.name as priority_name,u.full_name as user_name FROM tasks t LEFT JOIN task_statuses ts ON t.status_id=ts.id LEFT JOIN priorities p ON t.priority_id=p.id LEFT JOIN users u ON t.user_id=u.id WHERE t.id=:id LIMIT 1');
$stmt->execute([':id'=>$id]);
$task = $stmt->fetch();

if (!$task) { echo 'Task not found'; exit; }

// Check permission
if ($user['role_name'] !== 'Administrator' && $user['id'] !== $task['user_id'] && $user['id'] !== $task['supervisor_id']) {
    http_response_code(403); echo 'Forbidden'; exit;
}

$attachments = $pdo->query('SELECT * FROM attachments WHERE task_id='.$id)->fetchAll();
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Task: <?php echo htmlspecialchars($task['task_no']); ?></title></head>
<body style="font-family:Arial; padding:20px;">
<h2><?php echo htmlspecialchars($task['title']); ?></h2>
<table border="1" cellpadding="6">
<tr><th>Task No</th><td><?php echo htmlspecialchars($task['task_no']); ?></td></tr>
<tr><th>Description</th><td><?php echo nl2br(htmlspecialchars($task['description'])); ?></td></tr>
<tr><th>Status</th><td><?php echo htmlspecialchars($task['status_name']); ?></td></tr>
<tr><th>Priority</th><td><?php echo htmlspecialchars($task['priority_name']); ?></td></tr>
<tr><th>Date</th><td><?php echo htmlspecialchars($task['task_date']); ?></td></tr>
<tr><th>Time</th><td><?php echo htmlspecialchars($task['start_time']) . ' — ' . htmlspecialchars($task['end_time']); ?></td></tr>
<tr><th>Duration (min)</th><td><?php echo htmlspecialchars($task['duration_minutes']); ?></td></tr>
<tr><th>Assigned To</th><td><?php echo htmlspecialchars($task['user_name']); ?></td></tr>
<tr><th>Notes</th><td><?php echo nl2br(htmlspecialchars($task['notes'])); ?></td></tr>
</table>
<h3>Attachments</h3>
<?php if (count($attachments)>0): ?>
<ul>
<?php foreach($attachments as $a): ?>
<li><a href="uploads.php?id=<?php echo $a['id']; ?>"><?php echo htmlspecialchars($a['original_name']); ?></a></li>
<?php endforeach; ?>
</ul>
<?php else: echo '<p>No attachments</p>'; endif; ?>
<p><a href="task_list.php">Back to Tasks</a> | <a href="task_edit.php?id=<?php echo $id; ?>">Edit</a></p>
</body>
</html>
