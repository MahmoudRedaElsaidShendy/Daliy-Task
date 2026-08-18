<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../includes/auth_middleware.php';

if (!is_logged_in()) { header('Location: login.php'); exit; }
$user = current_user();

if ($user['role_name'] !== 'Administrator' && $user['role_name'] !== 'Supervisor') {
    http_response_code(403); exit;
}

$type = $_GET['type'] ?? 'daily';
$date = $_GET['date'] ?? date('Y-m-d');
$dept = $_GET['dept'] ?? ($user['department_id'] ?? 0);

$where = 'WHERE t.is_deleted=0';
$params = [];

if ($user['role_name'] === 'Supervisor') {
    $where .= ' AND t.department_id=:dept';
    $params[':dept'] = $user['department_id'];
}

if ($type === 'daily') {
    $where .= ' AND t.task_date=:d';
    $params[':d'] = $date;
} elseif ($type === 'weekly') {
    $start = date('Y-m-d', strtotime($date.' -6 days'));
    $where .= ' AND t.task_date BETWEEN :sd AND :ed';
    $params[':sd'] = $start;
    $params[':ed'] = $date;
} elseif ($type === 'monthly') {
    $y = date('Y', strtotime($date));
    $m = date('m', strtotime($date));
    $where .= ' AND YEAR(t.task_date)=:y AND MONTH(t.task_date)=:m';
    $params[':y'] = $y;
    $params[':m'] = $m;
}

$stmt = $pdo->prepare('SELECT t.*,ts.name as status_name,p.name as priority_name,u.full_name as user_name,d.name as dept_name FROM tasks t 
LEFT JOIN task_statuses ts ON t.status_id=ts.id 
LEFT JOIN priorities p ON t.priority_id=p.id 
LEFT JOIN users u ON t.user_id=u.id 
LEFT JOIN departments d ON t.department_id=d.id '.$where.' ORDER BY t.task_date,t.created_at DESC');
$stmt->execute($params);
$tasks = $stmt->fetchAll();

$total = count($tasks);
$completed = count(array_filter($tasks, fn($t)=>$t['status_name']==='Completed'));
$pending = count(array_filter($tasks, fn($t)=>$t['status_name']==='Pending'));
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Reports</title></head>
<body style="font-family:Arial; padding:20px;">
<h2>Reports</h2>
<form method="get">
<label>Type: 
<select name="type">
<option value="daily" <?php echo $type==='daily'?'selected':''; ?>>Daily</option>
<option value="weekly" <?php echo $type==='weekly'?'selected':''; ?>>Weekly</option>
<option value="monthly" <?php echo $type==='monthly'?'selected':''; ?>>Monthly</option>
</select>
</label>
<label>Date: <input type="date" name="date" value="<?php echo htmlspecialchars($date); ?>"></label>
<button type="submit">Filter</button> 
<a href="export.php?type=<?php echo $type; ?>&date=<?php echo $date; ?>&fmt=csv">Export CSV</a> 
<a href="export.php?type=<?php echo $type; ?>&date=<?php echo $date; ?>&fmt=xlsx">Export Excel</a>
</form>

<h3>Summary</h3>
<p>Total: <strong><?php echo $total; ?></strong> | Completed: <strong><?php echo $completed; ?></strong> | Pending: <strong><?php echo $pending; ?></strong></p>

<table border="1" cellpadding="6" style="margin-top:20px;">
<thead><tr><th>Task No</th><th>Title</th><th>Employee</th><th>Date</th><th>Duration</th><th>Status</th><th>Priority</th></tr></thead>
<tbody>
<?php foreach($tasks as $t): ?>
<tr>
<td><?php echo htmlspecialchars($t['task_no']); ?></td>
<td><?php echo htmlspecialchars($t['title']); ?></td>
<td><?php echo htmlspecialchars($t['user_name']); ?></td>
<td><?php echo htmlspecialchars($t['task_date']); ?></td>
<td><?php echo htmlspecialchars($t['duration_minutes']); ?> min</td>
<td><?php echo htmlspecialchars($t['status_name']); ?></td>
<td><?php echo htmlspecialchars($t['priority_name']); ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</body>
</html>
