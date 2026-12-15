<?php
require_once __DIR__ . '/includes/functions.php';
if (session_status() === PHP_SESSION_NONE) session_start();
$page_title = 'Login';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email=? AND status=1");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        redirect(base_url('index.php'));
    } else {
        $error = 'Invalid email or password.';
    }
}
include __DIR__ . '/includes/header.php';
?>
<div class="page-banner"><div class="container"><h1>Login</h1><div class="crumb"><a href="<?= base_url('index.php') ?>">Home</a> / Login</div></div></div>
<section class="section">
  <div class="container" style="max-width:480px">
    <div class="content-card">
      <?php if ($error): ?><div class="alert alert-danger"><?= h($error) ?></div><?php endif; ?>
      <form method="post" class="row g-3">
        <div class="col-12"><input required type="email" name="email" class="form-control" placeholder="Email Address"></div>
        <div class="col-12"><input required type="password" name="password" class="form-control" placeholder="Password"></div>
        <div class="col-12"><button class="btn btn-gold w-100">Login</button></div>
        <div class="col-12 text-center small">New here? <a href="<?= base_url('register.php') ?>">Create an account</a></div>
      </form>
    </div>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
