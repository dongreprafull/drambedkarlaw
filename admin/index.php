<?php
$page_title = 'Dashboard';
require_once __DIR__ . '/includes/header.php';

$counts = [
    'admins'    => $pdo->query("SELECT COUNT(*) c FROM admins")->fetch()['c'],
    'users'     => $pdo->query("SELECT COUNT(*) c FROM users")->fetch()['c'],
    'news'      => $pdo->query("SELECT COUNT(*) c FROM news WHERE type='news'")->fetch()['c'],
    'notices'   => $pdo->query("SELECT COUNT(*) c FROM news WHERE type='notice'")->fetch()['c'],
    'events'    => $pdo->query("SELECT COUNT(*) c FROM events")->fetch()['c'],
    'courses'   => $pdo->query("SELECT COUNT(*) c FROM courses")->fetch()['c'],
    'faculty'   => $pdo->query("SELECT COUNT(*) c FROM faculty")->fetch()['c'],
    'gallery'   => $pdo->query("SELECT COUNT(*) c FROM gallery")->fetch()['c'],
    'pages'     => $pdo->query("SELECT COUNT(*) c FROM pages")->fetch()['c'],
    'newsletter'=> $pdo->query("SELECT COUNT(*) c FROM newsletter")->fetch()['c'],
    'messages'  => $pdo->query("SELECT COUNT(*) c FROM contact_messages WHERE is_read=0")->fetch()['c'],
    'enquiries' => $pdo->query("SELECT COUNT(*) c FROM admission_enquiries WHERE status='new'")->fetch()['c'],
];

$recent_messages  = $pdo->query("SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT 5")->fetchAll();
$recent_enquiries = $pdo->query("SELECT ae.*, c.name AS course_name FROM admission_enquiries ae LEFT JOIN courses c ON c.id=ae.course_id ORDER BY ae.created_at DESC LIMIT 5")->fetchAll();
?>

<div class="row g-3">
  <div class="col-xl-3 col-md-6"><div class="stat-card"><div class="ic"><i class="fa-solid fa-user-shield"></i></div><div><div class="num"><?= $counts['admins'] ?></div><div class="lbl">Total Admin</div></div></div></div>
  <div class="col-xl-3 col-md-6"><div class="stat-card"><div class="ic"><i class="fa-solid fa-users"></i></div><div><div class="num"><?= $counts['users'] ?></div><div class="lbl">Registered Users</div></div></div></div>
  <div class="col-xl-3 col-md-6"><div class="stat-card"><div class="ic"><i class="fa-regular fa-newspaper"></i></div><div><div class="num"><?= $counts['news'] ?></div><div class="lbl">Total News</div></div></div></div>
  <div class="col-xl-3 col-md-6"><div class="stat-card"><div class="ic"><i class="fa-solid fa-bullhorn"></i></div><div><div class="num"><?= $counts['notices'] ?></div><div class="lbl">Total Notices</div></div></div></div>

  <div class="col-xl-3 col-md-6"><div class="stat-card"><div class="ic"><i class="fa-regular fa-calendar"></i></div><div><div class="num"><?= $counts['events'] ?></div><div class="lbl">Total Events</div></div></div></div>
  <div class="col-xl-3 col-md-6"><div class="stat-card"><div class="ic"><i class="fa-solid fa-table-columns"></i></div><div><div class="num"><?= $counts['courses'] ?></div><div class="lbl">Total Courses</div></div></div></div>
  <div class="col-xl-3 col-md-6"><div class="stat-card"><div class="ic"><i class="fa-solid fa-chalkboard-user"></i></div><div><div class="num"><?= $counts['faculty'] ?></div><div class="lbl">Faculty Members</div></div></div></div>
  <div class="col-xl-3 col-md-6"><div class="stat-card"><div class="ic"><i class="fa-regular fa-image"></i></div><div><div class="num"><?= $counts['gallery'] ?></div><div class="lbl">Gallery Images</div></div></div></div>

  <div class="col-xl-3 col-md-6"><div class="stat-card"><div class="ic"><i class="fa-regular fa-file-lines"></i></div><div><div class="num"><?= $counts['pages'] ?></div><div class="lbl">CMS Pages</div></div></div></div>
  <div class="col-xl-3 col-md-6"><div class="stat-card"><div class="ic"><i class="fa-regular fa-envelope"></i></div><div><div class="num"><?= $counts['newsletter'] ?></div><div class="lbl">Newsletter Subscribers</div></div></div></div>
  <div class="col-xl-3 col-md-6"><div class="stat-card"><div class="ic"><i class="fa-regular fa-comment-dots"></i></div><div><div class="num"><?= $counts['messages'] ?></div><div class="lbl">Unread Messages</div></div></div></div>
  <div class="col-xl-3 col-md-6"><div class="stat-card"><div class="ic"><i class="fa-solid fa-id-card"></i></div><div><div class="num"><?= $counts['enquiries'] ?></div><div class="lbl">New Admission Enquiries</div></div></div></div>
</div>

<div class="row g-3 mt-1">
  <div class="col-lg-6">
    <div class="panel">
      <div class="panel-head"><strong>Recent Contact Messages</strong><a href="<?= base_url('admin/messages.php') ?>" class="small">View all</a></div>
      <div class="panel-body p-0">
        <table class="admin-table">
          <tr><th>Name</th><th>Subject</th><th>Date</th></tr>
          <?php foreach ($recent_messages as $m): ?>
            <tr><td><?= h($m['name']) ?></td><td><?= h($m['subject']) ?></td><td><?= h(format_date($m['created_at'])) ?></td></tr>
          <?php endforeach; ?>
          <?php if (!$recent_messages): ?><tr><td colspan="3" class="text-muted text-center py-3">No messages yet.</td></tr><?php endif; ?>
        </table>
      </div>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="panel">
      <div class="panel-head"><strong>Recent Admission Enquiries</strong><a href="<?= base_url('admin/enquiries.php') ?>" class="small">View all</a></div>
      <div class="panel-body p-0">
        <table class="admin-table">
          <tr><th>Name</th><th>Course</th><th>Phone</th></tr>
          <?php foreach ($recent_enquiries as $e): ?>
            <tr><td><?= h($e['name']) ?></td><td><?= h($e['course_name']) ?></td><td><?= h($e['phone']) ?></td></tr>
          <?php endforeach; ?>
          <?php if (!$recent_enquiries): ?><tr><td colspan="3" class="text-muted text-center py-3">No enquiries yet.</td></tr><?php endif; ?>
        </table>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
