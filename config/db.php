<?php
/**
 * Database configuration.
 * Update these values with your Hostinger MySQL credentials
 * (Hostinger hPanel -> Databases -> MySQL Databases).
 */
define('DB_HOST', 'localhost');
define('DB_NAME', 'u000000000_drambedkarlaw'); // replace with your Hostinger DB name
define('DB_USER', 'u000000000_dbuser');        // replace with your Hostinger DB user
define('DB_PASS', 'your_db_password');          // replace with your Hostinger DB password

// Base URL of the site (no trailing slash). Update once domain is connected.
define('SITE_URL', '');

date_default_timezone_set('Asia/Kolkata');

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    die('Database connection failed. Please check config/db.php — ' . $e->getMessage());
}
