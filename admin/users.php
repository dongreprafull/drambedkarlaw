<?php
$page_title = 'Users Manage';
require_once __DIR__ . '/includes/header.php';

if (isset($_GET['toggle'])) {
    $pdo->prepare("UPDATE users SET status = 1-status WHERE id=?")->execute([$_GET['toggle']]);
    redirect(base_url('admin/users.php'));
}
if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM users WHERE id=?")->execute([$_GET['delete']]);
    set_flash('success', 'User deleted.');
    redirect(base_url('admin/users.php'));
}
$items = $pdo->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll();
?>
<div class="panel">
  <div class="panel-head"><strong>Registered Users / Students (<?= count($items) ?>)</strong></div>
  <div class="panel-body p-0">
    <table class="admin-table">
      <tr><th>Name</th><th>Email</th><th>Phone</th><th>Interested Course</th><th>Registered</th><th>Status</th><th>Actions</th></tr>
      <?php foreach ($items as $u): ?>
        <tr>
          <td><?= h($u['name']) ?></td><td><?= h($u['email']) ?></td><td><?= h($u['phone']) ?></td>
          <td><?= h($u['course_interest']) ?></td><td><?= h(format_date($u['created_at'])) ?></td>
          <td><a href="?toggle=<?= $u['id'] ?>"><span class="badge badge-status-<?= $u['status'] ?>"><?= $u['status'] ? 'Active' : 'Blocked' ?></span></a></td>
          <td><a href="?delete=<?= $u['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this user?')"><i class="fa-solid fa-trash"></i></a></td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$items): ?><tr><td colspan="7" class="text-center text-muted py-3">No registered users yet.</td></tr><?php endif; ?>
    </table>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
