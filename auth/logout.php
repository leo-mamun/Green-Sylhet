<?php
/**
 * logout.php
 * Purpose: Destroy session and logout user
 * Location: auth/logout.php
 */

require_once __DIR__ . '/../includes/config.php';

if (isLoggedIn()) {
    logActivity($pdo, $_SESSION['user_id'], 'logout', 'User logged out');
    clearRememberCookie($pdo, $_SESSION['user_id']);
}

session_unset();
session_destroy();

header('Location: ' . BASE_URL . 'auth/login.php');
exit;
