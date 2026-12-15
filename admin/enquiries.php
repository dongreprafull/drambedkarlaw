<?php
$page_title = 'Admission Enquiries';
require_once __DIR__ . '/includes/header.php';

if (isset($_GET['status']) && isset($_GET['id'])) {
    $allowed = ['new','contacted','admitted','rejected'];
    if (in_array($_GET['status'], $allowed, true)) {
        $pdo->prepare("UPDATE admission_enquiries SET status=? WHERE id=?")->execute([$_GET['status'], $_GET['id']]);
    }
    redirect(base_url('admin/enquiries.php'));
}
if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM admission_enquiries WHERE id=?")->execute([$_GET['delete']]);
    set_flash('success', 'Enquiry deleted.');
    redirect(base_url('admin/enquiries.php'));
}
$items = $pdo->query("SELECT ae.*, c.name AS course_name FROM admission_enquiries ae LEFT JOIN courses c ON c.id=ae.course_id ORDER BY ae.created_at DESC")->fetchAll();
$badge = ['new'=>'secondary','contacted'=>'primary','admitted'=>'success','rejected'=>'danger'];
?>
<div class="panel">
  <div class="panel-head"><strong>Admission Enquiries (<?= count($items) ?>)</strong></div>
  <div class="panel-body p-0">
    <table class="admin-table">
      <tr><th>Name</th><th>Phone / Email</th><th>Course</th><th>Date</th><th>Status</th><th>Actions</th></tr>
      <?php foreach ($items as $e): ?>
        <tr>
          <td><?= h($e['name']) ?></td>
          <td><?= h($e['phone']) ?><br><span class="small text-muted"><?= h($e['email']) ?></span></td>
          <td><?= h($e['course_name']) ?></td>
          <td><?= h(format_date($e['created_at'])) ?></td>
          <td><span class="badge bg-<?= $badge[$e['status']] ?>"><?= ucfirst($e['status']) ?></span></td>
          <td>
            <div class="dropdown d-inline">
              <button class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">Status</button>
              <ul class="dropdown-menu">
                <?php foreach (['new','contacted','admitted','rejected'] as $s): ?>
                  <li><a class="dropdown-item" href="?status=<?= $s ?>&id=<?= $e['id'] ?>"><?= ucfirst($s) ?></a></li>
                <?php endforeach; ?>
              </ul>
            </div>
            <a href="?delete=<?= $e['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete?')"><i class="fa-solid fa-trash"></i></a>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$items): ?><tr><td colspan="6" class="text-center text-muted py-3">No enquiries yet.</td></tr><?php endif; ?>
    </table>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
