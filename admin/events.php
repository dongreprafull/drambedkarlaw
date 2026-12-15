<?php
$page_title = 'Events';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/upload.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? null;
    $title = trim($_POST['title']);
    $slug = trim($_POST['slug']) ?: slugify($title);
    $event_date = $_POST['event_date'];
    $location = trim($_POST['location']);
    $description = $_POST['description'];
    $status = isset($_POST['status']) ? 1 : 0;
    $image = handle_upload('image', 'news');

    if ($id) {
        $sql = "UPDATE events SET title=?,slug=?,event_date=?,location=?,description=?,status=?";
        $params = [$title, $slug, $event_date, $location, $description, $status];
        if ($image) { $sql .= ",image=?"; $params[] = $image; }
        $sql .= " WHERE id=?";
        $params[] = $id;
        $pdo->prepare($sql)->execute($params);
        set_flash('success', 'Event updated.');
    } else {
        $stmt = $pdo->prepare("INSERT INTO events (title,slug,event_date,location,description,image,status) VALUES (?,?,?,?,?,?,?)");
        $stmt->execute([$title, $slug, $event_date, $location, $description, $image, $status]);
        set_flash('success', 'Event created.');
    }
    redirect(base_url('admin/events.php'));
}
if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM events WHERE id=?")->execute([$_GET['delete']]);
    set_flash('success', 'Event deleted.');
    redirect(base_url('admin/events.php'));
}
$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM events WHERE id=?");
    $stmt->execute([$_GET['edit']]);
    $edit = $stmt->fetch();
}
$items = $pdo->query("SELECT * FROM events ORDER BY event_date DESC")->fetchAll();
?>
<div class="panel mb-3">
  <div class="panel-head"><strong><?= $edit ? 'Edit Event' : 'Add Event' ?></strong></div>
  <div class="panel-body">
    <form method="post" enctype="multipart/form-data" class="row g-3">
      <input type="hidden" name="id" value="<?= h($edit['id'] ?? '') ?>">
      <div class="col-md-6"><label class="form-label">Title</label><input required name="title" class="form-control" value="<?= h($edit['title'] ?? '') ?>"></div>
      <div class="col-md-3"><label class="form-label">Date</label><input type="date" required name="event_date" class="form-control" value="<?= h($edit['event_date'] ?? '') ?>"></div>
      <div class="col-md-3"><label class="form-label">Location</label><input name="location" class="form-control" value="<?= h($edit['location'] ?? '') ?>"></div>
      <div class="col-12"><label class="form-label">Description</label><textarea name="description" rows="5" class="form-control"><?= h($edit['description'] ?? '') ?></textarea></div>
      <div class="col-md-6"><label class="form-label">Image</label><input type="file" name="image" class="form-control"></div>
      <div class="col-md-6 d-flex align-items-end"><div class="form-check"><input type="checkbox" class="form-check-input" name="status" id="st" <?= (!$edit || $edit['status']) ? 'checked' : '' ?>><label class="form-check-label" for="st">Published</label></div></div>
      <div class="col-12">
        <button class="btn btn-purple px-4"><?= $edit ? 'Update' : 'Save' ?> Event</button>
        <?php if ($edit): ?><a href="<?= base_url('admin/events.php') ?>" class="btn btn-outline-secondary">Cancel</a><?php endif; ?>
      </div>
    </form>
  </div>
</div>
<div class="panel">
  <div class="panel-head"><strong>All Events (<?= count($items) ?>)</strong></div>
  <div class="panel-body p-0">
    <table class="admin-table">
      <tr><th>Title</th><th>Date</th><th>Location</th><th>Status</th><th>Actions</th></tr>
      <?php foreach ($items as $e): ?>
        <tr>
          <td><?= h($e['title']) ?></td><td><?= h(format_date($e['event_date'])) ?></td><td><?= h($e['location']) ?></td>
          <td><span class="badge badge-status-<?= $e['status'] ?>"><?= $e['status'] ? 'Published' : 'Draft' ?></span></td>
          <td>
            <a href="?edit=<?= $e['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-pen"></i></a>
            <a href="?delete=<?= $e['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete?')"><i class="fa-solid fa-trash"></i></a>
          </td>
        </tr>
      <?php endforeach; ?>
    </table>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
