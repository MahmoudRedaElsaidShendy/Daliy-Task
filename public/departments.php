<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../includes/auth_middleware.php';
require_once __DIR__ . '/../includes/csrf.php';

require_role('Administrator');

$msg = '';
$departments = $pdo->query('SELECT * FROM departments ORDER BY name')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $msg = 'Invalid CSRF token';
    } elseif ($_POST['action'] === 'add') {
        $name = trim($_POST['name'] ?? '');
        $code = trim($_POST['code'] ?? '');
        if ($name === '') { $msg = 'Name required'; }
        else {
            $stmt = $pdo->prepare('INSERT INTO departments (name,code,is_active) VALUES (:n,:c,1)');
            $stmt->execute([':n'=>$name, ':c'=>$code]);
            $msg = 'Department added';
            $departments = $pdo->query('SELECT * FROM departments ORDER BY name')->fetchAll();
        }
    } elseif ($_POST['action'] === 'edit') {
        $id = (int)$_POST['id'];
        $name = trim($_POST['name'] ?? '');
        if ($name === '') { $msg = 'Name required'; }
        else {
            $upd = $pdo->prepare('UPDATE departments SET name=:n,code=:c,is_active=:a WHERE id=:id');
            $upd->execute([':n'=>$name, ':c'=>trim($_POST['code']??''), ':a'=>isset($_POST['is_active'])?1:0, ':id'=>$id]);
            $msg = 'Department updated';
            $departments = $pdo->query('SELECT * FROM departments ORDER BY name')->fetchAll();
        }
    }
}

$csrf = csrf_token();
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Departments</title></head>
<body style="font-family:Arial; padding:20px;">
<h2>Departments Management</h2>
<?php if ($msg): ?><div style="color:green;"><?php echo htmlspecialchars($msg); ?></div><?php endif; ?>

<h3>Add Department</h3>
<form method="post">
<input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf); ?>">
<input type="hidden" name="action" value="add">
<label>Name: <input name="name" required></label>
<label>Code: <input name="code"></label>
<button type="submit">Add</button>
</form>

<h3>Departments</h3>
<table border="1" cellpadding="6">
<thead><tr><th>Name</th><th>Code</th><th>Active</th><th>Action</th></tr></thead>
<tbody>
<?php foreach($departments as $d): ?>
<tr>
<td><?php echo htmlspecialchars($d['name']); ?></td>
<td><?php echo htmlspecialchars($d['code']); ?></td>
<td><?php echo $d['is_active']?'Yes':'No'; ?></td>
<td>
<form method="post" style="display:inline;">
<input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf); ?>">
<input type="hidden" name="action" value="edit">
<input type="hidden" name="id" value="<?php echo $d['id']; ?>">
<input name="name" value="<?php echo htmlspecialchars($d['name']); ?>" size="12">
<input name="code" value="<?php echo htmlspecialchars($d['code']); ?>" size="6">
<label><input type="checkbox" name="is_active" <?php echo $d['is_active']?'checked':''; ?>>Active</label>
<button type="submit">Save</button>
</form>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</body>
</html>
