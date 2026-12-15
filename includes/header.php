<?php
require_once __DIR__ . '/functions.php';
$settings = get_settings();
$flash = get_flash();
$current = basename($_SERVER['PHP_SELF']);
$header_notices = $pdo->query("SELECT * FROM news WHERE type='notice' AND status=1 ORDER BY published_at DESC LIMIT 8")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= isset($page_title) ? h($page_title) . ' | ' : '' ?><?= h($settings['site_name'] ?? 'Dr. Ambedkar College of Law') ?></title>
<meta name="description" content="<?= h($page_description ?? $settings['tagline'] ?? '') ?>">
<link rel="icon" href="<?= base_url('assets/images/favicon.png') ?>">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Merriweather:wght@400;700;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>

<!-- Top utility bar -->
<div class="topbar">
  <div class="container d-flex flex-wrap justify-content-between align-items-center py-1">
    <div class="topbar-left">
      <span><i class="fa-solid fa-location-dot"></i> <?= h($settings['address'] ?? '') ?></span>
      <span class="ms-3 d-none d-md-inline"><i class="fa-solid fa-phone"></i> <?= h($settings['phone'] ?? '') ?></span>
    </div>
    <div class="topbar-right">
      <a href="<?= base_url('news.php') ?>">News</a>
      <a href="<?= base_url('events.php') ?>">Events</a>
      <a href="<?= base_url('login.php') ?>">Login</a>
      <a href="<?= base_url('register.php') ?>">Register</a>
      <?php if (!empty($settings['youtube'])): ?><a href="<?= h($settings['youtube']) ?>" target="_blank"><i class="fa-brands fa-youtube"></i></a><?php endif; ?>
      <?php if (!empty($settings['facebook'])): ?><a href="<?= h($settings['facebook']) ?>" target="_blank"><i class="fa-brands fa-facebook"></i></a><?php endif; ?>
    </div>
  </div>
</div>

