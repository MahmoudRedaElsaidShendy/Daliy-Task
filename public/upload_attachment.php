<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../includes/auth_middleware.php';

if (!is_logged_in()) { header('Location: login.php'); exit; }
$user = current_user();

$task_id = isset($_GET['task_id']) ? (int)$_GET['task_id'] : 0;
$stmt = $pdo->prepare('SELECT user_id FROM tasks WHERE id=:id LIMIT 1');
$stmt->execute([':id'=>$task_id]);
$task = $stmt->fetch();

if (!$task || ($user['role_name'] !== 'Administrator' && $user['id'] !== $task['user_id'])) {
    http_response_code(403); exit;
}

$msg = '';
$max_size = $GLOBALS['config']['app']['upload_max_size'] ?? (10*1024*1024);
$allowed = $GLOBALS['config']['app']['allowed_mimes'] ?? [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) {
    $file = $_FILES['file'];
    if ($file['error'] === UPLOAD_ERR_OK) {
        if ($file['size'] > $max_size) {
            $msg = 'File too large';
        } elseif (!in_array($file['type'], $allowed)) {
            $msg = 'File type not allowed';
        } else {
            $uploaded_by = $user['id'];
            $original_name = $file['name'];
            $filename_on_disk = bin2hex(random_bytes(16)) . '_' . pathinfo($original_name, PATHINFO_EXTENSION);
            $upload_dir = __DIR__ . '/../uploads/';
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
            if (move_uploaded_file($file['tmp_name'], $upload_dir . $filename_on_disk)) {
                $stmt = $pdo->prepare('INSERT INTO attachments (task_id,filename_on_disk,original_name,mime,size,uploaded_by) VALUES (:t,:f,:on,:m,:s,:u)');
                $stmt->execute([':t'=>$task_id, ':f'=>$filename_on_disk, ':on'=>$original_name, ':m'=>$file['type'], ':s'=>$file['size'], ':u'=>$uploaded_by]);
                $msg = 'File uploaded: ' . htmlspecialchars($original_name);
            } else {
                $msg = 'Upload failed';
            }
        }
    } else {
        $msg = 'Upload error: ' . $file['error'];
    }
}

$attachments = $pdo->query('SELECT * FROM attachments WHERE task_id='.$task_id)->fetchAll();
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Upload Attachment</title></head>
<body style="font-family:Arial; padding:20px;">
<h2>Upload Attachment for Task #<?php echo $task_id; ?></h2>
<?php if ($msg): ?><div style="color:green;"><?php echo htmlspecialchars($msg); ?></div><?php endif; ?>
<form method="post" enctype="multipart/form-data">
<input type="file" name="file" required>
<button type="submit">Upload</button>
</form>
<h3>Current Attachments</h3>
<?php if (count($attachments)>0): ?>
<ul>
<?php foreach($attachments as $a): ?>
<li><?php echo htmlspecialchars($a['original_name']); ?> (<?php echo $a['size']; ?> bytes)</li>
<?php endforeach; ?>
</ul>
<?php else: echo '<p>No attachments</p>'; endif; ?>
</body>
</html>
