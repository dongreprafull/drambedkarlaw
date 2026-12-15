<?php
/**
 * Handle a single file upload from $_FILES[$field] and move it into
 * /uploads/$folder/. Returns the new filename, or null if no file uploaded.
 */
function handle_upload($field, $folder) {
    if (empty($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($_FILES[$field]['error'] !== UPLOAD_ERR_OK) {
        return null;
    }
    $ext = strtolower(pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'pdf', 'doc', 'docx', 'xls', 'xlsx'];
    if (!in_array($ext, $allowed, true)) {
        return null;
    }
    $filename = uniqid($folder . '_') . '.' . $ext;
    $destDir = __DIR__ . '/../../uploads/' . $folder . '/';
    if (!is_dir($destDir)) {
        mkdir($destDir, 0775, true);
    }
    move_uploaded_file($_FILES[$field]['tmp_name'], $destDir . $filename);
    return $filename;
}
