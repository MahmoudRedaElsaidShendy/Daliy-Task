<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../includes/auth_middleware.php';
require_once __DIR__ . '/../includes/layout.php';

if (!is_logged_in()) { header('Location: login.php'); exit; }
$user = current_user();

// Get stats based on role
if ($user['role_name'] === 'Administrator') {
    $total = $pdo->query('SELECT COUNT(*) FROM tasks WHERE is_deleted=0')->fetchColumn();
    $completed = $pdo->query('SELECT COUNT(*) FROM tasks WHERE is_deleted=0 AND status_id=(SELECT id FROM task_statuses WHERE name="Completed")')->fetchColumn();
    $pending = $pdo->query('SELECT COUNT(*) FROM tasks WHERE is_deleted=0 AND status_id=(SELECT id FROM task_statuses WHERE name="Pending")')->fetchColumn();
    $inprogress = $pdo->query('SELECT COUNT(*) FROM tasks WHERE is_deleted=0 AND status_id=(SELECT id FROM task_statuses WHERE name="In Progress")')->fetchColumn();
    $overdue = $pdo->query('SELECT COUNT(*) FROM tasks WHERE is_deleted=0 AND status_id=(SELECT id FROM task_statuses WHERE name="Overdue")')->fetchColumn();
} elseif ($user['role_name'] === 'Supervisor') {
    $total = $pdo->query('SELECT COUNT(*) FROM tasks WHERE is_deleted=0 AND department_id='.($user['department_id']??0))->fetchColumn();
    $completed = $pdo->query('SELECT COUNT(*) FROM tasks WHERE is_deleted=0 AND department_id='.($user['department_id']??0).' AND status_id=(SELECT id FROM task_statuses WHERE name="Completed")')->fetchColumn();
    $pending = $pdo->query('SELECT COUNT(*) FROM tasks WHERE is_deleted=0 AND department_id='.($user['department_id']??0).' AND status_id=(SELECT id FROM task_statuses WHERE name="Pending")')->fetchColumn();
    $inprogress = $pdo->query('SELECT COUNT(*) FROM tasks WHERE is_deleted=0 AND department_id='.($user['department_id']??0).' AND status_id=(SELECT id FROM task_statuses WHERE name="In Progress")')->fetchColumn();
    $overdue = $pdo->query('SELECT COUNT(*) FROM tasks WHERE is_deleted=0 AND department_id='.($user['department_id']??0).' AND status_id=(SELECT id FROM task_statuses WHERE name="Overdue")')->fetchColumn();
} else {
    $total = $pdo->query('SELECT COUNT(*) FROM tasks WHERE is_deleted=0 AND user_id='.$user['id'])->fetchColumn();
    $completed = $pdo->query('SELECT COUNT(*) FROM tasks WHERE is_deleted=0 AND user_id='.$user['id'].' AND status_id=(SELECT id FROM task_statuses WHERE name="Completed")')->fetchColumn();
    $pending = $pdo->query('SELECT COUNT(*) FROM tasks WHERE is_deleted=0 AND user_id='.$user['id'].' AND status_id=(SELECT id FROM task_statuses WHERE name="Pending")')->fetchColumn();
    $inprogress = $pdo->query('SELECT COUNT(*) FROM tasks WHERE is_deleted=0 AND user_id='.$user['id'].' AND status_id=(SELECT id FROM task_statuses WHERE name="In Progress")')->fetchColumn();
    $overdue = $pdo->query('SELECT COUNT(*) FROM tasks WHERE is_deleted=0 AND user_id='.$user['id'].' AND status_id=(SELECT id FROM task_statuses WHERE name="Overdue")')->fetchColumn();
}

render_header('Dashboard');
?>
<div class="dashboard-cards">
    <div class="card"><h3><?php echo $total; ?></h3><p>Total Tasks</p></div>
    <div class="card"><h3><?php echo $completed; ?></h3><p>Completed</p></div>
    <div class="card"><h3><?php echo $pending; ?></h3><p>Pending</p></div>
    <div class="card"><h3><?php echo $inprogress; ?></h3><p>In Progress</p></div>
    <div class="card"><h3><?php echo $overdue; ?></h3><p>Overdue</p></div>
</div>
<div style="margin-top:20px;">
    <a href="task_list.php">View All Tasks →</a> | <a href="task_create.php">Create Task →</a>
</div>
<?php render_footer(); ?>
