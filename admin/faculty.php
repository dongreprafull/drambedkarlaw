<?php
$page_title = 'Faculty';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/upload.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? null;
    $name = trim($_POST['name']);
    $designation = trim($_POST['designation']);
    $department = trim($_POST['department']);
    $qualification = trim($_POST['qualification']);
    $email = trim($_POST['email']);
    $bio = trim($_POST['bio']);
    $category = $_POST['category'];
    $sort_order = (int)($_POST['sort_order'] ?? 0);
    $status = isset($_POST['status']) ? 1 : 0;
    $photo = handle_upload('photo', 'faculty');

    if ($id) {
        $sql = "UPDATE faculty SET name=?,designation=?,department=?,qualification=?,email=?,bio=?,category=?,sort_order=?,status=?";
        $params = [$name, $designation, $department, $qualification, $email, $bio, $category, $sort_order, $status];
        if ($photo) { $sql .= ",photo=?"; $params[] = $photo; }
        $sql .= " WHERE id=?"; $params[] = $id;
        $pdo->prepare($sql)->execute($params);
        set_flash('success', 'Faculty member updated.');
    } else {
        $stmt = $pdo->prepare("INSERT INTO faculty (name,designation,department,qualification,email,bio,category,sort_order,status,photo) VALUES (?,?,?,?,?,?,?,?,?,?)");
        $stmt->execute([$name, $designation, $department, $qualification, $email, $bio, $category, $sort_order, $status, $photo]);
        set_flash('success', 'Faculty member added.');
    }
    redirect(base_url('admin/faculty.php'));
}
if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM faculty WHERE id=?")->execute([$_GET['delete']]);
    set_flash('success', 'Faculty member deleted.');
    redirect(base_url('admin/faculty.php'));
}
$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM faculty WHERE id=?");
    $stmt->execute([$_GET['edit']]);
    $edit = $stmt->fetch();
}
$items = $pdo->query("SELECT * FROM faculty ORDER BY category, sort_order")->fetchAll();
?>
<div class="panel mb-3">
  <div class="panel-head"><strong><?= $edit ? 'Edit Faculty' : 'Add Faculty' ?></strong></div>
  <div class="panel-body">
    <form method="post" enctype="multipart/form-data" class="row g-3">
      <input type="hidden" name="id" value="<?= h($edit['id'] ?? '') ?>">
      <div class="col-md-4"><label class="form-label">Name</label><input required name="name" class="form-control" value="<?= h($edit['name'] ?? '') ?>"></div>
      <div class="col-md-4"><label class="form-label">Designation</label><input name="designation" class="form-control" value="<?= h($edit['designation'] ?? '') ?>"></div>
      <div class="col-md-4"><label class="form-label">Department</label><input name="department" class="form-control" value="<?= h($edit['department'] ?? '') ?>"></div>
      <div class="col-md-6"><label class="form-label">Qualification</label><input name="qualification" class="form-control" value="<?= h($edit['qualification'] ?? '') ?>"></div>
      <div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="<?= h($edit['email'] ?? '') ?>"></div>
      <div class="col-12"><label class="form-label">Short Bio</label><textarea name="bio" rows="3" class="form-control"><?= h($edit['bio'] ?? '') ?></textarea></div>
      <div class="col-md-4">
        <label class="form-label">Category</label>
        <select name="category" class="form-select">
          <?php foreach (['management'=>'Management','teaching'=>'Teaching Staff','library'=>'Library Staff','admin'=>'Administrative Staff'] as $k=>$v): ?>
            <option value="<?= $k ?>" <?= ($edit['category'] ?? '') === $k ? 'selected' : '' ?>><?= $v ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-4"><label class="form-label">Sort Order</label><input type="number" name="sort_order" class="form-control" value="<?= h($edit['sort_order'] ?? 0) ?>"></div>
      <div class="col-md-4"><label class="form-label">Photo</label><input type="file" name="photo" class="form-control"></div>
      <div class="col-12"><div class="form-check"><input type="checkbox" class="form-check-input" name="status" id="st" <?= (!$edit || $edit['status']) ? 'checked' : '' ?>><label class="form-check-label" for="st">Active</label></div></div>
      <div class="col-12">
        <button class="btn btn-purple px-4"><?= $edit ? 'Update' : 'Save' ?></button>
        <?php if ($edit): ?><a href="<?= base_url('admin/faculty.php') ?>" class="btn btn-outline-secondary">Cancel</a><?php endif; ?>
      </div>
    </form>
  </div>
</div>
<div class="panel">
  <div class="panel-head"><strong>All Faculty (<?= count($items) ?>)</strong></div>
  <div class="panel-body p-0">
    <table class="admin-table">
      <tr><th>Photo</th><th>Name</th><th>Designation</th><th>Category</th><th>Status</th><th>Actions</th></tr>
      <?php foreach ($items as $f): ?>
        <tr>
          <td><?php if ($f['photo']): ?><img class="thumb" src="<?= base_url('uploads/faculty/' . h($f['photo'])) ?>"><?php endif; ?></td>
          <td><?= h($f['name']) ?></td><td><?= h($f['designation']) ?></td><td><?= h(ucfirst($f['category'])) ?></td>
          <td><span class="badge badge-status-<?= $f['status'] ?>"><?= $f['status'] ? 'Active' : 'Inactive' ?></span></td>
          <td>
            <a href="?edit=<?= $f['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-pen"></i></a>
            <a href="?delete=<?= $f['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete?')"><i class="fa-solid fa-trash"></i></a>
          </td>
        </tr>
      <?php endforeach; ?>
    </table>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
