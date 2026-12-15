<?php
require_once __DIR__ . '/includes/functions.php';
$email = trim($_POST['email'] ?? '');
if ($email && filter_var($email, FILTER_VALIDATE_EMAIL)) {
    try {
        $stmt = $pdo->prepare("INSERT INTO newsletter (email) VALUES (?)");
        $stmt->execute([$email]);
        set_flash('success', 'Thanks for subscribing to our newsletter!');
    } catch (Exception $e) {
        set_flash('success', 'You are already subscribed.');
    }
} else {
    set_flash('error', 'Please enter a valid email address.');
}
redirect(base_url('index.php'));
