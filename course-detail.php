<?php
require_once __DIR__ . '/includes/functions.php';
$stmt = $pdo->prepare("SELECT * FROM courses WHERE slug=? AND status=1 LIMIT 1");
$stmt->execute([$_GET['slug'] ?? '']);
$c = $stmt->fetch();
if (!$c) { header('Location: ' . base_url('courses.php')); exit; }
$page_title = $c['name'];
include __DIR__ . '/includes/header.php';
?>
<div class="page-banner">
  <div class="container">
    <h1><?= h($c['name']) ?></h1>
    <div class="crumb"><a href="<?= base_url('index.php') ?>">Home</a> / <a href="<?= base_url('courses.php') ?>">Courses</a> / <?= h($c['name']) ?></div>
  </div>
</div>
<section class="section">
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-8">
        <img src="<?= $c['image'] ? base_url('uploads/courses/' . h($c['image'])) : 'https://images.unsplash.com/photo-1589391886645-d51941baf7fb?q=80&w=900&auto=format&fit=crop' ?>" class="w-100 mb-4" style="border:1px solid var(--line)" alt="">
        <h3>Programme Overview</h3>
        <div class="divider-gold"></div>
        <div><?= $c['description'] ?: '<p>Detailed description coming soon.</p>' ?></div>
      </div>
      <div class="col-lg-4">
        <div class="content-card">
          <table class="simple">
            <tr><th>Duration</th><td><?= h($c['duration']) ?></td></tr>
            <tr><th>Eligibility</th><td><?= h($c['eligibility']) ?></td></tr>
            <tr><th>Seats</th><td><?= h($c['seats'] ?: 'As per norms') ?></td></tr>
            <tr><th>Fees</th><td><?= h($c['fees'] ?: 'As per norms') ?></td></tr>
          </table>
          <a href="<?= base_url('page.php?slug=admission') ?>" class="btn btn-gold w-100 mt-2">Apply Now</a>
          <?php if ($c['syllabus_file']): ?>
            <a href="<?= base_url('uploads/courses/' . h($c['syllabus_file'])) ?>" class="btn btn-outline-navy w-100 mt-2" target="_blank">Download Syllabus</a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
