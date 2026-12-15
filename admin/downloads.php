<?php
$page_title = 'Downloads';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/upload.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $category = trim($_POST['category']);
    $file = handle_upload('file', 'downloads');
    if ($file) {
        $pdo->prepare("INSERT INTO downloads (title,category,file) VALUES (?,?,?)")->execute([$title, $category, $file]);
        set_flash('success', 'File uploaded.');
    } else {
        set_flash('error', 'Please choose a valid file.');
    }
    redirect(base_url('admin/downloads.php'));
}
if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM downloads WHERE id=?")->execute([$_GET['delete']]);
    set_flash('success', 'Deleted.');
    redirect(base_url('admin/downloads.php'));
}
$items = $pdo->query("SELECT * FROM downloads ORDER BY uploaded_at DESC")->fetchAll();
?>
<div class="panel mb-3">
  <div class="panel-head"><strong>Upload Document</strong></div>
  <div class="panel-body">
    <form method="post" enctype="multipart/form-data" class="row g-3">
      <div class="col-md-5"><label class="form-label">Title</label><input required name="title" class="form-control"></div>
      <div class="col-md-4"><label class="form-label">Category</label><input name="category" class="form-control" placeholder="e.g. Syllabus, RTI, Forms"></div>
      <div class="col-md-3"><label class="form-label">File</label><input type="file" name="file" class="form-control" required></div>
      <div class="col-12"><button class="btn btn-purple px-4">Upload</button></div>
    </form>
  </div>
</div>
<div class="panel">
  <div class="panel-head"><strong>All Documents (<?= count($items) ?>)</strong></div>
  <div class="panel-body p-0">
    <table class="admin-table">
      <tr><th>Title</th><th>Category</th><th>Uploaded</th><th>Actions</th></tr>
      <?php foreach ($items as $d): ?>
        <tr>
          <td><?= h($d['title']) ?></td><td><?= h($d['category']) ?></td><td><?= h(format_date($d['uploaded_at'])) ?></td>
          <td>
            <a href="<?= base_url('uploads/downloads/' . h($d['file'])) ?>" target="_blank" class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-download"></i></a>
            <a href="?delete=<?= $d['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete?')"><i class="fa-solid fa-trash"></i></a>
          </td>
        </tr>
      <?php endforeach; ?>
    </table>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
