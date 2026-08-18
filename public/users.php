<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../includes/auth_middleware.php';
require_once __DIR__ . '/../includes/layout.php';

if (!is_logged_in()) {
    header('Location: login.php'); exit;
}

require_role('Administrator');

$stmt = $pdo->query('SELECT u.id,u.full_name,u.username,u.email,r.name as role_name,d.name as dept_name,u.status FROM users u LEFT JOIN roles r ON u.role_id=r.id LEFT JOIN departments d ON u.department_id=d.id ORDER BY u.id DESC');
$users = $stmt->fetchAll();

render_header('Users');
?>
<h2>Users</h2>
<table border="1" cellpadding="6">
  <thead><tr><th>ID</th><th>Name</th><th>Username</th><th>Email</th><th>Role</th><th>Department</th><th>Status</th></tr></thead>
  <tbody>
    <?php foreach ($users as $u): ?>
      <tr>
        <td><?php echo htmlspecialchars($u['id']); ?></td>
        <td><?php echo htmlspecialchars($u['full_name']); ?></td>
        <td><?php echo htmlspecialchars($u['username']); ?></td>
        <td><?php echo htmlspecialchars($u['email']); ?></td>
        <td><?php echo htmlspecialchars($u['role_name']); ?></td>
        <td><?php echo htmlspecialchars($u['dept_name']); ?></td>
        <td><?php echo $u['status'] ? 'Active' : 'Inactive'; ?></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php
render_footer();
