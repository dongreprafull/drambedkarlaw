<?php
require_once __DIR__ . '/includes/functions.php';
$stmt = $pdo->prepare("SELECT * FROM news WHERE slug=? AND status=1 LIMIT 1");
$stmt->execute([$_GET['slug'] ?? '']);
$n = $stmt->fetch();
if (!$n) { header('Location: ' . base_url('news.php')); exit; }
$page_title = $n['title'];
include __DIR__ . '/includes/header.php';
?>
<div class="page-banner">
  <div class="container"><h1><?= h($n['title']) ?></h1><div class="crumb"><a href="<?= base_url('index.php') ?>">Home</a> / <a href="<?= base_url('news.php') ?>">News</a> / <?= h($n['title']) ?></div></div>
</div>
<section class="section">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-9">
        <?php if ($n['image']): ?><img src="<?= base_url('uploads/news/' . h($n['image'])) ?>" class="w-100 mb-4" style="border:1px solid var(--line)" alt=""><?php endif; ?>
        <p class="text-muted"><?= h(format_date($n['published_at'], 'd F Y')) ?></p>
        <div><?= $n['content'] ?: h($n['short_desc']) ?></div>
        <?php if ($n['attachment']): ?><a href="<?= base_url('uploads/news/' . h($n['attachment'])) ?>" target="_blank" class="btn btn-outline-navy mt-3">Download Attachment</a><?php endif; ?>
      </div>
    </div>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
