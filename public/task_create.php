<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../includes/auth_middleware.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../src/Tasks/TaskService.php';

if (!is_logged_in()) { header('Location: login.php'); exit; }
$user = current_user();
$msg = '';
$statuses = $pdo->query('SELECT id,name FROM task_statuses WHERE is_active=1')->fetchAll();
$priorities = $pdo->query('SELECT id,name FROM priorities')->fetchAll();
$depts = $pdo->query('SELECT id,name FROM departments WHERE is_active=1')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) { $msg = 'Invalid CSRF token.'; }
    else {
        $title = trim($_POST['title'] ?? '');
        if ($title === '') { $msg = 'Task title required.'; }
        else {
            $task_date = $_POST['task_date'] ?? date('Y-m-d');
            $start_time = $_POST['start_time'] ?: null;
            $end_time = $_POST['end_time'] ?: null;
            $cross_day = isset($_POST['cross_day']);
            $duration = calculate_duration_minutes($task_date, $start_time, $end_time, $cross_day);
            $task_no = generate_task_number($pdo);
            $stmt = $pdo->prepare('INSERT INTO tasks (task_no,title,description,department_id,user_id,supervisor_id,category_id,status_id,priority_id,task_date,start_time,end_time,duration_minutes,notes,created_by) VALUES (:tn,:t,:d,:dept,:uid,:sup,:cat,:st,:pr,:td,:stt,:end,:dur,:notes,:cb)');
            $stmt->execute([
                ':tn'=>$task_no, ':t'=>$title, ':d'=>$_POST['description'] ?? null, ':dept'=>$_POST['department_id']?:null, ':uid'=>$user['id'], ':sup'=>$_POST['supervisor_id']?:null, ':cat'=>$_POST['category_id']?:null, ':st'=>$_POST['status_id']?:null, ':pr'=>$_POST['priority_id']?:null, ':td'=>$task_date, ':stt'=>$start_time, ':end'=>$end_time, ':dur'=>$duration, ':notes'=>$_POST['notes']?:null, ':cb'=>$user['id']
            ]);
            $msg = 'Task created: ' . htmlspecialchars($task_no);
        }
    }
}
$csrf = csrf_token();
?>
<!doctype html><html><head><meta charset="utf-8"><title>Create Task</title></head><body>
  <h2>Create Task</h2>
  <?php if ($msg): ?><div><?php echo $msg; ?></div><?php endif; ?>
  <form method="post">
    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf); ?>">
    <div><label>Title: <input name="title" required></label></div>
    <div><label>Description: <textarea name="description"></textarea></label></div>
    <div><label>Department: <select name="department_id"><?php foreach($depts as $d) echo '<option value="'.$d['id'].'">'.htmlspecialchars($d['name']).'</option>'; ?></select></label></div>
    <div><label>Priority: <select name="priority_id"><?php foreach($priorities as $p) echo '<option value="'.$p['id'].'">'.htmlspecialchars($p['name']).'</option>'; ?></select></label></div>
    <div><label>Status: <select name="status_id"><?php foreach($statuses as $s) echo '<option value="'.$s['id'].'">'.htmlspecialchars($s['name']).'</option>'; ?></select></label></div>
    <div><label>Task Date: <input name="task_date" type="date" value="<?php echo date('Y-m-d'); ?>"></label></div>
    <div><label>Start Time: <input name="start_time" type="time"></label></div>
    <div><label>End Time: <input name="end_time" type="time"></label></div>
    <div><label>Cross Day (overnight): <input type="checkbox" name="cross_day"></label></div>
    <div><label>Notes: <textarea name="notes"></textarea></label></div>
    <div><button type="submit">Create</button></div>
  </form>
</body></html>
