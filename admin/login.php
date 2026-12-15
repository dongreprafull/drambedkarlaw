<?php
require_once __DIR__ . '/includes/auth.php';
$error = '';
if (admin_logged_in()) redirect(base_url('admin/index.php'));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare("SELECT * FROM admins WHERE username=? AND status=1");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();
    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_name'] = $admin['name'];
        redirect(base_url('admin/index.php'));
    } else {
        $error = 'Invalid username or password.';
    }
}
$settings = get_settings();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login - <?= h($settings['site_name'] ?? '') ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<style>
  body{font-family:'Poppins',sans-serif;background:#0B1B33;min-height:100vh;display:flex;align-items:center;}
  .login-card{background:#fff;max-width:400px;margin:auto;padding:2.5rem;border-top:4px solid #C9972F;}
  .login-card h3{color:#122A4D;font-weight:700;}
  .btn-login{background:#122A4D;color:#fff;font-weight:600;}
  .btn-login:hover{background:#C9972F;color:#122A4D;}
</style>
</head>
<body>
  <div class="login-card shadow">
    <div class="text-center mb-3">
      <i class="fa-solid fa-scale-balanced fa-2x" style="color:#C9972F"></i>
      <h3 class="mt-2 mb-0">Admin Login</h3>
      <p class="text-muted small">Hello there, sign in and start managing your website.</p>
    </div>
    <?php if ($error): ?><div class="alert alert-danger"><?= h($error) ?></div><?php endif; ?>
    <form method="post">
      <div class="mb-3"><input name="username" class="form-control" placeholder="Username" required autofocus></div>
      <div class="mb-3"><input type="password" name="password" class="form-control" placeholder="Password" required></div>
      <div class="form-check mb-3"><input type="checkbox" class="form-check-input" name="remember" id="rem"><label class="form-check-label" for="rem">Remember Me</label></div>
      <button class="btn btn-login w-100 py-2">Login</button>
    </form>
  </div>
</body>
</html>
