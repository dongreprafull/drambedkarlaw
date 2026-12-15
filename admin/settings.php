<?php
$page_title = 'Settings';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/upload.php';

$settings = get_settings();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fields = ['site_name','tagline','address','phone','email','facebook','twitter','youtube','instagram','linkedin','map_embed'];
    $values = array_map(fn($f) => trim($_POST[$f] ?? ''), $fields);
    $stats = [(int)($_POST['stat_students'] ?? 0), (int)($_POST['stat_faculty'] ?? 0), (int)($_POST['stat_years'] ?? 0), (int)($_POST['stat_courses'] ?? 0)];
    $logo = handle_upload('logo', 'pages');
    $favicon = handle_upload('favicon', 'pages');

    $sql = "UPDATE settings SET " . implode(',', array_map(fn($f) => "$f=?", $fields)) . ",stat_students=?,stat_faculty=?,stat_years=?,stat_courses=?";
    $params = array_merge($values, $stats);
    if ($logo) { $sql .= ",logo=?"; $params[] = $logo; }
    if ($favicon) { $sql .= ",favicon=?"; $params[] = $favicon; }
    $sql .= " WHERE id=?"; $params[] = $settings['id'];
    $pdo->prepare($sql)->execute($params);
    set_flash('success', 'Settings updated.');
    redirect(base_url('admin/settings.php'));
}
?>
<div class="panel">
  <div class="panel-head"><strong>Site Settings</strong></div>
  <div class="panel-body">
    <form method="post" enctype="multipart/form-data" class="row g-3">
      <div class="col-md-6"><label class="form-label">Site Name</label><input name="site_name" class="form-control" value="<?= h($settings['site_name'] ?? '') ?>"></div>
      <div class="col-md-6"><label class="form-label">Tagline</label><input name="tagline" class="form-control" value="<?= h($settings['tagline'] ?? '') ?>"></div>
      <div class="col-md-6"><label class="form-label">Logo</label><input type="file" name="logo" class="form-control"></div>
      <div class="col-md-6"><label class="form-label">Favicon</label><input type="file" name="favicon" class="form-control"></div>
      <div class="col-12"><label class="form-label">Address</label><input name="address" class="form-control" value="<?= h($settings['address'] ?? '') ?>"></div>
      <div class="col-md-6"><label class="form-label">Phone</label><input name="phone" class="form-control" value="<?= h($settings['phone'] ?? '') ?>"></div>
      <div class="col-md-6"><label class="form-label">Email</label><input name="email" class="form-control" value="<?= h($settings['email'] ?? '') ?>"></div>
      <div class="col-md-3"><label class="form-label">Facebook URL</label><input name="facebook" class="form-control" value="<?= h($settings['facebook'] ?? '') ?>"></div>
      <div class="col-md-3"><label class="form-label">Twitter URL</label><input name="twitter" class="form-control" value="<?= h($settings['twitter'] ?? '') ?>"></div>
      <div class="col-md-3"><label class="form-label">YouTube URL</label><input name="youtube" class="form-control" value="<?= h($settings['youtube'] ?? '') ?>"></div>
      <div class="col-md-3"><label class="form-label">Instagram URL</label><input name="instagram" class="form-control" value="<?= h($settings['instagram'] ?? '') ?>"></div>
      <div class="col-md-3"><label class="form-label">LinkedIn URL</label><input name="linkedin" class="form-control" value="<?= h($settings['linkedin'] ?? '') ?>"></div>
      <div class="col-12"><label class="form-label">Google Map Embed Code</label><textarea name="map_embed" rows="3" class="form-control"><?= h($settings['map_embed'] ?? '') ?></textarea></div>

      <div class="col-12"><hr><h6>Homepage Counters</h6></div>
      <div class="col-md-3"><label class="form-label">Students</label><input type="number" name="stat_students" class="form-control" value="<?= h($settings['stat_students'] ?? 0) ?>"></div>
      <div class="col-md-3"><label class="form-label">Faculty</label><input type="number" name="stat_faculty" class="form-control" value="<?= h($settings['stat_faculty'] ?? 0) ?>"></div>
      <div class="col-md-3"><label class="form-label">Years of Legacy</label><input type="number" name="stat_years" class="form-control" value="<?= h($settings['stat_years'] ?? 0) ?>"></div>
      <div class="col-md-3"><label class="form-label">Programmes</label><input type="number" name="stat_courses" class="form-control" value="<?= h($settings['stat_courses'] ?? 0) ?>"></div>

      <div class="col-12"><button class="btn btn-purple px-4">Save Settings</button></div>
    </form>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
