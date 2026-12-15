<?php
require_once __DIR__ . '/includes/functions.php';
$page_title = 'News';
$news = $pdo->query("SELECT * FROM news WHERE type='news' AND status=1 ORDER BY published_at DESC")->fetchAll();
include __DIR__ . '/includes/header.php';
?>
<div class="page-banner">
  <div class="container"><h1>News &amp; Announcements</h1><div class="crumb"><a href="<?= base_url('index.php') ?>">Home</a> / News</div></div>
</div>
<section class="section">
  <div class="container">
    <div class="row g-4">
      <?php foreach ($news as $n): ?>
        <div class="col-md-4">
          <a href="<?= base_url('news-detail.php?slug=' . urlencode($n['slug'])) ?>" class="text-decoration-none">
            <div class="content-card h-100">
              <?php if ($n['image']): ?><img src="<?= base_url('uploads/news/' . h($n['image'])) ?>" class="w-100 mb-3" style="height:170px;object-fit:cover" alt=""><?php endif; ?>
              <span class="programme-duration"><?= h(format_date($n['published_at'])) ?></span>
              <h5 class="mt-1"><?= h($n['title']) ?></h5>
              <p class="text-muted small mb-0"><?= h(excerpt($n['short_desc'] ?: $n['content'], 100)) ?></p>
            </div>
          </a>
        </div>
      <?php endforeach; ?>
      <?php if (!$news): ?><p class="text-muted">No news published yet.</p><?php endif; ?>
    </div>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
