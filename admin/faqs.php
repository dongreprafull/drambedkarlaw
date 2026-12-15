<?php
$page_title = 'Faq';
require_once __DIR__ . '/includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? null;
    $question = trim($_POST['question']);
    $answer = trim($_POST['answer']);
    $sort_order = (int)($_POST['sort_order'] ?? 0);
    $status = isset($_POST['status']) ? 1 : 0;
    if ($id) {
        $pdo->prepare("UPDATE faqs SET question=?,answer=?,sort_order=?,status=? WHERE id=?")->execute([$question, $answer, $sort_order, $status, $id]);
        set_flash('success', 'FAQ updated.');
    } else {
        $pdo->prepare("INSERT INTO faqs (question,answer,sort_order,status) VALUES (?,?,?,?)")->execute([$question, $answer, $sort_order, $status]);
        set_flash('success', 'FAQ added.');
    }
    redirect(base_url('admin/faqs.php'));
}
if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM faqs WHERE id=?")->execute([$_GET['delete']]);
    set_flash('success', 'Deleted.');
    redirect(base_url('admin/faqs.php'));
}
$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM faqs WHERE id=?");
    $stmt->execute([$_GET['edit']]);
    $edit = $stmt->fetch();
}
$items = $pdo->query("SELECT * FROM faqs ORDER BY sort_order")->fetchAll();
?>
<div class="panel mb-3">
  <div class="panel-head"><strong><?= $edit ? 'Edit FAQ' : 'Add FAQ' ?></strong></div>
  <div class="panel-body">
    <form method="post" class="row g-3">
      <input type="hidden" name="id" value="<?= h($edit['id'] ?? '') ?>">
      <div class="col-12"><label class="form-label">Question</label><input required name="question" class="form-control" value="<?= h($edit['question'] ?? '') ?>"></div>
      <div class="col-12"><label class="form-label">Answer</label><textarea required name="answer" rows="3" class="form-control"><?= h($edit['answer'] ?? '') ?></textarea></div>
      <div class="col-md-3"><label class="form-label">Sort Order</label><input type="number" name="sort_order" class="form-control" value="<?= h($edit['sort_order'] ?? 0) ?>"></div>
      <div class="col-md-3 d-flex align-items-end"><div class="form-check"><input type="checkbox" class="form-check-input" name="status" id="st" <?= (!$edit || $edit['status']) ? 'checked' : '' ?>><label class="form-check-label" for="st">Active</label></div></div>
      <div class="col-12">
        <button class="btn btn-purple px-4"><?= $edit ? 'Update' : 'Save' ?></button>
        <?php if ($edit): ?><a href="<?= base_url('admin/faqs.php') ?>" class="btn btn-outline-secondary">Cancel</a><?php endif; ?>
      </div>
    </form>
  </div>
</div>
<div class="panel">
  <div class="panel-head"><strong>All FAQs (<?= count($items) ?>)</strong></div>
  <div class="panel-body p-0">
    <table class="admin-table">
      <tr><th>Question</th><th>Status</th><th>Actions</th></tr>
      <?php foreach ($items as $f): ?>
        <tr>
          <td><?= h($f['question']) ?></td>
          <td><span class="badge badge-status-<?= $f['status'] ?>"><?= $f['status'] ? 'Active' : 'Inactive' ?></span></td>
          <td>
            <a href="?edit=<?= $f['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-pen"></i></a>
            <a href="?delete=<?= $f['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete?')"><i class="fa-solid fa-trash"></i></a>
          </td>
        </tr>
      <?php endforeach; ?>
    </table>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
