<?php
/**
 * functions.php
 * Purpose: Helper functions used across the project
 * Location: includes/functions.php
 */

/**
 * Clean user input
 */
function sanitize($data)
{
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

/**
 * Check if user is logged in
 */
function isLoggedIn()
{
    return isset($_SESSION['user_id']);
}

/**
 * Require login - redirect if not logged in
 * Also checks user exists in DB (fixes error after database reinstall)
 */
function requireLogin()
{
    global $pdo;

    if (!isLoggedIn()) {
        header('Location: ' . BASE_URL . 'auth/login.php');
        exit;
    }

    $stmt = $pdo->prepare('SELECT id, full_name, username, role, profile_image FROM users WHERE id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();

    if (!$user) {
        setFlash('warning', 'Session expired. Database was reset — please login again.');
        unset($_SESSION['user_id'], $_SESSION['username'], $_SESSION['full_name'], $_SESSION['role'], $_SESSION['profile_image']);
        header('Location: ' . BASE_URL . 'auth/login.php');
        exit;
    }

    // Keep session in sync with database
    $_SESSION['full_name'] = $user['full_name'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['profile_image'] = $user['profile_image'];
}

/**
 * Require admin role
 */
function requireAdmin()
{
    requireLogin();
    if ($_SESSION['role'] !== 'admin') {
        setFlash('danger', 'Access denied. Admin only.');
        header('Location: ' . BASE_URL . 'dashboard/dashboard.php');
        exit;
    }
}

/**
 * Get client IP address
 */
function getClientIP()
{
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}

/**
 * Log user activity
 */
function logActivity($pdo, $userId, $action, $description)
{
    $stmt = $pdo->prepare('INSERT INTO activity_log (user_id, action, description, ip_address) VALUES (?, ?, ?, ?)');
    $stmt->execute([$userId, $action, $description, getClientIP()]);
}

/**
 * Log login attempt
 */
function logLoginHistory($pdo, $userId, $status)
{
    $stmt = $pdo->prepare('INSERT INTO login_history (user_id, ip_address, user_agent, status) VALUES (?, ?, ?, ?)');
    $stmt->execute([
        $userId,
        getClientIP(),
        $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown',
        $status
    ]);
}

/**
 * Flash message helpers
 */
function setFlash($type, $message)
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash()
{
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Upload image file safely
 */
function uploadImage($file, $folder, $prefix = 'img')
{
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'Upload failed.'];
    }

    if ($file['size'] > MAX_FILE_SIZE) {
        return ['success' => false, 'message' => 'File too large. Max 2MB.'];
    }

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if (!in_array($mime, ALLOWED_IMAGES)) {
        return ['success' => false, 'message' => 'Only JPG, PNG, GIF, WEBP allowed.'];
    }

    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = $prefix . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . strtolower($ext);

    if (!is_dir($folder)) {
        mkdir($folder, 0755, true);
    }

    $destination = $folder . $filename;
    if (move_uploaded_file($file['tmp_name'], $destination)) {
        return ['success' => true, 'filename' => $filename];
    }

    return ['success' => false, 'message' => 'Could not save file.'];
}

/**
 * Generate random token
 */
function generateToken($length = 32)
{
    return bin2hex(random_bytes($length));
}

/**
 * Set remember me cookie
 */
function setRememberCookie($pdo, $userId)
{
    $token = generateToken();
    $expires = time() + (REMEMBER_DAYS * 24 * 60 * 60);

    // Store token hash in session table - simple approach: store in users verify_token temporarily
    // Better: use cookie with user id + token. For simplicity we store user_id|token in cookie
    $cookieValue = base64_encode($userId . '|' . $token);

    setcookie('remember_me', $cookieValue, $expires, '/', '', false, true);

    $stmt = $pdo->prepare('UPDATE users SET verify_token = ? WHERE id = ?');
    $stmt->execute([password_hash($token, PASSWORD_DEFAULT), $userId]);
}

/**
 * Check remember me cookie and auto login
 */
function checkRememberMe($pdo)
{
    if (isLoggedIn() || !isset($_COOKIE['remember_me'])) {
        return;
    }

    $decoded = base64_decode($_COOKIE['remember_me']);
    $parts = explode('|', $decoded);
    if (count($parts) !== 2) {
        return;
    }

    $userId = (int) $parts[0];
    $token = $parts[1];

    $stmt = $pdo->prepare('SELECT * FROM users WHERE id = ? AND is_verified = 1');
    $stmt->execute([$userId]);
    $user = $stmt->fetch();

    if ($user && !empty($user['verify_token']) && password_verify($token, $user['verify_token'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['profile_image'] = $user['profile_image'];
    } else {
        setcookie('remember_me', '', time() - 3600, '/');
    }
}

/**
 * Clear remember me cookie
 */
function clearRememberCookie($pdo, $userId)
{
    setcookie('remember_me', '', time() - 3600, '/');
    $stmt = $pdo->prepare('UPDATE users SET verify_token = NULL WHERE id = ?');
    $stmt->execute([$userId]);
}

/**
 * Get dashboard stats for a user
 */
function getUserStats($pdo, $userId)
{
    $stats = ['trees' => 0, 'requests' => 0, 'co2' => 0];

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM trees WHERE user_id = ? AND status = 'approved'");
    $stmt->execute([$userId]);
    $stats['trees'] = (int) $stmt->fetchColumn();

    $stmt = $pdo->prepare('SELECT COUNT(*) FROM plantation_requests WHERE user_id = ?');
    $stmt->execute([$userId]);
    $stats['requests'] = (int) $stmt->fetchColumn();

    $stmt = $pdo->prepare("SELECT COALESCE(SUM(co2_absorbed_kg), 0) FROM trees WHERE user_id = ? AND status = 'approved'");
    $stmt->execute([$userId]);
    $stats['co2'] = (float) $stmt->fetchColumn();

    return $stats;
}

/**
 * Status badge HTML class
 */
function statusBadge($status)
{
    $map = [
        'pending' => 'warning',
        'approved' => 'success',
        'rejected' => 'danger',
        'success' => 'success',
        'failed' => 'danger'
    ];
    $class = $map[$status] ?? 'secondary';
    return '<span class="badge bg-' . $class . '">' . ucfirst($status) . '</span>';
}
