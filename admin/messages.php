<?php
$page_title = 'Contact Messages';
require_once __DIR__ . '/includes/header.php';

if (isset($_GET['read'])) {
    $pdo->prepare("UPDATE contact_messages SET is_read=1 WHERE id=?")->execute([$_GET['read']]);
    redirect(base_url('admin/messages.php'));
}
if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM contact_messages WHERE id=?")->execute([$_GET['delete']]);
    set_flash('success', 'Message deleted.');
    redirect(base_url('admin/messages.php'));
}
$items = $pdo->query("SELECT * FROM contact_messages ORDER BY created_at DESC")->fetchAll();
?>
<div class="panel">
  <div class="panel-head"><strong>Contact Messages (<?= count($items) ?>)</strong></div>
  <div class="panel-body p-0">
    <table class="admin-table">
      <tr><th>Name</th><th>Email / Phone</th><th>Subject</th><th>Message</th><th>Date</th><th>Actions</th></tr>
      <?php foreach ($items as $m): ?>
        <tr style="<?= $m['is_read'] ? '' : 'font-weight:600;background:#F6F7FB' ?>">
          <td><?= h($m['name']) ?></td>
          <td><?= h($m['email']) ?><br><span class="small text-muted"><?= h($m['phone']) ?></span></td>
          <td><?= h($m['subject']) ?></td>
          <td style="max-width:260px"><?= h(excerpt($m['message'], 90)) ?></td>
          <td><?= h(format_date($m['created_at'])) ?></td>
          <td>
            <?php if (!$m['is_read']): ?><a href="?read=<?= $m['id'] ?>" class="btn btn-sm btn-outline-success"><i class="fa-solid fa-check"></i></a><?php endif; ?>
            <a href="?delete=<?= $m['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete?')"><i class="fa-solid fa-trash"></i></a>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$items): ?><tr><td colspan="6" class="text-center text-muted py-3">No messages yet.</td></tr><?php endif; ?>
    </table>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
