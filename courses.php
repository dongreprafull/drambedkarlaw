<?php
require_once __DIR__ . '/includes/functions.php';
$page_title = 'Courses';
$courses = $pdo->query("SELECT * FROM courses WHERE status=1 ORDER BY sort_order")->fetchAll();
include __DIR__ . '/includes/header.php';
?>
<div class="page-banner">
  <div class="container">
    <h1>Our Programmes</h1>
    <div class="crumb"><a href="<?= base_url('index.php') ?>">Home</a> / Courses</div>
  </div>
</div>
<section class="section">
  <div class="container">
    <?php foreach ($courses as $c): ?>
      <div class="programme-row">
        <div class="programme-media">
          <img src="<?= $c['image'] ? base_url('uploads/courses/' . h($c['image'])) : 'https://images.unsplash.com/photo-1589391886645-d51941baf7fb?q=80&w=600&auto=format&fit=crop' ?>" alt="<?= h($c['name']) ?>">
        </div>
        <div class="programme-body">
          <span class="programme-duration"><?= h($c['duration']) ?> &middot; Eligibility: <?= h($c['eligibility']) ?></span>
          <h3><?= h($c['name']) ?></h3>
          <p><?= h(excerpt($c['description'], 200)) ?></p>
          <a href="<?= base_url('course-detail.php?slug=' . urlencode($c['slug'])) ?>" class="btn btn-outline-navy btn-sm px-3">View Details</a>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
