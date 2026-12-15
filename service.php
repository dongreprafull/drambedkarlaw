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
    <div class="row g-5 align-items-start mb-4">
      <div class="col-lg-5">
        <?php if ($s['image']): ?><img src="<?= base_url('uploads/pages/' . h($s['image'])) ?>" class="w-100" style="border:1px solid var(--line)" alt=""><?php endif; ?>
      </div>
      <div class="col-lg-7">
        <h3><?= h($s['title']) ?></h3>
        <div class="divider-gold"></div>
        <p class="lead"><?= h($s['short_desc']) ?></p>
      </div>
    </div>

    <?php if ($s['content']): ?>
    <div class="content-card">
      <?= $s['content'] ?>
    </div>
    <?php endif; ?>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
