<?php
require_once __DIR__ . '/includes/functions.php';
$page_title = 'Home';
$settings = get_settings();

$courses = $pdo->query("SELECT * FROM courses WHERE status=1 ORDER BY sort_order LIMIT 4")->fetchAll();
$notices = $pdo->query("SELECT * FROM news WHERE type='notice' AND status=1 ORDER BY published_at DESC LIMIT 8")->fetchAll();
$news    = $pdo->query("SELECT * FROM news WHERE type='news' AND status=1 ORDER BY published_at DESC LIMIT 3")->fetchAll();
$events  = $pdo->query("SELECT * FROM events WHERE status=1 AND event_date >= CURDATE() ORDER BY event_date ASC LIMIT 3")->fetchAll();
$faculty = $pdo->query("SELECT * FROM faculty WHERE status=1 ORDER BY sort_order LIMIT 8")->fetchAll();
$gallery = $pdo->query("SELECT * FROM gallery WHERE status=1 ORDER BY created_at DESC LIMIT 6")->fetchAll();

include __DIR__ . '/includes/header.php';
?>

<!-- HERO -->
<section class="hero">
  <div class="container">
    <div class="row align-items-center gy-4">
      <div class="col-lg-6">
        <div class="eyebrow mb-2">Since 1968 &middot; People's Education Society</div>
        <h1>Legal education rooted in the vision of Dr. B. R. Ambedkar</h1>
        <p class="lead my-3"><?= h($settings['tagline'] ?? '') ?>. We train advocates, judges and public servants who carry forward the constitutional idea of justice for all.</p>
        <div class="d-flex gap-3 flex-wrap">
          <a href="<?= base_url('page.php?slug=admission') ?>" class="btn btn-gold px-4 py-2">Apply for Admission</a>
          <a href="<?= base_url('courses.php') ?>" class="btn btn-outline-light px-4 py-2">Explore Courses</a>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="hero-figure">
          <img src="<?= base_url('assets/images/hero-campus.jpg') ?>" alt="College campus" onerror="this.src='https://images.unsplash.com/photo-1491841550275-ad7854e35ca6?q=80&w=1200&auto=format&fit=crop'">
        </div>
      </div>
    </div>
  </div>
  <div class="hero-stats">
    <div class="container">
      <div class="row">
        <div class="col-6 col-md-3 stat"><div class="num"><?= h($settings['stat_years'] ?? '58') ?>+</div><div class="lbl">Years of Legacy</div></div>
        <div class="col-6 col-md-3 stat"><div class="num"><?= h($settings['stat_students'] ?? '1200') ?>+</div><div class="lbl">Students</div></div>
        <div class="col-6 col-md-3 stat"><div class="num"><?= h($settings['stat_faculty'] ?? '40') ?>+</div><div class="lbl">Faculty Members</div></div>
        <div class="col-6 col-md-3 stat"><div class="num"><?= h($settings['stat_courses'] ?? '5') ?></div><div class="lbl">Programmes Offered</div></div>
      </div>
    </div>
  </div>
</section>

<!-- NOTICE TICKER -->
<div class="notice-strip">
  <div class="tag"><i class="fa-solid fa-bullhorn me-1"></i> Notices</div>
  <div class="notice-marquee">
    <ul>
      <?php if ($notices): foreach ($notices as $n): ?>
        <li><a href="<?= base_url('news-detail.php?slug=' . urlencode($n['slug'])) ?>"><?= h($n['title']) ?></a></li>
      <?php endforeach; else: ?>
        <li><a href="<?= base_url('notices.php') ?>">Admissions open for BA LLB, LLB, LLM and Diploma programmes 2026-27</a></li>
      <?php endif; ?>
    </ul>
  </div>
</div>

<!-- PROGRAMMES -->
<section class="section">
  <div class="container">
    <div class="section-title">
      <h2>Our Programmes</h2>
      <div class="divider-gold"></div>
      <p>From a one year diploma to a full BA LLB, choose the path that fits your goals in the legal profession.</p>
    </div>
    <div class="mt-4">
      <?php foreach ($courses as $c): ?>
        <div class="programme-row">
          <div class="programme-media">
            <img src="<?= $c['image'] ? base_url('uploads/courses/' . h($c['image'])) : 'https://images.unsplash.com/photo-1589391886645-d51941baf7fb?q=80&w=600&auto=format&fit=crop' ?>" alt="<?= h($c['name']) ?>">
          </div>
          <div class="programme-body">
            <span class="programme-duration"><?= h($c['duration']) ?></span>
            <h3><?= h($c['name']) ?></h3>
            <p><?= h(excerpt($c['description'], 160)) ?></p>
            <a href="<?= base_url('course-detail.php?slug=' . urlencode($c['slug'])) ?>" class="btn btn-outline-navy btn-sm px-3">View Details</a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="text-center mt-4">
      <a href="<?= base_url('courses.php') ?>" class="btn btn-gold px-4">View All Programmes</a>
    </div>
  </div>
