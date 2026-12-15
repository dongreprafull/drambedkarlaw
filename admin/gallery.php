<?php
$page_title = 'Image Gallery';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/upload.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $category = trim($_POST['category']);
    if (!empty($_FILES['images']['name'][0])) {
        foreach ($_FILES['images']['name'] as $i => $name) {
            if ($_FILES['images']['error'][$i] !== UPLOAD_ERR_OK) continue;
            $single = ['name'=>$name,'type'=>$_FILES['images']['type'][$i],'tmp_name'=>$_FILES['images']['tmp_name'][$i],'error'=>$_FILES['images']['error'][$i],'size'=>$_FILES['images']['size'][$i]];
            $_FILES['single_image'] = $single;
            $fname = handle_upload('single_image', 'gallery');
            if ($fname) {
                $pdo->prepare("INSERT INTO gallery (title,category,image) VALUES (?,?,?)")->execute([$title, $category, $fname]);
            }
        }
        set_flash('success', 'Images uploaded to gallery.');
    }
    redirect(base_url('admin/gallery.php'));
}
if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM gallery WHERE id=?")->execute([$_GET['delete']]);
    set_flash('success', 'Image deleted.');
    redirect(base_url('admin/gallery.php'));
}
$items = $pdo->query("SELECT * FROM gallery ORDER BY created_at DESC")->fetchAll();
?>
<div class="panel mb-3">
  <div class="panel-head"><strong>Upload Images</strong></div>
  <div class="panel-body">
    <form method="post" enctype="multipart/form-data" class="row g-3">
      <div class="col-md-4"><label class="form-label">Title</label><input name="title" class="form-control"></div>
      <div class="col-md-4"><label class="form-label">Category</label><input name="category" class="form-control" placeholder="e.g. Campus, Events"></div>
      <div class="col-md-4"><label class="form-label">Images (multiple allowed)</label><input type="file" name="images[]" multiple class="form-control" required></div>
      <div class="col-12"><button class="btn btn-purple px-4">Upload</button></div>
    </form>
  </div>
</div>
<div class="panel">
  <div class="panel-head"><strong>Gallery (<?= count($items) ?>)</strong></div>
  <div class="panel-body">
    <div class="row g-3">
      <?php foreach ($items as $g): ?>
        <div class="col-md-2 col-4 text-center">
          <img src="<?= base_url('uploads/gallery/' . h($g['image'])) ?>" class="w-100 mb-1" style="height:100px;object-fit:cover;border-radius:4px">
          <div class="small text-truncate"><?= h($g['title'] ?: $g['category']) ?></div>
          <a href="?delete=<?= $g['id'] ?>" class="btn btn-sm btn-outline-danger mt-1" onclick="return confirm('Delete this image?')"><i class="fa-solid fa-trash"></i></a>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
