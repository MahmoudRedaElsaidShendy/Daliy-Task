<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../includes/auth_middleware.php';

if (!is_logged_in()) { header('Location: login.php'); exit; }
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$user = current_user();

$stmt = $pdo->prepare('SELECT user_id FROM tasks WHERE id=:id LIMIT 1');
$stmt->execute([':id'=>$id]);
$task = $stmt->fetch();

if (!$task || ($user['role_name'] !== 'Administrator' && $user['id'] !== $task['user_id'])) {
    http_response_code(403); exit;
}

$del = $pdo->prepare('UPDATE tasks SET is_deleted=1 WHERE id=:id');
$del->execute([':id'=>$id]);

// Log action
$audit = $pdo->prepare('INSERT INTO audit_logs (user_id,action,object_type,object_id,ip_address) VALUES (:u,:a,:ot,:oid,:ip)');
$audit->execute([':u'=>$user['id'], ':a'=>'delete_task', ':ot'=>'task', ':oid'=>$id, ':ip'=>$_SERVER['REMOTE_ADDR']??'']);

header('Location: task_list.php');
exit;
