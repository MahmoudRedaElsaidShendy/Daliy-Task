<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../includes/auth_middleware.php';

if (!is_logged_in()) { header('Location: login.php'); exit; }
$user = current_user();

if ($user['role_name'] !== 'Supervisor' && $user['role_name'] !== 'Administrator') {
    http_response_code(403); echo 'Forbidden'; exit;
}

$filter = $_GET['status'] ?? 'pending';
$where = '';
$params = [];

if ($user['role_name'] === 'Supervisor') {
    $where = 'WHERE t.department_id=:dept AND t.is_deleted=0';
    $params[':dept'] = $user['department_id'];
} else {
    $where = 'WHERE t.is_deleted=0';
}

if ($filter === 'pending') {
    $where .= ' AND ts.name="Pending"';
} elseif ($filter === 'overdue') {
    $where .= ' AND ts.name="Overdue"';
} elseif ($filter === 'completed') {
    $where .= ' AND ts.name="Completed"';
}

$stmt = $pdo->prepare('SELECT t.*,ts.name as status_name,p.name as priority_name,u.full_name as user_name FROM tasks t LEFT JOIN task_statuses ts ON t.status_id=ts.id LEFT JOIN priorities p ON t.priority_id=p.id LEFT JOIN users u ON t.user_id=u.id '.$where.' ORDER BY t.created_at DESC LIMIT 100');
$stmt->execute($params);
$tasks = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Supervision</title></head>
<body style="font-family:Arial; padding:20px;">
<h2>Task Supervision</h2>
<p>
<a href="?status=pending">Pending</a> | 
<a href="?status=inprogress">In Progress</a> | 
<a href="?status=overdue">Overdue</a> | 
<a href="?status=completed">Completed</a>
</p>
<table border="1" cellpadding="6">
<thead><tr><th>Task No</th><th>Title</th><th>Employee</th><th>Status</th><th>Priority</th><th>Date</th><th>Action</th></tr></thead>
<tbody>
<?php foreach($tasks as $t): ?>
<tr>
<td><?php echo htmlspecialchars($t['task_no']); ?></td>
<td><?php echo htmlspecialchars($t['title']); ?></td>
<td><?php echo htmlspecialchars($t['user_name']); ?></td>
<td><?php echo htmlspecialchars($t['status_name']); ?></td>
<td><?php echo htmlspecialchars($t['priority_name']); ?></td>
<td><?php echo htmlspecialchars($t['task_date']); ?></td>
<td><a href="task_view.php?id=<?php echo $t['id']; ?>">View</a></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</body>
</html>
