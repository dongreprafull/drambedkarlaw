<?php
require_once __DIR__ . '/includes/functions.php';
$stmt = $pdo->prepare("SELECT * FROM events WHERE slug=? AND status=1 LIMIT 1");
$stmt->execute([$_GET['slug'] ?? '']);
$e = $stmt->fetch();
if (!$e) { header('Location: ' . base_url('events.php')); exit; }
$page_title = $e['title'];
include __DIR__ . '/includes/header.php';
?>
<div class="page-banner">
  <div class="container"><h1><?= h($e['title']) ?></h1><div class="crumb"><a href="<?= base_url('index.php') ?>">Home</a> / <a href="<?= base_url('events.php') ?>">Events</a> / <?= h($e['title']) ?></div></div>
</div>
<section class="section">
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-8">
        <?php if ($e['image']): ?><img src="<?= base_url('uploads/news/' . h($e['image'])) ?>" class="w-100 mb-4" style="border:1px solid var(--line)" alt=""><?php endif; ?>
        <div><?= $e['description'] ?></div>
      </div>
      <div class="col-lg-4">
        <div class="content-card">
          <p><i class="fa-solid fa-calendar me-2"></i><?= h(format_date($e['event_date'], 'd M Y')) ?></p>
          <p class="mb-0"><i class="fa-solid fa-location-dot me-2"></i><?= h($e['location']) ?></p>
        </div>
      </div>
    </div>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
