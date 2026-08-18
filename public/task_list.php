<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../includes/auth_middleware.php';

if (!is_logged_in()) { header('Location: login.php'); exit; }
$user = current_user();

$page = max(1, (int)($_GET['page'] ?? 1));
$per = 20;
$offset = ($page-1)*$per;

// Simple scope: admin sees all, supervisor sees department, employee sees own
if ($user['role_name'] === 'Administrator') {
    $stmt = $pdo->prepare('SELECT * FROM tasks ORDER BY created_at DESC LIMIT :o,:p');
    $stmt->bindValue(':o', $offset, PDO::PARAM_INT);
    $stmt->bindValue(':p', $per, PDO::PARAM_INT);
    $stmt->execute();
    $tasks = $stmt->fetchAll();
} elseif ($user['role_name'] === 'Supervisor') {
    $stmt = $pdo->prepare('SELECT t.* FROM tasks t WHERE t.department_id = :d ORDER BY t.created_at DESC LIMIT :o,:p');
    $stmt->bindValue(':d', $user['department_id'], PDO::PARAM_INT);
    $stmt->bindValue(':o', $offset, PDO::PARAM_INT);
    $stmt->bindValue(':p', $per, PDO::PARAM_INT);
    $stmt->execute();
    $tasks = $stmt->fetchAll();
} else {
    $stmt = $pdo->prepare('SELECT * FROM tasks WHERE user_id = :u ORDER BY created_at DESC LIMIT :o,:p');
    $stmt->bindValue(':u', $user['id'], PDO::PARAM_INT);
    $stmt->bindValue(':o', $offset, PDO::PARAM_INT);
    $stmt->bindValue(':p', $per, PDO::PARAM_INT);
    $stmt->execute();
    $tasks = $stmt->fetchAll();
}

?>
<!doctype html><html><head><meta charset="utf-8"><title>Tasks</title></head><body>
  <h2>Tasks</h2>
  <p><a href="task_create.php">Create Task</a></p>
  <table border="1" cellpadding="6"><thead><tr><th>Task No</th><th>Title</th><th>Date</th><th>Duration (min)</th><th>Status</th></tr></thead>
  <tbody>
  <?php foreach($tasks as $t): ?>
    <tr>
      <td><?php echo htmlspecialchars($t['task_no']); ?></td>
      <td><?php echo htmlspecialchars($t['title']); ?></td>
      <td><?php echo htmlspecialchars($t['task_date']); ?></td>
      <td><?php echo htmlspecialchars($t['duration_minutes']); ?></td>
      <td><?php echo htmlspecialchars($t['status_id']); ?></td>
    </tr>
  <?php endforeach; ?>
  </tbody></table>
</body></html>
