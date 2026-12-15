<?php
$page_title = 'Services';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/upload.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? null;
    $title = trim($_POST['title']);
    $slug = trim($_POST['slug']) ?: slugify($title);
    $short_desc = trim($_POST['short_desc']);
    $content = $_POST['content'];
    $status = isset($_POST['status']) ? 1 : 0;
    $image = handle_upload('image', 'pages');
    if ($id) {
        $sql = "UPDATE services SET title=?,slug=?,short_desc=?,content=?,status=?";
        $params = [$title, $slug, $short_desc, $content, $status];
        if ($image) { $sql .= ",image=?"; $params[] = $image; }
        $sql .= " WHERE id=?"; $params[] = $id;
        $pdo->prepare($sql)->execute($params);
        set_flash('success', 'Service updated.');
    } else {
        $pdo->prepare("INSERT INTO services (title,slug,short_desc,content,status,image) VALUES (?,?,?,?,?,?)")->execute([$title, $slug, $short_desc, $content, $status, $image]);
        set_flash('success', 'Service added.');
    }
    redirect(base_url('admin/services.php'));
}
if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM services WHERE id=?")->execute([$_GET['delete']]);
    set_flash('success', 'Deleted.');
    redirect(base_url('admin/services.php'));
}
$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM services WHERE id=?");
    $stmt->execute([$_GET['edit']]);
    $edit = $stmt->fetch();
}
$items = $pdo->query("SELECT * FROM services ORDER BY sort_order")->fetchAll();
?>
<div class="panel mb-3">
  <div class="panel-head"><strong><?= $edit ? 'Edit Service' : 'Add Service' ?></strong></div>
  <div class="panel-body">
    <form method="post" enctype="multipart/form-data" class="row g-3">
      <input type="hidden" name="id" value="<?= h($edit['id'] ?? '') ?>">
      <div class="col-md-6"><label class="form-label">Title</label><input required name="title" class="form-control" value="<?= h($edit['title'] ?? '') ?>"></div>
      <div class="col-md-6"><label class="form-label">Slug</label><input name="slug" class="form-control" value="<?= h($edit['slug'] ?? '') ?>"></div>
      <div class="col-12"><label class="form-label">Short Description</label><input name="short_desc" class="form-control" value="<?= h($edit['short_desc'] ?? '') ?>"></div>
      <div class="col-12"><label class="form-label">Content</label><textarea name="content" rows="5" class="form-control"><?= h($edit['content'] ?? '') ?></textarea></div>
      <div class="col-md-6"><label class="form-label">Image</label><input type="file" name="image" class="form-control"></div>
      <div class="col-md-6 d-flex align-items-end"><div class="form-check"><input type="checkbox" class="form-check-input" name="status" id="st" <?= (!$edit || $edit['status']) ? 'checked' : '' ?>><label class="form-check-label" for="st">Active</label></div></div>
      <div class="col-12">
        <button class="btn btn-purple px-4"><?= $edit ? 'Update' : 'Save' ?></button>
        <?php if ($edit): ?><a href="<?= base_url('admin/services.php') ?>" class="btn btn-outline-secondary">Cancel</a><?php endif; ?>
      </div>
    </form>
  </div>
</div>
<div class="panel">
  <div class="panel-head"><strong>All Services (<?= count($items) ?>)</strong></div>
  <div class="panel-body p-0">
    <table class="admin-table">
      <tr><th>Title</th><th>Slug</th><th>Status</th><th>Actions</th></tr>
      <?php foreach ($items as $s): ?>
        <tr>
          <td><?= h($s['title']) ?></td><td><code><?= h($s['slug']) ?></code></td>
          <td><span class="badge badge-status-<?= $s['status'] ?>"><?= $s['status'] ? 'Active' : 'Inactive' ?></span></td>
          <td>
            <a href="?edit=<?= $s['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-pen"></i></a>
            <a href="?delete=<?= $s['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete?')"><i class="fa-solid fa-trash"></i></a>
          </td>
        </tr>
      <?php endforeach; ?>
    </table>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
