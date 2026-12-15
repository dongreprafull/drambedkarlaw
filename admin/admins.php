<?php
$page_title = 'Admin Manage';
require_once __DIR__ . '/includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? null;
    $name = trim($_POST['name']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $role = $_POST['role'];
    $password = $_POST['password'] ?? '';
    $status = isset($_POST['status']) ? 1 : 0;

    if ($id) {
        if ($password) {
            $pdo->prepare("UPDATE admins SET name=?,username=?,email=?,role=?,status=?,password=? WHERE id=?")
                ->execute([$name, $username, $email, $role, $status, password_hash($password, PASSWORD_DEFAULT), $id]);
        } else {
            $pdo->prepare("UPDATE admins SET name=?,username=?,email=?,role=?,status=? WHERE id=?")
                ->execute([$name, $username, $email, $role, $status, $id]);
        }
        set_flash('success', 'Admin updated.');
    } else {
        $pdo->prepare("INSERT INTO admins (name,username,email,role,status,password) VALUES (?,?,?,?,?,?)")
            ->execute([$name, $username, $email, $role, $status, password_hash($password ?: 'Admin@123', PASSWORD_DEFAULT)]);
        set_flash('success', 'Admin created.');
    }
    redirect(base_url('admin/admins.php'));
}
if (isset($_GET['delete']) && $_GET['delete'] != $_SESSION['admin_id']) {
    $pdo->prepare("DELETE FROM admins WHERE id=?")->execute([$_GET['delete']]);
    set_flash('success', 'Admin removed.');
    redirect(base_url('admin/admins.php'));
}
$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM admins WHERE id=?");
    $stmt->execute([$_GET['edit']]);
    $edit = $stmt->fetch();
}
$items = $pdo->query("SELECT * FROM admins ORDER BY id")->fetchAll();
?>
<div class="panel mb-3">
  <div class="panel-head"><strong><?= $edit ? 'Edit Admin' : 'Add Admin' ?></strong></div>
  <div class="panel-body">
    <form method="post" class="row g-3">
      <input type="hidden" name="id" value="<?= h($edit['id'] ?? '') ?>">
      <div class="col-md-4"><label class="form-label">Name</label><input required name="name" class="form-control" value="<?= h($edit['name'] ?? '') ?>"></div>
      <div class="col-md-4"><label class="form-label">Username</label><input required name="username" class="form-control" value="<?= h($edit['username'] ?? '') ?>"></div>
      <div class="col-md-4"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="<?= h($edit['email'] ?? '') ?>"></div>
      <div class="col-md-4">
        <label class="form-label">Role</label>
        <select name="role" class="form-select">
          <?php foreach (['super_admin'=>'Super Admin','admin'=>'Admin','editor'=>'Editor'] as $k=>$v): ?>
            <option value="<?= $k ?>" <?= ($edit['role'] ?? 'admin') === $k ? 'selected' : '' ?>><?= $v ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-4"><label class="form-label">Password <?= $edit ? '(leave blank to keep unchanged)' : '' ?></label><input type="password" name="password" class="form-control"></div>
      <div class="col-md-4 d-flex align-items-end"><div class="form-check"><input type="checkbox" class="form-check-input" name="status" id="st" <?= (!$edit || $edit['status']) ? 'checked' : '' ?>><label class="form-check-label" for="st">Active</label></div></div>
      <div class="col-12">
        <button class="btn btn-purple px-4"><?= $edit ? 'Update' : 'Create' ?> Admin</button>
        <?php if ($edit): ?><a href="<?= base_url('admin/admins.php') ?>" class="btn btn-outline-secondary">Cancel</a><?php endif; ?>
      </div>
    </form>
  </div>
</div>
<div class="panel">
  <div class="panel-head"><strong>All Admins (<?= count($items) ?>)</strong></div>
  <div class="panel-body p-0">
    <table class="admin-table">
      <tr><th>Name</th><th>Username</th><th>Role</th><th>Status</th><th>Actions</th></tr>
      <?php foreach ($items as $a): ?>
        <tr>
          <td><?= h($a['name']) ?></td><td><?= h($a['username']) ?></td><td><?= h(ucfirst(str_replace('_',' ',$a['role']))) ?></td>
          <td><span class="badge badge-status-<?= $a['status'] ?>"><?= $a['status'] ? 'Active' : 'Inactive' ?></span></td>
          <td>
            <a href="?edit=<?= $a['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-pen"></i></a>
            <?php if ($a['id'] != $_SESSION['admin_id']): ?>
              <a href="?delete=<?= $a['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this admin?')"><i class="fa-solid fa-trash"></i></a>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </table>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
