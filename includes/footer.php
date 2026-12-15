<?php $settings = get_settings(); ?>
<!-- Newsletter strip -->
<section class="newsletter-strip">
  <div class="container d-flex flex-wrap align-items-center justify-content-between gap-3">
    <div>
      <h4 class="mb-1">Stay updated with the latest news &amp; notices</h4>
      <p class="mb-0 opacity-75">Subscribe to our newsletter — no spam, only important updates.</p>
    </div>
    <form action="<?= base_url('newsletter-subscribe.php') ?>" method="post" class="d-flex gap-2">
      <input type="email" name="email" class="form-control" placeholder="Your email address" required>
      <button type="submit" class="btn btn-light fw-semibold">Subscribe</button>
    </form>
  </div>
</section>

<footer class="site-footer">
  <div class="container py-5">
    <div class="row g-4">
      <div class="col-lg-4">
        <h5 class="footer-brand"><?= h($settings['site_name'] ?? '') ?></h5>
        <p class="opacity-75"><?= h($settings['tagline'] ?? '') ?></p>
        <ul class="list-unstyled small opacity-75">
          <li><i class="fa-solid fa-location-dot me-2"></i><?= h($settings['address'] ?? '') ?></li>
          <li><i class="fa-solid fa-phone me-2"></i><?= h($settings['phone'] ?? '') ?></li>
          <li><i class="fa-solid fa-envelope me-2"></i><?= h($settings['email'] ?? '') ?></li>
        </ul>
        <div class="social-icons">
          <?php if (!empty($settings['facebook'])): ?><a href="<?= h($settings['facebook']) ?>"><i class="fa-brands fa-facebook-f"></i></a><?php endif; ?>
          <?php if (!empty($settings['twitter'])): ?><a href="<?= h($settings['twitter']) ?>"><i class="fa-brands fa-twitter"></i></a><?php endif; ?>
          <?php if (!empty($settings['youtube'])): ?><a href="<?= h($settings['youtube']) ?>"><i class="fa-brands fa-youtube"></i></a><?php endif; ?>
          <?php if (!empty($settings['instagram'])): ?><a href="<?= h($settings['instagram']) ?>"><i class="fa-brands fa-instagram"></i></a><?php endif; ?>
          <?php if (!empty($settings['linkedin'])): ?><a href="<?= h($settings['linkedin']) ?>"><i class="fa-brands fa-linkedin-in"></i></a><?php endif; ?>
        </div>
      </div>
      <div class="col-lg-2 col-6">
        <h6 class="footer-heading">Quick Links</h6>
        <ul class="footer-links">
          <li><a href="<?= base_url('about.php') ?>">About Us</a></li>
          <li><a href="<?= base_url('courses.php') ?>">Courses</a></li>
          <li><a href="<?= base_url('faculty.php') ?>">Faculty</a></li>
          <li><a href="<?= base_url('page.php?slug=admission') ?>">Admission</a></li>
          <li><a href="<?= base_url('contact.php') ?>">Contact</a></li>
        </ul>
      </div>
      <div class="col-lg-3 col-6">
        <h6 class="footer-heading">Student Corner</h6>
        <ul class="footer-links">
          <li><a href="<?= base_url('page.php?slug=syllabus') ?>">Syllabus</a></li>
          <li><a href="<?= base_url('page.php?slug=time-table') ?>">Time Table</a></li>
          <li><a href="<?= base_url('page.php?slug=alumni') ?>">Alumni</a></li>
          <li><a href="<?= base_url('page.php?slug=rti') ?>">R.T.I.</a></li>
          <li><a href="<?= base_url('page.php?slug=anti-ragging') ?>">Anti Ragging</a></li>
        </ul>
      </div>
      <div class="col-lg-3">
        <h6 class="footer-heading">Find Us</h6>
        <div class="map-embed">
          <?= $settings['map_embed'] ?? '<p class="opacity-75 small">Map coming soon.</p>' ?>
        </div>
      </div>
    </div>
  </div>
  <div class="footer-bottom py-3">
    <div class="container d-flex flex-wrap justify-content-between">
      <span>&copy; <?= date('Y') ?> <?= h($settings['site_name'] ?? '') ?>. All Rights Reserved.</span>
      <span>Developed by <a href="https://praswebart.com" target="_blank" class="text-white text-decoration-underline">Praswebart</a></span>
    </div>
  </div>
</footer>

<a href="#" class="back-to-top"><i class="fa-solid fa-arrow-up"></i></a>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url('assets/js/main.js') ?>"></script>
</body>
</html>
