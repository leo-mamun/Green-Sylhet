<?php
/**
 * verify_email.php
 * Purpose: Verify user email via token link
 * Location: auth/verify_email.php
 */

require_once __DIR__ . '/../includes/config.php';

$token = sanitize($_GET['token'] ?? '');

if (empty($token)) {
    setFlash('danger', 'Invalid verification link.');
    header('Location: ' . BASE_URL . 'auth/login.php');
    exit;
}

$stmt = $pdo->prepare('SELECT id, full_name FROM users WHERE verify_token = ? AND is_verified = 0');
$stmt->execute([$token]);
$user = $stmt->fetch();

if ($user) {
    $stmt = $pdo->prepare('UPDATE users SET is_verified = 1, verify_token = NULL WHERE id = ?');
    $stmt->execute([$user['id']]);
    logActivity($pdo, $user['id'], 'verify_email', 'Email verified successfully');
    setFlash('success', 'Email verified! You can now login.');
} else {
    setFlash('danger', 'Invalid or already used verification link.');
}

header('Location: ' . BASE_URL . 'auth/login.php');
exit;
