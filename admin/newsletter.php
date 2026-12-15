<?php
$page_title = 'Newsletter Manage';
require_once __DIR__ . '/includes/header.php';

if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM newsletter WHERE id=?")->execute([$_GET['delete']]);
    set_flash('success', 'Subscriber removed.');
    redirect(base_url('admin/newsletter.php'));
}
$items = $pdo->query("SELECT * FROM newsletter ORDER BY subscribed_at DESC")->fetchAll();
?>
<div class="panel">
  <div class="panel-head">
    <strong>Newsletter Subscribers (<?= count($items) ?>)</strong>
    <?php if ($items): $emails = implode(',', array_column($items, 'email')); ?>
      <a class="small" href="mailto:?bcc=<?= h($emails) ?>">Email all subscribers</a>
    <?php endif; ?>
  </div>
  <div class="panel-body p-0">
    <table class="admin-table">
      <tr><th>Email</th><th>Subscribed On</th><th>Actions</th></tr>
      <?php foreach ($items as $n): ?>
        <tr>
          <td><?= h($n['email']) ?></td><td><?= h(format_date($n['subscribed_at'])) ?></td>
          <td><a href="?delete=<?= $n['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Remove subscriber?')"><i class="fa-solid fa-trash"></i></a></td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$items): ?><tr><td colspan="3" class="text-center text-muted py-3">No subscribers yet.</td></tr><?php endif; ?>
    </table>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
