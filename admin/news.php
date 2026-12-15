<?php
$page_title = 'Blogs / News';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/upload.php';
$TYPE = 'news';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? null;
    $title = trim($_POST['title']);
    $slug = trim($_POST['slug']) ?: slugify($title);
    $short_desc = trim($_POST['short_desc']);
    $content = $_POST['content'];
    $published_at = $_POST['published_at'] ?: date('Y-m-d');
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    $status = isset($_POST['status']) ? 1 : 0;
    $image = handle_upload('image', 'news');
    $attachment = handle_upload('attachment', 'news');

    if ($id) {
        $sql = "UPDATE news SET title=?,slug=?,short_desc=?,content=?,published_at=?,is_featured=?,status=?";
        $params = [$title, $slug, $short_desc, $content, $published_at, $is_featured, $status];
        if ($image) { $sql .= ",image=?"; $params[] = $image; }
        if ($attachment) { $sql .= ",attachment=?"; $params[] = $attachment; }
        $sql .= " WHERE id=? AND type=?";
        $params[] = $id; $params[] = $TYPE;
        $pdo->prepare($sql)->execute($params);
        set_flash('success', 'News updated successfully.');
    } else {
        $stmt = $pdo->prepare("INSERT INTO news (title,slug,type,short_desc,content,image,attachment,published_at,is_featured,status) VALUES (?,?,?,?,?,?,?,?,?,?)");
        $stmt->execute([$title, $slug, $TYPE, $short_desc, $content, $image, $attachment, $published_at, $is_featured, $status]);
        set_flash('success', 'News published successfully.');
    }
    redirect(base_url('admin/news.php'));
}

if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM news WHERE id=? AND type=?")->execute([$_GET['delete'], $TYPE]);
    set_flash('success', 'News deleted.');
    redirect(base_url('admin/news.php'));
}

$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM news WHERE id=? AND type=?");
    $stmt->execute([$_GET['edit'], $TYPE]);
    $edit = $stmt->fetch();
}
$items = $pdo->query("SELECT * FROM news WHERE type='news' ORDER BY published_at DESC")->fetchAll();
?>

<div class="panel mb-3">
  <div class="panel-head"><strong><?= $edit ? 'Edit News' : 'Add News' ?></strong></div>
  <div class="panel-body">
    <form method="post" enctype="multipart/form-data" class="row g-3">
      <input type="hidden" name="id" value="<?= h($edit['id'] ?? '') ?>">
      <div class="col-md-8"><label class="form-label">Title</label><input required name="title" class="form-control" value="<?= h($edit['title'] ?? '') ?>"></div>
      <div class="col-md-4"><label class="form-label">Published Date</label><input type="date" name="published_at" class="form-control" value="<?= h($edit['published_at'] ?? date('Y-m-d')) ?>"></div>
      <div class="col-12"><label class="form-label">Short Description</label><input name="short_desc" class="form-control" value="<?= h($edit['short_desc'] ?? '') ?>"></div>
      <div class="col-12"><label class="form-label">Content</label><textarea name="content" rows="6" class="form-control"><?= h($edit['content'] ?? '') ?></textarea></div>
      <div class="col-md-6"><label class="form-label">Featured Image</label><input type="file" name="image" class="form-control"></div>
      <div class="col-md-6"><label class="form-label">Attachment (PDF)</label><input type="file" name="attachment" class="form-control"></div>
      <div class="col-md-6"><div class="form-check"><input type="checkbox" class="form-check-input" name="is_featured" id="ft" <?= !empty($edit['is_featured']) ? 'checked' : '' ?>><label class="form-check-label" for="ft">Featured</label></div></div>
      <div class="col-md-6"><div class="form-check"><input type="checkbox" class="form-check-input" name="status" id="st" <?= (!$edit || $edit['status']) ? 'checked' : '' ?>><label class="form-check-label" for="st">Published</label></div></div>
      <div class="col-12">
        <button class="btn btn-purple px-4"><?= $edit ? 'Update' : 'Publish' ?></button>
        <?php if ($edit): ?><a href="<?= base_url('admin/news.php') ?>" class="btn btn-outline-secondary">Cancel</a><?php endif; ?>
      </div>
    </form>
  </div>
</div>

<div class="panel">
  <div class="panel-head"><strong>All News (<?= count($items) ?>)</strong></div>
  <div class="panel-body p-0">
    <table class="admin-table">
      <tr><th>Image</th><th>Title</th><th>Date</th><th>Status</th><th>Actions</th></tr>
      <?php foreach ($items as $n): ?>
        <tr>
          <td><?php if ($n['image']): ?><img class="thumb" src="<?= base_url('uploads/news/' . h($n['image'])) ?>"><?php endif; ?></td>
          <td><?= h($n['title']) ?></td>
          <td><?= h(format_date($n['published_at'])) ?></td>
          <td><span class="badge badge-status-<?= $n['status'] ?>"><?= $n['status'] ? 'Published' : 'Draft' ?></span></td>
          <td>
            <a href="<?= base_url('news-detail.php?slug=' . urlencode($n['slug'])) ?>" target="_blank" class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-eye"></i></a>
            <a href="?edit=<?= $n['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-pen"></i></a>
            <a href="?delete=<?= $n['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete?')"><i class="fa-solid fa-trash"></i></a>
          </td>
        </tr>
      <?php endforeach; ?>
    </table>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
