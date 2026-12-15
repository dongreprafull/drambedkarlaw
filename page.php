<?php
require_once __DIR__ . '/includes/functions.php';

$slug = $_GET['slug'] ?? '';
$stmt = $pdo->prepare("SELECT * FROM pages WHERE slug=? AND status=1 LIMIT 1");
$stmt->execute([$slug]);
$page = $stmt->fetch();

if (!$page) {
    http_response_code(404);
    $page_title = 'Page not found';
    include __DIR__ . '/includes/header.php';
    echo '<div class="container section"><h2>Page not found</h2><p>The page you are looking for does not exist.</p></div>';
    include __DIR__ . '/includes/footer.php';
    exit;
}

$page_title = $page['title'];
$downloads = [];
if ($slug === 'downloads' || $slug === 'syllabus') {
    $downloads = $pdo->query("SELECT * FROM downloads WHERE status=1 ORDER BY uploaded_at DESC")->fetchAll();
}
$courses = [];
if ($slug === 'admission') {
    $courses = $pdo->query("SELECT * FROM courses WHERE status=1 ORDER BY sort_order")->fetchAll();
}

$submitted = false;
if ($slug === 'admission' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $course_id = $_POST['course_id'] ?? null;
    $message = trim($_POST['message'] ?? '');
    if ($name && $phone) {
        $stmt = $pdo->prepare("INSERT INTO admission_enquiries (name,email,phone,course_id,message) VALUES (?,?,?,?,?)");
        $stmt->execute([$name, $email, $phone, $course_id ?: null, $message]);
        $submitted = true;
    }
}

include __DIR__ . '/includes/header.php';
?>
<div class="page-banner">
  <div class="container">
    <h1><?= h($page['title']) ?></h1>
    <div class="crumb"><a href="<?= base_url('index.php') ?>">Home</a> / <?= h($page['menu_group'] ?: 'Page') ?> / <?= h($page['title']) ?></div>
  </div>
</div>

<section class="section">
  <div class="container">
    <div class="row g-4 g-lg-5 align-items-start mb-4">
      <?php if ($page['banner_image']): ?>
      <div class="col-lg-4">
        <img src="<?= base_url('uploads/pages/' . h($page['banner_image'])) ?>" class="w-100 people-photo" alt="<?= h($page['title']) ?>">
      </div>
      <?php endif; ?>
      <div class="<?= $page['banner_image'] ? 'col-lg-8' : 'col-12' ?>">
        <h2 class="mb-3"><?= h($page['title']) ?></h2>
        <div class="content-card content-card-accent">
          <?= $page['content'] ?>
          <?php if (!empty($page['pdf_file'])): ?>
            <div class="mt-3">
              <a href="<?= base_url('download.php?type=pages&file=' . urlencode($page['pdf_file'])) ?>" class="btn btn-gold px-4">
                <i class="fa-solid fa-file-arrow-down me-2"></i>Download PDF
              </a>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <?php if ($slug === 'admission'): ?>
      <div class="content-card">
        <h3 class="mb-3">Admission Enquiry Form</h3>
        <?php if ($submitted): ?>
          <div class="alert alert-success">Thank you! Your enquiry has been received. Our admission team will contact you shortly.</div>
        <?php else: ?>
          <form method="post" class="row g-3">
            <div class="col-md-6"><input required name="name" class="form-control" placeholder="Full Name"></div>
            <div class="col-md-6"><input required name="phone" class="form-control" placeholder="Phone Number"></div>
            <div class="col-md-6"><input type="email" name="email" class="form-control" placeholder="Email Address"></div>
            <div class="col-md-6">
              <select name="course_id" class="form-select">
                <option value="">Select Programme</option>
                <?php foreach ($courses as $c): ?>
                  <option value="<?= $c['id'] ?>"><?= h($c['name']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-12"><textarea name="message" class="form-control" rows="3" placeholder="Message (optional)"></textarea></div>
            <div class="col-12"><button class="btn btn-gold px-4">Submit Enquiry</button></div>
          </form>
        <?php endif; ?>
      </div>
    <?php endif; ?>

    <?php if ($downloads): ?>
      <div class="content-card mt-4">
        <h3 class="mb-3">Downloads</h3>
        <table class="simple">
          <tr><th>Title</th><th>Category</th><th>Date</th><th></th></tr>
          <?php foreach ($downloads as $d): ?>
          <tr>
            <td><?= h($d['title']) ?></td>
            <td><?= h($d['category']) ?></td>
            <td><?= h(format_date($d['uploaded_at'])) ?></td>
            <td><a href="<?= base_url('download.php?type=downloads&file=' . urlencode($d['file'])) ?>" class="btn btn-sm btn-outline-navy">Download</a></td>
          </tr>
          <?php endforeach; ?>
        </table>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
