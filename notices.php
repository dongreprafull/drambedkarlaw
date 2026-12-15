<?php
require_once __DIR__ . '/includes/functions.php';
$page_title = 'Notices';
$notices = $pdo->query("SELECT * FROM news WHERE type='notice' AND status=1 ORDER BY published_at DESC")->fetchAll();
include __DIR__ . '/includes/header.php';
?>
<div class="page-banner">
  <div class="container"><h1>Notices</h1><div class="crumb"><a href="<?= base_url('index.php') ?>">Home</a> / Notices</div></div>
</div>
<section class="section">
  <div class="container">
    <div class="content-card">
      <table class="simple">
        <tr><th style="width:140px">Date</th><th>Notice</th><th style="width:120px"></th></tr>
        <?php foreach ($notices as $n): ?>
        <tr>
          <td><?= h(format_date($n['published_at'])) ?></td>
          <td><a href="<?= base_url('news-detail.php?slug=' . urlencode($n['slug'])) ?>"><?= h($n['title']) ?></a></td>
          <td><?php if ($n['attachment']): ?><a href="<?= base_url('uploads/news/' . h($n['attachment'])) ?>" target="_blank" class="btn btn-sm btn-outline-navy">Download</a><?php endif; ?></td>
        </tr>
        <?php endforeach; ?>
        <?php if (!$notices): ?><tr><td colspan="3" class="text-muted">No notices published yet.</td></tr><?php endif; ?>
      </table>
    </div>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
