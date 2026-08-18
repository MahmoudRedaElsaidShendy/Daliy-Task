<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../includes/auth_middleware.php';
require_once __DIR__ . '/../includes/csrf.php';

require_role('Administrator');

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare('SELECT * FROM users WHERE id = :id LIMIT 1');
$stmt->execute([':id'=>$id]);
$user = $stmt->fetch();

$roles = $pdo->query('SELECT id,name FROM roles')->fetchAll();
$depts = $pdo->query('SELECT id,name FROM departments')->fetchAll();
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) { $msg = 'Invalid CSRF token.'; }
    else {
        $u = trim($_POST['full_name']);
        $email = trim($_POST['email']);
        $role_id = (int)$_POST['role_id'];
        $dept = empty($_POST['department_id']) ? null : (int)$_POST['department_id'];
        $status = isset($_POST['status']) ? 1 : 0;
        $upd = $pdo->prepare('UPDATE users SET full_name=:fn,email=:e,role_id=:r,department_id=:d,status=:s WHERE id=:id');
        $upd->execute([':fn'=>$u, ':e'=>$email, ':r'=>$role_id, ':d'=>$dept, ':s'=>$status, ':id'=>$id]);
        $msg = 'User updated.';
        $stmt->execute([':id'=>$id]); $user = $stmt->fetch();
    }
}
$csrf = csrf_token();
?>
<!doctype html><html><head><meta charset="utf-8"><title>Edit User</title></head><body>
  <h2>Edit User</h2>
  <?php if ($msg): ?><div><?php echo htmlspecialchars($msg); ?></div><?php endif; ?>
  <?php if ($user): ?>
  <form method="post">
    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf); ?>">
    <div><label>Full name: <input name="full_name" value="<?php echo htmlspecialchars($user['full_name']); ?>"></label></div>
    <div><label>Email: <input name="email" value="<?php echo htmlspecialchars($user['email']); ?>"></label></div>
    <div><label>Role: <select name="role_id"><?php foreach($roles as $r) echo '<option value="'.$r['id'].'"'.($r['id']==$user['role_id']?' selected':'').'>'.htmlspecialchars($r['name']).'</option>'; ?></select></label></div>
    <div><label>Department: <select name="department_id"><option value="">--</option><?php foreach($depts as $d) echo '<option value="'.$d['id'].'"'.($d['id']==$user['department_id']?' selected':'').'>'.htmlspecialchars($d['name']).'</option>'; ?></select></label></div>
    <div><label>Active: <input type="checkbox" name="status" <?php echo $user['status']?'checked':''; ?>></label></div>
    <div><button type="submit">Save</button></div>
  </form>
  <?php else: ?><div>User not found</div><?php endif; ?>
</body></html>
