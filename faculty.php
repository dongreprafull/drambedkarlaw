<?php
require_once __DIR__ . '/includes/functions.php';
$page_title = 'Faculty';
$faculty = $pdo->query("SELECT * FROM faculty WHERE status=1 ORDER BY category, sort_order")->fetchAll();
include __DIR__ . '/includes/header.php';
?>
<div class="page-banner">
  <div class="container">
    <h1>Faculty &amp; Staff</h1>
    <div class="crumb"><a href="<?= base_url('index.php') ?>">Home</a> / Faculty</div>
  </div>
</div>
<section class="section">
  <div class="container">
    <div class="row g-4">
      <?php foreach ($faculty as $f): ?>
        <div class="col-lg-3 col-md-4 col-6">
          <div class="faculty-card">
            <img src="<?= $f['photo'] ? base_url('uploads/faculty/' . h($f['photo'])) : 'https://images.unsplash.com/photo-1544717305-2782549b5136?q=80&w=400&auto=format&fit=crop' ?>" alt="<?= h($f['name']) ?>">
            <h5><?= h($f['name']) ?></h5>
            <span><?= h($f['designation']) ?></span><br>
            <span class="small text-muted"><?= h($f['qualification']) ?></span>
          </div>
        </div>
      <?php endforeach; ?>
      <?php if (!$faculty): ?><p class="text-muted">Faculty details will be published soon.</p><?php endif; ?>
    </div>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
