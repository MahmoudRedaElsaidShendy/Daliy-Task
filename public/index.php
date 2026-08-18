<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../includes/auth_middleware.php';
require_once __DIR__ . '/../includes/layout.php';

if (!is_logged_in()) {
    header('Location: login.php');
    exit;
}

render_header('Dashboard');
?>
    <section id="cards">
      <div class="card">Total Tasks: --</div>
      <div class="card">Pending: --</div>
      <div class="card">Overdue: --</div>
    </section>
    <section id="tasks">
      <h2>Your Tasks</h2>
      <p>Task list will be implemented in Phase 5.</p>
    </section>
<?php
render_footer();
