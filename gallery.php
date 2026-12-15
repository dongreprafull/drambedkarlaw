<?php
require_once __DIR__ . '/includes/functions.php';
$page_title = 'Image Gallery';
$gallery = $pdo->query("SELECT * FROM gallery WHERE status=1 ORDER BY created_at DESC")->fetchAll();
include __DIR__ . '/includes/header.php';
?>
<div class="page-banner">
  <div class="container"><h1>Image Gallery</h1><div class="crumb"><a href="<?= base_url('index.php') ?>">Home</a> / Gallery</div></div>
</div>
<section class="section">
  <div class="container">
    <div class="row g-3">
      <?php foreach ($gallery as $g): ?>
        <div class="col-md-4 col-6">
          <a href="<?= base_url('uploads/gallery/' . h($g['image'])) ?>" data-bs-toggle="modal" data-bs-target="#imgModal" onclick="document.getElementById('modalImg').src=this.href;return false;">
            <div class="gallery-item"><img src="<?= base_url('uploads/gallery/' . h($g['image'])) ?>" alt="<?= h($g['title']) ?>"></div>
          </a>
        </div>
      <?php endforeach; ?>
      <?php if (!$gallery): ?><p class="text-muted">Gallery images will be added soon.</p><?php endif; ?>
    </div>
  </div>
</section>

<div class="modal fade" id="imgModal"><div class="modal-dialog modal-lg modal-dialog-centered"><div class="modal-content">
  <div class="modal-body p-0"><img id="modalImg" src="" class="w-100"></div>
</div></div></div>

<?php include __DIR__ . '/includes/footer.php'; ?>
