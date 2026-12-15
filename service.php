<?php
require_once __DIR__ . '/includes/functions.php';
$stmt = $pdo->prepare("SELECT * FROM services WHERE slug=? AND status=1 LIMIT 1");
$stmt->execute([$_GET['slug'] ?? '']);
$s = $stmt->fetch();
if (!$s) { header('Location: ' . base_url('index.php')); exit; }
$page_title = $s['title'];
include __DIR__ . '/includes/header.php';
?>
<div class="page-banner">
  <div class="container"><h1><?= h($s['title']) ?></h1><div class="crumb"><a href="<?= base_url('index.php') ?>">Home</a> / <?= h($s['title']) ?></div></div>
</div>
<section class="section">
  <div class="container">
    <div class="row g-4 g-lg-5 align-items-start mb-4">
      <?php if ($s['image']): ?>
      <div class="col-lg-4">
        <img src="<?= base_url('uploads/pages/' . h($s['image'])) ?>" class="w-100 people-photo" alt="<?= h($s['title']) ?>">
      </div>
      <?php endif; ?>
      <div class="<?= $s['image'] ? 'col-lg-8' : 'col-12' ?>">
        <h2 class="mb-3"><?= h($s['title']) ?></h2>
        <?php if ($s['content']): ?>
        <div class="content-card content-card-accent">
          <?php if ($s['short_desc']): ?><p class="lead"><strong><?= h($s['short_desc']) ?></strong></p><?php endif; ?>
          <?= $s['content'] ?>
        </div>
        <?php elseif ($s['short_desc']): ?>
          <p class="lead"><?= h($s['short_desc']) ?></p>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
