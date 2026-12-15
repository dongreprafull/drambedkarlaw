<?php
/**
 * Generic forced-download handler for uploaded files.
 * Usage: download.php?type=pages&file=xxxx.pdf
 * Forces a browser download (Content-Disposition: attachment) instead of
 * opening the file inline, regardless of file type (PDF, DOC, XLS, etc).
 */
require_once __DIR__ . '/includes/functions.php';

$type = $_GET['type'] ?? '';
$file = $_GET['file'] ?? '';

$allowed_types = ['pages', 'downloads', 'courses', 'gallery', 'news', 'faculty'];

if (!in_array($type, $allowed_types, true) || $file === '') {
    http_response_code(404);
    exit('File not found.');
}

// Prevent path traversal — only the bare filename is allowed.
$file = basename($file);
$path = __DIR__ . '/uploads/' . $type . '/' . $file;

if (!is_file($path)) {
    http_response_code(404);
    exit('File not found.');
}

$mime = match (strtolower(pathinfo($file, PATHINFO_EXTENSION))) {
    'pdf'  => 'application/pdf',
    'doc'  => 'application/msword',
    'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
    'xls'  => 'application/vnd.ms-excel',
    'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
    default => 'application/octet-stream',
};

header('Content-Description: File Transfer');
header('Content-Type: ' . $mime);
header('Content-Disposition: attachment; filename="' . $file . '"');
header('Content-Transfer-Encoding: binary');
header('Expires: 0');
header('Cache-Control: must-revalidate');
header('Pragma: public');
header('Content-Length: ' . filesize($path));
header('X-Content-Type-Options: nosniff');

readfile($path);
exit;
