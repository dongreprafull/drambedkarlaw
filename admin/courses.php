<?php
$page_title = 'Courses';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/upload.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? null;
    $name = trim($_POST['name']);
    $slug = trim($_POST['slug']) ?: slugify($name);
    $duration = trim($_POST['duration']);
    $eligibility = trim($_POST['eligibility']);
    $seats = $_POST['seats'] ?: null;
    $fees = trim($_POST['fees']);
    $description = $_POST['description'];
    $sort_order = (int)($_POST['sort_order'] ?? 0);
    $status = isset($_POST['status']) ? 1 : 0;
    $image = handle_upload('image', 'courses');
    $syllabus = handle_upload('syllabus_file', 'courses');

    if ($id) {
        $sql = "UPDATE courses SET name=?,slug=?,duration=?,eligibility=?,seats=?,fees=?,description=?,sort_order=?,status=?";
        $params = [$name, $slug, $duration, $eligibility, $seats, $fees, $description, $sort_order, $status];
        if ($image) { $sql .= ",image=?"; $params[] = $image; }
        if ($syllabus) { $sql .= ",syllabus_file=?"; $params[] = $syllabus; }
        $sql .= " WHERE id=?"; $params[] = $id;
        $pdo->prepare($sql)->execute($params);
        set_flash('success', 'Course updated.');
    } else {
        $stmt = $pdo->prepare("INSERT INTO courses (name,slug,duration,eligibility,seats,fees,description,sort_order,status,image,syllabus_file) VALUES (?,?,?,?,?,?,?,?,?,?,?)");
        $stmt->execute([$name, $slug, $duration, $eligibility, $seats, $fees, $description, $sort_order, $status, $image, $syllabus]);
        set_flash('success', 'Course added.');
    }
    redirect(base_url('admin/courses.php'));
}
if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM courses WHERE id=?")->execute([$_GET['delete']]);
    set_flash('success', 'Course deleted.');
    redirect(base_url('admin/courses.php'));
}
$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM courses WHERE id=?");
    $stmt->execute([$_GET['edit']]);
    $edit = $stmt->fetch();
}
$items = $pdo->query("SELECT * FROM courses ORDER BY sort_order")->fetchAll();
?>
<div class="panel mb-3">
  <div class="panel-head"><strong><?= $edit ? 'Edit Course' : 'Add Course' ?></strong></div>
  <div class="panel-body">
    <form method="post" enctype="multipart/form-data" class="row g-3">
      <input type="hidden" name="id" value="<?= h($edit['id'] ?? '') ?>">
      <div class="col-md-5"><label class="form-label">Course Name</label><input required name="name" class="form-control" value="<?= h($edit['name'] ?? '') ?>"></div>
      <div class="col-md-3"><label class="form-label">Duration</label><input name="duration" class="form-control" placeholder="e.g. 3 Years" value="<?= h($edit['duration'] ?? '') ?>"></div>
      <div class="col-md-2"><label class="form-label">Seats</label><input type="number" name="seats" class="form-control" value="<?= h($edit['seats'] ?? '') ?>"></div>
      <div class="col-md-2"><label class="form-label">Sort Order</label><input type="number" name="sort_order" class="form-control" value="<?= h($edit['sort_order'] ?? 0) ?>"></div>
      <div class="col-md-6"><label class="form-label">Eligibility</label><input name="eligibility" class="form-control" value="<?= h($edit['eligibility'] ?? '') ?>"></div>
      <div class="col-md-6"><label class="form-label">Fees</label><input name="fees" class="form-control" value="<?= h($edit['fees'] ?? '') ?>"></div>
      <div class="col-12"><label class="form-label">Description</label><textarea name="description" rows="5" class="form-control"><?= h($edit['description'] ?? '') ?></textarea></div>
      <div class="col-md-6"><label class="form-label">Image</label><input type="file" name="image" class="form-control"></div>
      <div class="col-md-6"><label class="form-label">Syllabus File (PDF)</label><input type="file" name="syllabus_file" class="form-control"></div>
      <div class="col-12"><div class="form-check"><input type="checkbox" class="form-check-input" name="status" id="st" <?= (!$edit || $edit['status']) ? 'checked' : '' ?>><label class="form-check-label" for="st">Active</label></div></div>
      <div class="col-12">
        <button class="btn btn-purple px-4"><?= $edit ? 'Update' : 'Save' ?> Course</button>
        <?php if ($edit): ?><a href="<?= base_url('admin/courses.php') ?>" class="btn btn-outline-secondary">Cancel</a><?php endif; ?>
      </div>
    </form>
  </div>
</div>
<div class="panel">
  <div class="panel-head"><strong>All Courses (<?= count($items) ?>)</strong></div>
  <div class="panel-body p-0">
    <table class="admin-table">
      <tr><th>Image</th><th>Name</th><th>Duration</th><th>Fees</th><th>Status</th><th>Actions</th></tr>
      <?php foreach ($items as $c): ?>
        <tr>
          <td><?php if ($c['image']): ?><img class="thumb" src="<?= base_url('uploads/courses/' . h($c['image'])) ?>"><?php endif; ?></td>
          <td><?= h($c['name']) ?></td><td><?= h($c['duration']) ?></td><td><?= h($c['fees']) ?></td>
          <td><span class="badge badge-status-<?= $c['status'] ?>"><?= $c['status'] ? 'Active' : 'Inactive' ?></span></td>
          <td>
            <a href="<?= base_url('course-detail.php?slug=' . urlencode($c['slug'])) ?>" target="_blank" class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-eye"></i></a>
            <a href="?edit=<?= $c['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-pen"></i></a>
            <a href="?delete=<?= $c['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete?')"><i class="fa-solid fa-trash"></i></a>
          </td>
        </tr>
      <?php endforeach; ?>
    </table>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
