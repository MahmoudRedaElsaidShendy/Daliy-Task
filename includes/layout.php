<?php
function render_header($title = 'Daily IT Tasks') {
    $user = current_user();
    ?>
    <!doctype html>
    <html>
    <head>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title><?php echo htmlspecialchars($title); ?> — Daily IT Tasks</title>
      <link rel="stylesheet" href="assets/css/style.css">
    </head>
    <body>
      <div class="app">
        <aside class="sidebar">
          <div class="brand">
            <h2>DAILY IT</h2>
            <small><?php echo htmlspecialchars($user['role_name'] ?? 'Unknown'); ?></small>
          </div>
          <nav>
            <h4>Main</h4>
            <ul>
              <li><a href="index.php">📊 Dashboard</a></li>
              <li><a href="task_list.php">📋 My Tasks</a></li>
              <li><a href="task_create.php">➕ Create Task</a></li>
            </ul>
            
            <?php if ($user['role_name'] === 'Supervisor' || $user['role_name'] === 'Administrator'): ?>
            <h4>Supervision</h4>
            <ul>
              <li><a href="supervision.php">👀 Review Tasks</a></li>
              <li><a href="reports.php">📈 Reports</a></li>
            </ul>
            <?php endif; ?>
            
            <?php if ($user['role_name'] === 'Administrator'): ?>
            <h4>Admin</h4>
            <ul>
              <li><a href="users.php">👥 Users</a></li>
              <li><a href="departments.php">🏢 Departments</a></li>
              <li><a href="audit_logs.php">📝 Audit Logs</a></li>
              <li><a href="restore_tasks.php">♻️ Restore Tasks</a></li>
            </ul>
            <?php endif; ?>
            
            <h4>Personal</h4>
            <ul>
              <li><a href="change_password.php">🔑 Change Password</a></li>
              <li><a href="notifications.php">🔔 Notifications</a></li>
              <li><a href="logout.php">🚪 Logout</a></li>
            </ul>
          </nav>
        </aside>
        <div class="main">
          <header class="topbar">
            <div class="brand"><?php echo htmlspecialchars($title); ?></div>
            <div class="user">
              <span><?php echo htmlspecialchars($user['full_name'] ?? 'User'); ?></span> 
              <a href="logout.php">Logout</a>
            </div>
          </header>
          <div class="content">
    <?php
}

function render_footer() {
    ?>
          </div>
          <footer class="footer">
            <p>&copy; 2026 DAILY IT Tasks — <a href="#">Help</a> | <a href="#">Support</a></p>
          </footer>
        </div>
      </div>
      <script src="assets/js/app.js"></script>
    </body>
    </html>
    <?php
}
