<?php
require_once __DIR__ . '/includes/functions.php';
$page_title = 'Register';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $course = trim($_POST['course_interest'] ?? '');

    if (!$name || !$email || !$password) {
        $error = 'Please fill all required fields.';
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email=?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = 'An account with this email already exists.';
        } else {
            $stmt = $pdo->prepare("INSERT INTO users (name,email,phone,password,course_interest) VALUES (?,?,?,?,?)");
            $stmt->execute([$name, $email, $phone, password_hash($password, PASSWORD_DEFAULT), $course]);
            set_flash('success', 'Registration successful! You can now log in.');
            redirect(base_url('login.php'));
        }
    }
}
$courses = $pdo->query("SELECT name FROM courses WHERE status=1 ORDER BY sort_order")->fetchAll();
include __DIR__ . '/includes/header.php';
?>
<div class="page-banner"><div class="container"><h1>Register</h1><div class="crumb"><a href="<?= base_url('index.php') ?>">Home</a> / Register</div></div></div>
<section class="section">
  <div class="container" style="max-width:560px">
    <div class="content-card">
      <?php if ($error): ?><div class="alert alert-danger"><?= h($error) ?></div><?php endif; ?>
      <form method="post" class="row g-3">
        <div class="col-12"><input required name="name" class="form-control" placeholder="Full Name"></div>
        <div class="col-12"><input required type="email" name="email" class="form-control" placeholder="Email Address"></div>
        <div class="col-12"><input name="phone" class="form-control" placeholder="Phone Number"></div>
        <div class="col-12">
          <select name="course_interest" class="form-select">
            <option value="">Interested Programme (optional)</option>
            <?php foreach ($courses as $c): ?><option><?= h($c['name']) ?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="col-12"><input required type="password" name="password" class="form-control" placeholder="Password"></div>
        <div class="col-12"><button class="btn btn-gold w-100">Create Account</button></div>
        <div class="col-12 text-center small">Already have an account? <a href="<?= base_url('login.php') ?>">Login here</a></div>
      </form>
    </div>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