</section>

<!-- WHY US -->
<section class="section bg-panel">
  <div class="container">
    <div class="section-title">
      <h2>Why study law with us</h2>
      <div class="divider-gold"></div>
    </div>
    <ul class="feature-list mt-4">
      <li>
        <div class="icon"><i class="fa-solid fa-scale-balanced"></i></div>
        <div><h4>Constitutional foundation</h4><p>Curriculum shaped by Dr. Ambedkar's lifelong commitment to justice and equality.</p></div>
      </li>
      <li>
        <div class="icon"><i class="fa-solid fa-chalkboard-user"></i></div>
        <div><h4>Experienced faculty</h4><p>Learn from practising advocates and academics with decades of courtroom and teaching experience.</p></div>
      </li>
      <li>
        <div class="icon"><i class="fa-solid fa-book-open"></i></div>
        <div><h4>Well-stocked library</h4><p>A central library with law journals, bare acts, and digital legal databases.</p></div>
      </li>
      <li>
        <div class="icon"><i class="fa-solid fa-building-columns"></i></div>
        <div><h4>Moot courts &amp; practicals</h4><p>Hands-on exposure through moot court competitions, internships and legal aid clinics.</p></div>
      </li>
    </ul>
  </div>
</section>

<!-- FACULTY -->
<?php if ($faculty): ?>
<section class="section">
  <div class="container">
    <div class="section-title">
      <h2>Meet our faculty</h2>
      <div class="divider-gold"></div>
    </div>
    <div class="faculty-scroll mt-4">
      <?php foreach ($faculty as $f): ?>
        <div class="faculty-card">
          <img src="<?= $f['photo'] ? base_url('uploads/faculty/' . h($f['photo'])) : 'https://images.unsplash.com/photo-1544717305-2782549b5136?q=80&w=400&auto=format&fit=crop' ?>" alt="<?= h($f['name']) ?>">
          <h5><?= h($f['name']) ?></h5>
          <span><?= h($f['designation']) ?></span>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- NEWS + EVENTS -->
<section class="section bg-panel">
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-6">
        <h3 class="mb-3">Latest News</h3>
        <div class="d-flex flex-column gap-3">
          <?php if ($news): foreach ($news as $n): ?>
            <a href="<?= base_url('news-detail.php?slug=' . urlencode($n['slug'])) ?>" class="news-card text-decoration-none">
              <div class="news-date">
                <div class="d"><?= h(format_date($n['published_at'], 'd')) ?></div>
                <div class="m"><?= h(format_date($n['published_at'], 'M Y')) ?></div>
              </div>
              <div><h5><?= h($n['title']) ?></h5><p><?= h(excerpt($n['short_desc'] ?: $n['content'], 110)) ?></p></div>
            </a>
          <?php endforeach; else: ?>
            <p class="text-muted">No news published yet.</p>
          <?php endif; ?>
        </div>
      </div>
      <div class="col-lg-6">
        <h3 class="mb-3">Upcoming Events</h3>
        <div class="d-flex flex-column gap-3">
          <?php if ($events): foreach ($events as $e): ?>
            <a href="<?= base_url('event-detail.php?slug=' . urlencode($e['slug'])) ?>" class="news-card text-decoration-none">
              <div class="news-date">
                <div class="d"><?= h(format_date($e['event_date'], 'd')) ?></div>
                <div class="m"><?= h(format_date($e['event_date'], 'M Y')) ?></div>
              </div>
              <div><h5><?= h($e['title']) ?></h5><p><i class="fa-solid fa-location-dot me-1"></i><?= h($e['location']) ?></p></div>
            </a>
          <?php endforeach; else: ?>
            <p class="text-muted">No upcoming events right now.</p>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- GALLERY PREVIEW -->
<?php if ($gallery): ?>
<section class="section">
  <div class="container">
    <div class="section-title">
      <h2>Campus Gallery</h2>
      <div class="divider-gold"></div>
    </div>
    <div class="row g-3 mt-2">
      <?php foreach ($gallery as $g): ?>
        <div class="col-md-4 col-6">
          <div class="gallery-item">
            <img src="<?= base_url('uploads/gallery/' . h($g['image'])) ?>" alt="<?= h($g['title']) ?>">
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="text-center mt-4">
      <a href="<?= base_url('gallery.php') ?>" class="btn btn-outline-navy px-4">View Full Gallery</a>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- CTA -->
<section class="cta-band">
  <div class="container d-flex flex-wrap align-items-center justify-content-between gap-3">
    <div>
      <h3 class="mb-1">Admissions open for 2026-27</h3>
      <p class="mb-0 opacity-75">Seats are limited. Begin your journey towards a career in law today.</p>
    </div>
    <a href="<?= base_url('page.php?slug=admission') ?>" class="btn btn-gold px-4 py-2">Apply Now</a>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
