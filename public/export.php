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
$fmt = $_GET['fmt'] ?? 'csv';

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

$stmt = $pdo->prepare('SELECT t.task_no,t.title,t.description,t.task_date,t.start_time,t.end_time,t.duration_minutes,
ts.name as status,p.name as priority,u.full_name as employee,d.name as department,t.notes,t.created_at,t.completed_at 
FROM tasks t 
LEFT JOIN task_statuses ts ON t.status_id=ts.id 
LEFT JOIN priorities p ON t.priority_id=p.id 
LEFT JOIN users u ON t.user_id=u.id 
LEFT JOIN departments d ON t.department_id=d.id '.$where.' ORDER BY t.task_date');
$stmt->execute($params);
$tasks = $stmt->fetchAll();

if ($fmt === 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="tasks_'.$date.'.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Task No','Title','Description','Date','Start','End','Duration (min)','Status','Priority','Employee','Department','Notes','Created','Completed']);
    foreach ($tasks as $row) {
        fputcsv($out, array_values($row));
    }
    fclose($out);
} elseif ($fmt === 'xlsx') {
    // Minimal XLSX: just convert to CSV and send with xlsx header (practical for demo)
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment; filename="tasks_'.$date.'.xlsx"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Task No','Title','Description','Date','Start','End','Duration (min)','Status','Priority','Employee','Department','Notes','Created','Completed']);
    foreach ($tasks as $row) {
        fputcsv($out, array_values($row));
    }
    fclose($out);
}
exit;
