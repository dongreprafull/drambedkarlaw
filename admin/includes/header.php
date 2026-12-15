<?php
require_once __DIR__ . '/auth.php';
require_admin();
$admin = current_admin();
$settings = get_settings();
$flash = get_flash();
$current = basename($_SERVER['PHP_SELF']);

function nav_active($file) {
    global $current;
    return $current === $file ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= isset($page_title) ? h($page_title) . ' | ' : '' ?>Admin Panel</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= base_url('admin/assets/css/admin.css') ?>">
</head>
<body>

<aside class="admin-sidebar" id="adminSidebar">
  <div class="brand">
    <h5><i class="fa-solid fa-scale-balanced me-1"></i> <?= h($settings['site_name'] ?? 'Admin') ?></h5>
    <small>Control Panel</small>
  </div>
  <nav class="py-2">
    <a class="nav-link <?= nav_active('index.php') ?>" href="<?= base_url('admin/index.php') ?>"><i class="fa-solid fa-gauge"></i> Dashboard</a>

    <div class="nav-section">Access</div>
    <a class="nav-link <?= nav_active('admins.php') ?>" href="<?= base_url('admin/admins.php') ?>"><i class="fa-solid fa-user-shield"></i> Admin Manage</a>
    <a class="nav-link <?= nav_active('users.php') ?>" href="<?= base_url('admin/users.php') ?>"><i class="fa-solid fa-users"></i> Users Manage</a>
    <a class="nav-link <?= nav_active('newsletter.php') ?>" href="<?= base_url('admin/newsletter.php') ?>"><i class="fa-regular fa-envelope"></i> Newsletter Manage</a>

    <div class="nav-section">Content</div>
    <a class="nav-link <?= nav_active('pages.php') ?>" href="<?= base_url('admin/pages.php') ?>"><i class="fa-regular fa-file-lines"></i> Pages</a>
    <a class="nav-link <?= nav_active('news.php') ?>" href="<?= base_url('admin/news.php') ?>"><i class="fa-regular fa-newspaper"></i> Blogs / News</a>
    <a class="nav-link <?= nav_active('notices.php') ?>" href="<?= base_url('admin/notices.php') ?>"><i class="fa-solid fa-bullhorn"></i> Notices</a>
    <a class="nav-link <?= nav_active('events.php') ?>" href="<?= base_url('admin/events.php') ?>"><i class="fa-regular fa-calendar"></i> Events</a>

    <div class="nav-section">Academics</div>
    <a class="nav-link <?= nav_active('courses.php') ?>" href="<?= base_url('admin/courses.php') ?>"><i class="fa-solid fa-table-columns"></i> Courses</a>
    <a class="nav-link <?= nav_active('faculty.php') ?>" href="<?= base_url('admin/faculty.php') ?>"><i class="fa-solid fa-chalkboard-user"></i> Faculty</a>
    <a class="nav-link <?= nav_active('enquiries.php') ?>" href="<?= base_url('admin/enquiries.php') ?>"><i class="fa-solid fa-id-card"></i> Admission Enquiries</a>

    <div class="nav-section">Media</div>
    <a class="nav-link <?= nav_active('gallery.php') ?>" href="<?= base_url('admin/gallery.php') ?>"><i class="fa-regular fa-image"></i> Image Gallery</a>
    <a class="nav-link <?= nav_active('downloads.php') ?>" href="<?= base_url('admin/downloads.php') ?>"><i class="fa-solid fa-file-arrow-down"></i> Downloads</a>
    <a class="nav-link <?= nav_active('brand-logos.php') ?>" href="<?= base_url('admin/brand-logos.php') ?>"><i class="fa-regular fa-id-badge"></i> Brand Logos</a>

    <div class="nav-section">Other</div>
    <a class="nav-link <?= nav_active('services.php') ?>" href="<?= base_url('admin/services.php') ?>"><i class="fa-solid fa-building-columns"></i> Services</a>
    <a class="nav-link <?= nav_active('faqs.php') ?>" href="<?= base_url('admin/faqs.php') ?>"><i class="fa-solid fa-circle-question"></i> Faq</a>
    <a class="nav-link <?= nav_active('messages.php') ?>" href="<?= base_url('admin/messages.php') ?>"><i class="fa-regular fa-comment-dots"></i> Contact Messages</a>
    <a class="nav-link <?= nav_active('settings.php') ?>" href="<?= base_url('admin/settings.php') ?>"><i class="fa-solid fa-gear"></i> Settings</a>
    <a class="nav-link" href="<?= base_url('admin/logout.php') ?>"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
  </nav>
</aside>

<div class="admin-main">
  <div class="admin-topbar">
    <div>
      <button class="btn btn-sm btn-outline-secondary d-lg-none me-2" onclick="document.getElementById('adminSidebar').classList.toggle('show')"><i class="fa-solid fa-bars"></i></button>
      <strong><?= h($page_title ?? 'Dashboard') ?></strong>
      <div class="crumb"><a href="<?= base_url('admin/index.php') ?>">Home</a> / <?= h($page_title ?? 'Dashboard') ?></div>
    </div>
    <div class="d-flex align-items-center gap-3">
      <a href="<?= base_url('index.php') ?>" target="_blank" class="btn btn-sm btn-outline-secondary">View Site</a>
      <div class="admin-user">
        <i class="fa-regular fa-circle-user"></i> <?= h($admin['name'] ?? 'Admin') ?>
      </div>
    </div>
  </div>
  <div class="admin-content">
    <?php if ($flash): ?>
      <div class="alert alert-<?= $flash['type'] === 'error' ? 'danger' : h($flash['type']) ?> alert-dismissible fade show">
        <?= h($flash['message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>
