<?php
$page_title = 'Brand Logos';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/upload.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $link = trim($_POST['link']);
    $logo = handle_upload('logo', 'pages');
    if ($logo) {
        $pdo->prepare("INSERT INTO brand_logos (title,link,logo) VALUES (?,?,?)")->execute([$title, $link, $logo]);
        set_flash('success', 'Logo added.');
    }
    redirect(base_url('admin/brand-logos.php'));
}
if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM brand_logos WHERE id=?")->execute([$_GET['delete']]);
    set_flash('success', 'Deleted.');
    redirect(base_url('admin/brand-logos.php'));
}
$items = $pdo->query("SELECT * FROM brand_logos ORDER BY sort_order")->fetchAll();
?>
<div class="panel mb-3">
  <div class="panel-head"><strong>Add Brand / Affiliation Logo</strong></div>
  <div class="panel-body">
    <form method="post" enctype="multipart/form-data" class="row g-3">
      <div class="col-md-5"><label class="form-label">Title</label><input name="title" class="form-control" placeholder="e.g. Bar Council of India"></div>
      <div class="col-md-4"><label class="form-label">Link (optional)</label><input name="link" class="form-control"></div>
      <div class="col-md-3"><label class="form-label">Logo Image</label><input type="file" name="logo" class="form-control" required></div>
      <div class="col-12"><button class="btn btn-purple px-4">Add Logo</button></div>
    </form>
  </div>
</div>
<div class="panel">
  <div class="panel-head"><strong>Logos (<?= count($items) ?>)</strong></div>
  <div class="panel-body">
    <div class="row g-3">
      <?php foreach ($items as $l): ?>
        <div class="col-md-2 col-4 text-center">
          <img src="<?= base_url('uploads/pages/' . h($l['logo'])) ?>" class="w-100 mb-1" style="height:80px;object-fit:contain">
          <div class="small text-truncate"><?= h($l['title']) ?></div>
          <a href="?delete=<?= $l['id'] ?>" class="btn btn-sm btn-outline-danger mt-1" onclick="return confirm('Delete?')"><i class="fa-solid fa-trash"></i></a>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
