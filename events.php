<?php
require_once __DIR__ . '/includes/functions.php';
$page_title = 'Events';
$events = $pdo->query("SELECT * FROM events WHERE status=1 ORDER BY event_date DESC")->fetchAll();
include __DIR__ . '/includes/header.php';
?>
<div class="page-banner">
  <div class="container"><h1>Events</h1><div class="crumb"><a href="<?= base_url('index.php') ?>">Home</a> / Events</div></div>
</div>
<section class="section">
  <div class="container">
    <div class="row g-4">
      <?php foreach ($events as $e): ?>
        <div class="col-md-4">
          <a href="<?= base_url('event-detail.php?slug=' . urlencode($e['slug'])) ?>" class="news-card text-decoration-none h-100">
            <div class="news-date">
              <div class="d"><?= h(format_date($e['event_date'], 'd')) ?></div>
              <div class="m"><?= h(format_date($e['event_date'], 'M Y')) ?></div>
            </div>
            <div><h5><?= h($e['title']) ?></h5><p><i class="fa-solid fa-location-dot me-1"></i><?= h($e['location']) ?></p></div>
          </a>
        </div>
      <?php endforeach; ?>
      <?php if (!$events): ?><p class="text-muted">No events published yet.</p><?php endif; ?>
    </div>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