<!-- Main navigation -->
<nav class="navbar navbar-expand-lg main-nav sticky-top">
  <div class="container">
    <a class="navbar-brand" href="<?= base_url('index.php') ?>">
      <img src="<?= base_url('assets/images/logo.png') ?>" alt="<?= h($settings['site_name'] ?? '') ?>" onerror="this.style.display='none'">
      <span class="brand-text">
        <strong><?= h($settings['site_name'] ?? 'Dr. Ambedkar College of Law') ?></strong>
        <small><?= h($settings['tagline'] ?? '') ?></small>
      </span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="<?= base_url('index.php') ?>">Home</a></li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#">About</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="<?= base_url('about.php') ?>">About</a></li>
            <li><a class="dropdown-item" href="<?= base_url('page.php?slug=mission-vision') ?>">Mission &amp; Vision</a></li>
            <li><a class="dropdown-item" href="<?= base_url('page.php?slug=chairman-desk') ?>">Chairman Desk</a></li>
            <li><a class="dropdown-item" href="<?= base_url('page.php?slug=principals-desk') ?>">Principal's Desk</a></li>
            <li><a class="dropdown-item" href="<?= base_url('gallery.php') ?>">Image Gallery</a></li>
            <li><a class="dropdown-item" href="<?= base_url('events.php') ?>">Events</a></li>
            <li><a class="dropdown-item" href="<?= base_url('page.php?slug=downloads') ?>">Downloads</a></li>
          </ul>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#">Academic</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="<?= base_url('notices.php') ?>">Notices</a></li>
            <li><a class="dropdown-item" href="<?= base_url('page.php?slug=admission') ?>">Admission</a></li>
            <li><a class="dropdown-item" href="<?= base_url('faculty.php') ?>">Faculty</a></li>
            <li><a class="dropdown-item" href="<?= base_url('courses.php') ?>">Courses</a></li>
            <li><a class="dropdown-item" href="<?= base_url('page.php?slug=academic-outcomes') ?>">Academic Outcomes</a></li>
            <li><a class="dropdown-item" href="<?= base_url('page.php?slug=academic-calendar') ?>">Academic Calendar</a></li>
          </ul>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#">NAAC</a>
          <ul class="dropdown-menu">
            <li class="dropdown-submenu">
              <a class="dropdown-item" href="<?= base_url('page.php?slug=documents-for-naac') ?>">SSR Documents</a>
              <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="<?= base_url('page.php?slug=documents-for-naac') ?>">Documents For NAAC</a></li>
                <li><a class="dropdown-item" href="<?= base_url('page.php?slug=aqar-2016-17') ?>">AQAR 2016-17</a></li>
                <li><a class="dropdown-item" href="<?= base_url('page.php?slug=aqar-2017-18') ?>">AQAR 2017-18</a></li>
                <li><a class="dropdown-item" href="<?= base_url('page.php?slug=aqar-2018-19') ?>">AQAR 2018-19</a></li>
                <li><a class="dropdown-item" href="<?= base_url('page.php?slug=aqar-2019-20') ?>">AQAR 2019-20</a></li>
                <li><a class="dropdown-item" href="<?= base_url('page.php?slug=aqar-2020-21') ?>">AQAR 2020-21</a></li>
                <li><a class="dropdown-item" href="<?= base_url('page.php?slug=aqar-2021-22') ?>">AQAR 2021-22</a></li>
              </ul>
            </li>
            <li><a class="dropdown-item" href="<?= base_url('page.php?slug=iqac') ?>">IQAC</a></li>
            <li><a class="dropdown-item" href="<?= base_url('page.php?slug=certificates') ?>">Certificates</a></li>
            <li><a class="dropdown-item" href="<?= base_url('page.php?slug=aqar-reports') ?>">AQAR Reports</a></li>
            <li><a class="dropdown-item" href="<?= base_url('page.php?slug=dvv-clarifications') ?>">DVV Clarifications</a></li>
            <li><a class="dropdown-item" href="<?= base_url('page.php?slug=college-profile') ?>">College Profile</a></li>
            <li><a class="dropdown-item" href="<?= base_url('page.php?slug=extended-profile') ?>">Extended Profile</a></li>
            <li class="dropdown-submenu">
              <a class="dropdown-item" href="#">Criteria Wise Metrics</a>
              <ul class="dropdown-menu">
                <?php for ($i = 1; $i <= 7; $i++): ?>
                <li><a class="dropdown-item" href="<?= base_url('page.php?slug=criteria-' . $i) ?>">Criteria <?= $i ?></a></li>
                <?php endfor; ?>
              </ul>
            </li>
          </ul>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#">Infrastructure</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="<?= base_url('page.php?slug=building') ?>">Building</a></li>
            <li><a class="dropdown-item" href="<?= base_url('service.php?slug=hostel') ?>">Hostel</a></li>
            <li><a class="dropdown-item" href="<?= base_url('service.php?slug=computer-lab') ?>">IT Services</a></li>
          </ul>
        </li>

        <li class="nav-item"><a class="nav-link" href="<?= base_url('service.php?slug=central-library') ?>">Library</a></li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#">Student Corner</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="<?= base_url('page.php?slug=syllabus') ?>">Syllabus</a></li>
            <li><a class="dropdown-item" href="<?= base_url('page.php?slug=time-table') ?>">Time Table</a></li>
            <li><a class="dropdown-item" href="<?= base_url('page.php?slug=goi-scholarship') ?>">GOI Scholarship</a></li>
            <li><a class="dropdown-item" href="<?= base_url('page.php?slug=vishaka-committee') ?>">Vishaka Committee</a></li>
            <li><a class="dropdown-item" href="<?= base_url('page.php?slug=anti-ragging') ?>">Anti Ragging</a></li>
            <li><a class="dropdown-item" href="<?= base_url('page.php?slug=rti') ?>">R.T.I.</a></li>
            <li><a class="dropdown-item" href="<?= base_url('page.php?slug=student-achievement') ?>">Student Achievement</a></li>
            <li><a class="dropdown-item" href="<?= base_url('page.php?slug=alumni') ?>">Alumni</a></li>
            <li><a class="dropdown-item" href="<?= base_url('page.php?slug=student-feedback') ?>">Student Feedback</a></li>
            <li><a class="dropdown-item" href="<?= base_url('page.php?slug=magazine') ?>">Magazine</a></li>
          </ul>
        </li>

        <li class="nav-item"><a class="nav-link" href="<?= base_url('contact.php') ?>">Contact</a></li>
      </ul>
      <a href="<?= base_url('page.php?slug=admission') ?>" class="btn btn-admission ms-lg-3">Apply Now</a>
    </div>
  </div>
</nav>

<!-- NOTICE TICKER (site-wide, right under the header) -->
<div class="notice-strip">
  <div class="tag"><i class="fa-solid fa-bullhorn me-1"></i> Notices</div>
  <div class="notice-marquee">
    <ul>
      <?php if ($header_notices): foreach ($header_notices as $n): ?>
        <li><a href="<?= base_url('news-detail.php?slug=' . urlencode($n['slug'])) ?>"><?= h($n['title']) ?></a></li>
      <?php endforeach; else: ?>
        <li><a href="<?= base_url('notices.php') ?>">Admissions open for BA LLB, LLB, LLM and Diploma programmes 2026-27</a></li>
      <?php endif; ?>
    </ul>
  </div>
</div>

<?php if ($flash): ?>
<div class="container mt-3">
  <div class="alert alert-<?= $flash['type'] === 'error' ? 'danger' : h($flash['type']) ?> alert-dismissible fade show" role="alert">
    <?= h($flash['message']) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
</div>
<?php endif; ?>
