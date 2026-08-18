<?php
// Protected file download proxy
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../includes/auth_middleware.php';

if (!is_logged_in()) {
    http_response_code(403);
    exit;
}
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) {
    http_response_code(404);
    exit;
}
$stmt = $pdo->prepare('SELECT * FROM attachments WHERE id = :id LIMIT 1');
$stmt->execute([':id'=>$id]);
$att = $stmt->fetch();
if (!$att) { http_response_code(404); exit; }

// permission check: only task owner, supervisor of same dept, or admin
$taskStmt = $pdo->prepare('SELECT department_id, user_id FROM tasks WHERE id = :id LIMIT 1');
$taskStmt->execute([':id'=>$att['task_id']]);
$task = $taskStmt->fetch();

$user = current_user();
$allowed = false;
if ($user['role_name'] === 'Administrator') $allowed = true;
if ($user['id'] === (int)$task['user_id']) $allowed = true;
if ($user['department_id'] && $task['department_id'] && $user['role_name'] === 'Supervisor' && $user['department_id'] == $task['department_id']) $allowed = true;

if (!$allowed) {
    http_response_code(403);
    exit;
}

$filepath = __DIR__ . '/../uploads/' . $att['filename_on_disk'];
if (!file_exists($filepath)) { http_response_code(404); exit; }

header('Content-Type: ' . ($att['mime'] ?: 'application/octet-stream'));
header('Content-Disposition: attachment; filename="' . basename($att['original_name']) . '"');
readfile($filepath);
exit;
