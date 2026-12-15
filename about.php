<?php
require_once __DIR__ . '/includes/functions.php';
$page_title = 'About Us';
$faculty = $pdo->query("SELECT * FROM faculty WHERE status=1 ORDER BY category, sort_order")->fetchAll();
include __DIR__ . '/includes/header.php';
?>
<div class="page-banner">
  <div class="container">
    <h1>About Us</h1>
    <div class="crumb"><a href="<?= base_url('index.php') ?>">Home</a> / About</div>
  </div>
</div>

<section class="section">
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-6">
        <h2>A legacy since 1968</h2>
        <div class="divider-gold"></div>
        <p>Dr. Ambedkar College of Law began functioning on 15 June 1968 under the People's Education Society, Mumbai, carrying forward Dr. B. R. Ambedkar's lifelong vision of education as the means to social justice and equality.</p>
        <p>The college has, for over five decades, trained generations of advocates, judges, legal academics and public servants, with a special focus on making quality legal education accessible to students from all sections of society.</p>
      </div>
      <div class="col-lg-6">
        <img src="<?= base_url('assets/images/about-campus.jpg') ?>" class="w-100" style="border:1px solid var(--line)" alt="Campus" onerror="this.src='https://images.unsplash.com/photo-1562774053-701939374585?q=80&w=900&auto=format&fit=crop'">
      </div>
    </div>
  </div>
</section>

<section class="section bg-panel">
  <div class="container">
    <div class="section-title">
      <h2>Our Programmes</h2>
      <div class="divider-gold"></div>
    </div>
    <div class="row g-3 mt-2">
      <div class="col-md-3 col-6"><div class="content-card text-center"><h5>Diploma</h5><span class="text-muted small">1 Year</span></div></div>
      <div class="col-md-3 col-6"><div class="content-card text-center"><h5>BA LLB</h5><span class="text-muted small">5 Years</span></div></div>
      <div class="col-md-3 col-6"><div class="content-card text-center"><h5>LLB</h5><span class="text-muted small">3 Years</span></div></div>
      <div class="col-md-3 col-6"><div class="content-card text-center"><h5>LLM</h5><span class="text-muted small">2 Years</span></div></div>
    </div>
  </div>
</section>

<?php if ($faculty): ?>
<section class="section">
  <div class="container">
    <div class="section-title">
      <h2>Our Team</h2>
      <div class="divider-gold"></div>
    </div>
    <div class="row g-4 mt-2">
      <?php foreach ($faculty as $f): ?>
        <div class="col-lg-3 col-md-4 col-6">
          <div class="faculty-card">
            <img src="<?= $f['photo'] ? base_url('uploads/faculty/' . h($f['photo'])) : 'https://images.unsplash.com/photo-1544717305-2782549b5136?q=80&w=400&auto=format&fit=crop' ?>" alt="<?= h($f['name']) ?>">
            <h5><?= h($f['name']) ?></h5>
            <span><?= h($f['designation']) ?></span>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
