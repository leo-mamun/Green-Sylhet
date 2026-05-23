<?php
/**
 * config.php
 * Purpose: Database connection and site settings
 * Location: includes/config.php
 */

// Start session if not started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Site settings
define('SITE_NAME', 'Green Sylhet');
define('SITE_TAGLINE', 'Tree Plantation Management System');

// Change this if your folder name is different
define('BASE_URL', '/Green%20Sylhet/');

// Database settings (XAMPP)
// phpMyAdmin shows port 3307 on your PC — use 3306 if your MySQL uses default port
define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3307');
define('DB_NAME', 'green_sylhet');
define('DB_USER', 'root');
define('DB_PASS', '');

// Upload folders (relative to project root)
define('UPLOAD_PROFILES', __DIR__ . '/../uploads/profiles/');
define('UPLOAD_TREES', __DIR__ . '/../uploads/trees/');

// Allowed image types
define('ALLOWED_IMAGES', ['image/jpeg', 'image/png', 'image/gif', 'image/webp']);
define('MAX_FILE_SIZE', 2 * 1024 * 1024); // 2MB

// Remember me cookie (30 days)
define('REMEMBER_DAYS', 30);

// PDO database connection
try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    $hint = 'Check: MySQL running in XAMPP, port in config.php (DB_PORT), database imported.';
    // Show real error on localhost to help fix setup
    if (in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true)) {
        die('Database connection failed.<br><small>' . htmlspecialchars($e->getMessage()) . '</small><br><small>' . $hint . '</small>');
    }
    die('Database connection failed. Please import database/green_sylhet.sql in phpMyAdmin.');
}

// Load helper functions
require_once __DIR__ . '/functions.php';
