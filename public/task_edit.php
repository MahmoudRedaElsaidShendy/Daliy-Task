<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../includes/auth_middleware.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../src/Tasks/TaskService.php';

if (!is_logged_in()) { header('Location: login.php'); exit; }
$user = current_user();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $pdo->prepare('SELECT * FROM tasks WHERE id=:id LIMIT 1');
$stmt->execute([':id'=>$id]);
$task = $stmt->fetch();

if (!$task || ($user['role_name'] !== 'Administrator' && $user['id'] !== $task['user_id'])) {
    http_response_code(403); echo 'Forbidden'; exit;
}

$statuses = $pdo->query('SELECT id,name FROM task_statuses WHERE is_active=1')->fetchAll();
$priorities = $pdo->query('SELECT id,name FROM priorities')->fetchAll();
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) { $msg = 'Invalid CSRF token.'; }
    else {
        $title = trim($_POST['title'] ?? '');
        if ($title === '') { $msg = 'Title required'; }
        else {
            $desc = $_POST['description'] ?? '';
            $notes = $_POST['notes'] ?? '';
            $status_id = (int)$_POST['status_id'];
            $priority_id = (int)$_POST['priority_id'];
            $start = $_POST['start_time'] ?: null;
            $end = $_POST['end_time'] ?: null;
            $date = $_POST['task_date'] ?: $task['task_date'];
            $cross = isset($_POST['cross_day']);
            $duration = calculate_duration_minutes($date, $start, $end, $cross);
            
            $upd = $pdo->prepare('UPDATE tasks SET title=:t,description=:d,notes=:n,status_id=:s,priority_id=:p,task_date=:td,start_time=:st,end_time=:et,duration_minutes=:dur,updated_at=NOW() WHERE id=:id');
            $upd->execute([':t'=>$title, ':d'=>$desc, ':n'=>$notes, ':s'=>$status_id, ':p'=>$priority_id, ':td'=>$date, ':st'=>$start, ':et'=>$end, ':dur'=>$duration, ':id'=>$id]);
            $msg = 'Task updated';
            $stmt->execute([':id'=>$id]); $task = $stmt->fetch();
        }
    }
}
$csrf = csrf_token();
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Edit Task</title></head>
<body style="font-family:Arial; padding:20px;">
<h2>Edit Task</h2>
<?php if ($msg): ?><div style="color:green;"><?php echo $msg; ?></div><?php endif; ?>
<form method="post">
<input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf); ?>">
<div><label>Title: <input name="title" value="<?php echo htmlspecialchars($task['title']); ?>" required></label></div>
<div><label>Description: <textarea name="description"><?php echo htmlspecialchars($task['description']); ?></textarea></label></div>
<div><label>Status: <select name="status_id"><?php foreach($statuses as $s) echo '<option value="'.$s['id'].'"'.($s['id']==$task['status_id']?' selected':'').'>'.htmlspecialchars($s['name']).'</option>'; ?></select></label></div>
<div><label>Priority: <select name="priority_id"><?php foreach($priorities as $p) echo '<option value="'.$p['id'].'"'.($p['id']==$task['priority_id']?' selected':'').'>'.htmlspecialchars($p['name']).'</option>'; ?></select></label></div>
<div><label>Date: <input name="task_date" type="date" value="<?php echo $task['task_date']; ?>"></label></div>
<div><label>Start: <input name="start_time" type="time" value="<?php echo $task['start_time']; ?>"></label></div>
<div><label>End: <input name="end_time" type="time" value="<?php echo $task['end_time']; ?>"></label></div>
<div><label>Cross Day: <input type="checkbox" name="cross_day"></label></div>
<div><label>Notes: <textarea name="notes"><?php echo htmlspecialchars($task['notes']); ?></textarea></label></div>
<div><button type="submit">Save</button></div>
</form>
<p><a href="task_view.php?id=<?php echo $id; ?>">Back</a></p>
</body>
</html>
