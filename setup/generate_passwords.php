<?php
/**
 * generate_passwords.php
 * Purpose: Generate bcrypt hashes and update sample users (run once after SQL import)
 * Location: setup/generate_passwords.php
 * Usage: http://localhost/Green%20Sylhet/setup/generate_passwords.php
 */

require_once __DIR__ . '/../includes/config.php';

$adminHash = password_hash('Admin@1234', PASSWORD_DEFAULT);
$userHash  = password_hash('User@1234', PASSWORD_DEFAULT);

$stmt = $pdo->prepare("UPDATE users SET password = ? WHERE role = 'admin'");
$stmt->execute([$adminHash]);

$stmt = $pdo->prepare("UPDATE users SET password = ? WHERE role = 'user'");
$stmt->execute([$userHash]);

echo '<h2>Passwords Updated!</h2>';
echo '<p>Admin: Admin@1234</p>';
echo '<p>Users: User@1234</p>';
echo '<p><a href="' . BASE_URL . 'auth/login.php">Go to Login</a></p>';
echo '<p style="color:red;">Delete this file after running for security.</p>';
