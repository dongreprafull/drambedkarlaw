<?php
$page_title = 'Notices';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/upload.php';
$TYPE = 'notice';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? null;
    $title = trim($_POST['title']);
    $slug = trim($_POST['slug']) ?: slugify($title);
    $content = $_POST['content'];
    $published_at = $_POST['published_at'] ?: date('Y-m-d');
    $status = isset($_POST['status']) ? 1 : 0;
    $attachment = handle_upload('attachment', 'news');

    if ($id) {
        $sql = "UPDATE news SET title=?,slug=?,content=?,published_at=?,status=?";
        $params = [$title, $slug, $content, $published_at, $status];
        if ($attachment) { $sql .= ",attachment=?"; $params[] = $attachment; }
        $sql .= " WHERE id=? AND type=?";
        $params[] = $id; $params[] = $TYPE;
        $pdo->prepare($sql)->execute($params);
        set_flash('success', 'Notice updated successfully.');
    } else {
        $stmt = $pdo->prepare("INSERT INTO news (title,slug,type,content,attachment,published_at,status) VALUES (?,?,?,?,?,?,?)");
        $stmt->execute([$title, $slug, $TYPE, $content, $attachment, $published_at, $status]);
        set_flash('success', 'Notice published successfully.');
    }
    redirect(base_url('admin/notices.php'));
}

if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM news WHERE id=? AND type=?")->execute([$_GET['delete'], $TYPE]);
    set_flash('success', 'Notice deleted.');
    redirect(base_url('admin/notices.php'));
}

$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM news WHERE id=? AND type=?");
    $stmt->execute([$_GET['edit'], $TYPE]);
    $edit = $stmt->fetch();
}
$items = $pdo->query("SELECT * FROM news WHERE type='notice' ORDER BY published_at DESC")->fetchAll();
?>

<div class="panel mb-3">
  <div class="panel-head"><strong><?= $edit ? 'Edit Notice' : 'Add Notice' ?></strong></div>
  <div class="panel-body">
    <form method="post" enctype="multipart/form-data" class="row g-3">
      <input type="hidden" name="id" value="<?= h($edit['id'] ?? '') ?>">
      <div class="col-md-8"><label class="form-label">Title</label><input required name="title" class="form-control" value="<?= h($edit['title'] ?? '') ?>"></div>
      <div class="col-md-4"><label class="form-label">Date</label><input type="date" name="published_at" class="form-control" value="<?= h($edit['published_at'] ?? date('Y-m-d')) ?>"></div>
      <div class="col-12"><label class="form-label">Details</label><textarea name="content" rows="4" class="form-control"><?= h($edit['content'] ?? '') ?></textarea></div>
      <div class="col-md-6"><label class="form-label">Attachment (PDF)</label><input type="file" name="attachment" class="form-control"></div>
      <div class="col-md-6 d-flex align-items-end"><div class="form-check"><input type="checkbox" class="form-check-input" name="status" id="st" <?= (!$edit || $edit['status']) ? 'checked' : '' ?>><label class="form-check-label" for="st">Published</label></div></div>
      <div class="col-12">
        <button class="btn btn-purple px-4"><?= $edit ? 'Update' : 'Publish' ?></button>
        <?php if ($edit): ?><a href="<?= base_url('admin/notices.php') ?>" class="btn btn-outline-secondary">Cancel</a><?php endif; ?>
      </div>
    </form>
  </div>
</div>

<div class="panel">
  <div class="panel-head"><strong>All Notices (<?= count($items) ?>)</strong></div>
  <div class="panel-body p-0">
    <table class="admin-table">
      <tr><th>Title</th><th>Date</th><th>Status</th><th>Actions</th></tr>
      <?php foreach ($items as $n): ?>
        <tr>
          <td><?= h($n['title']) ?></td>
          <td><?= h(format_date($n['published_at'])) ?></td>
          <td><span class="badge badge-status-<?= $n['status'] ?>"><?= $n['status'] ? 'Published' : 'Draft' ?></span></td>
          <td>
            <a href="?edit=<?= $n['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-pen"></i></a>
            <a href="?delete=<?= $n['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete?')"><i class="fa-solid fa-trash"></i></a>
          </td>
        </tr>
      <?php endforeach; ?>
    </table>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
