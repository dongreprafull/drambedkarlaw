<?php
require_once __DIR__ . '/../config/db.php';

/** Escape output for HTML */
function h($str) {
    return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}

/** Fetch the single settings row (cached per-request) */
function get_settings() {
    static $settings = null;
    if ($settings === null) {
        global $pdo;
        $stmt = $pdo->query('SELECT * FROM settings LIMIT 1');
        $settings = $stmt->fetch() ?: [];
    }
    return $settings;
}

/** Create a URL-friendly slug */
function slugify($text) {
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = iconv('utf-8', 'us-ascii//TRANSLIT//IGNORE', $text);
    $text = preg_replace('~[^-\w]+~', '', $text);
    $text = trim($text, '-');
    $text = preg_replace('~-+~', '-', $text);
    $text = strtolower($text);
    return $text ?: 'n-a';
}

/** Short excerpt helper */
function excerpt($text, $limit = 150) {
    $text = trim(strip_tags($text));
    if (mb_strlen($text) <= $limit) return $text;
    return mb_substr($text, 0, $limit) . '...';
}

/** Format a date nicely */
function format_date($date, $fmt = 'd M Y') {
    if (!$date) return '';
    $ts = is_numeric($date) ? $date : strtotime($date);
    return date($fmt, $ts);
}

/** Simple flash-message helper (session based) */
function set_flash($type, $message) {
    if (session_status() === PHP_SESSION_NONE) session_start();
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}
function get_flash() {
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $f;
    }
    return null;
}

/** Redirect helper */
function redirect($url) {
    header('Location: ' . $url);
    exit;
}

/** Base path helper for links that works whether SITE_URL is set or not */
function base_url($path = '') {
    $path = ltrim($path, '/');
    if (defined('SITE_URL') && SITE_URL !== '') {
        return rtrim(SITE_URL, '/') . '/' . $path;
    }
    return '/' . $path;
}
