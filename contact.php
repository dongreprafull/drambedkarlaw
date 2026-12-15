<?php
require_once __DIR__ . '/includes/functions.php';
$page_title = 'Contact Us';
$settings = get_settings();

$submitted = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    if ($name && $email && $message) {
        $stmt = $pdo->prepare("INSERT INTO contact_messages (name,email,phone,subject,message) VALUES (?,?,?,?,?)");
        $stmt->execute([$name, $email, $phone, $subject, $message]);
        $submitted = true;
    }
}
include __DIR__ . '/includes/header.php';
?>
<div class="page-banner">
  <div class="container"><h1>Contact Us</h1><div class="crumb"><a href="<?= base_url('index.php') ?>">Home</a> / Contact</div></div>
</div>
<section class="section">
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-5">
        <h3>Get in touch</h3>
        <div class="divider-gold"></div>
        <ul class="list-unstyled">
          <li class="mb-3"><i class="fa-solid fa-location-dot me-2 text-warning"></i><?= h($settings['address'] ?? '') ?></li>
          <li class="mb-3"><i class="fa-solid fa-phone me-2 text-warning"></i><?= h($settings['phone'] ?? '') ?></li>
          <li class="mb-3"><i class="fa-solid fa-envelope me-2 text-warning"></i><?= h($settings['email'] ?? '') ?></li>
        </ul>
        <?php if (!empty($settings['map_embed'])): ?>
          <div class="map-embed mt-3"><?= $settings['map_embed'] ?></div>
        <?php endif; ?>
      </div>
      <div class="col-lg-7">
        <div class="content-card">
          <?php if ($submitted): ?>
            <div class="alert alert-success">Thank you for reaching out. We will get back to you soon.</div>
          <?php else: ?>
            <form method="post" class="row g-3">
              <div class="col-md-6"><input required name="name" class="form-control" placeholder="Your Name"></div>
              <div class="col-md-6"><input required type="email" name="email" class="form-control" placeholder="Your Email"></div>
              <div class="col-md-6"><input name="phone" class="form-control" placeholder="Phone"></div>
              <div class="col-md-6"><input name="subject" class="form-control" placeholder="Subject"></div>
              <div class="col-12"><textarea required name="message" rows="5" class="form-control" placeholder="Your Message"></textarea></div>
              <div class="col-12"><button class="btn btn-gold px-4">Send Message</button></div>
            </form>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
