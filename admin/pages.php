<?php
$page_title = 'Pages';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/upload.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? null;
    $title = trim($_POST['title']);
    $slug = trim($_POST['slug']) ?: slugify($title);
    $menu_group = trim($_POST['menu_group']);
    $content = $_POST['content'];
    $status = isset($_POST['status']) ? 1 : 0;
    $banner = handle_upload('banner_image', 'pages');

    if ($id) {
        if ($banner) {
            $stmt = $pdo->prepare("UPDATE pages SET title=?,slug=?,menu_group=?,content=?,status=?,banner_image=? WHERE id=?");
            $stmt->execute([$title, $slug, $menu_group, $content, $status, $banner, $id]);
        } else {
            $stmt = $pdo->prepare("UPDATE pages SET title=?,slug=?,menu_group=?,content=?,status=? WHERE id=?");
            $stmt->execute([$title, $slug, $menu_group, $content, $status, $id]);
        }
        set_flash('success', 'Page updated successfully.');
    } else {
        $stmt = $pdo->prepare("INSERT INTO pages (title,slug,menu_group,content,status,banner_image) VALUES (?,?,?,?,?,?)");
        $stmt->execute([$title, $slug, $menu_group, $content, $status, $banner]);
        set_flash('success', 'Page created successfully.');
    }
    redirect(base_url('admin/pages.php'));
}

if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM pages WHERE id=?");
    $stmt->execute([$_GET['delete']]);
    set_flash('success', 'Page deleted.');
    redirect(base_url('admin/pages.php'));
}

$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM pages WHERE id=?");
    $stmt->execute([$_GET['edit']]);
    $edit = $stmt->fetch();
}

$pages = $pdo->query("SELECT * FROM pages ORDER BY menu_group, title")->fetchAll();
?>

<div class="panel mb-3">
  <div class="panel-head"><strong><?= $edit ? 'Edit Page' : 'Add New Page' ?></strong></div>
  <div class="panel-body">
    <form method="post" enctype="multipart/form-data" class="row g-3">
      <input type="hidden" name="id" value="<?= h($edit['id'] ?? '') ?>">
      <div class="col-md-6"><label class="form-label">Title</label><input required name="title" class="form-control" value="<?= h($edit['title'] ?? '') ?>"></div>
      <div class="col-md-3"><label class="form-label">Slug (optional)</label><input name="slug" class="form-control" value="<?= h($edit['slug'] ?? '') ?>"></div>
      <div class="col-md-3"><label class="form-label">Menu Group</label><input name="menu_group" class="form-control" placeholder="e.g. About, NAAC" value="<?= h($edit['menu_group'] ?? '') ?>"></div>
      <div class="col-12"><label class="form-label">Content</label><textarea name="content" rows="6" class="form-control"><?= h($edit['content'] ?? '') ?></textarea></div>
      <div class="col-md-6"><label class="form-label">Banner Image</label><input type="file" name="banner_image" class="form-control"></div>
      <div class="col-md-6 d-flex align-items-end"><div class="form-check"><input type="checkbox" class="form-check-input" name="status" id="st" <?= (!$edit || $edit['status']) ? 'checked' : '' ?>><label class="form-check-label" for="st">Published</label></div></div>
      <div class="col-12">
        <button class="btn btn-purple px-4"><?= $edit ? 'Update' : 'Save' ?> Page</button>
        <?php if ($edit): ?><a href="<?= base_url('admin/pages.php') ?>" class="btn btn-outline-secondary">Cancel</a><?php endif; ?>
      </div>
    </form>
  </div>
</div>

<div class="panel">
  <div class="panel-head"><strong>All Pages (<?= count($pages) ?>)</strong></div>
  <div class="panel-body p-0">
    <table class="admin-table">
      <tr><th>Title</th><th>Group</th><th>Slug</th><th>Status</th><th>Actions</th></tr>
      <?php foreach ($pages as $p): ?>
        <tr>
          <td><?= h($p['title']) ?></td>
          <td><?= h($p['menu_group']) ?></td>
          <td><code><?= h($p['slug']) ?></code></td>
          <td><span class="badge badge-status-<?= $p['status'] ?>"><?= $p['status'] ? 'Published' : 'Draft' ?></span></td>
          <td>
            <a href="<?= base_url('page.php?slug=' . urlencode($p['slug'])) ?>" target="_blank" class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-eye"></i></a>
            <a href="?edit=<?= $p['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-pen"></i></a>
            <a href="?delete=<?= $p['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this page?')"><i class="fa-solid fa-trash"></i></a>
          </td>
        </tr>
      <?php endforeach; ?>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
