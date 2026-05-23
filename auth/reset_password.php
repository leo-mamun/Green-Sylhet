<?php
/**
 * reset_password.php
 * Purpose: Reset password using token from email
 * Location: auth/reset_password.php
 */

require_once __DIR__ . '/../includes/config.php';

$token = sanitize($_GET['token'] ?? $_POST['token'] ?? '');
$errors = [];
$validToken = false;
$user = null;

if ($token) {
    $stmt = $pdo->prepare('SELECT * FROM users WHERE reset_token = ? AND reset_expires > NOW()');
    $stmt->execute([$token]);
    $user = $stmt->fetch();
    $validToken = (bool) $user;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $validToken) {
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    if (strlen($password) < 8) $errors[] = 'Password must be at least 8 characters.';
    if ($password !== $confirm) $errors[] = 'Passwords do not match.';

    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('UPDATE users SET password = ?, reset_token = NULL, reset_expires = NULL WHERE id = ?');
        $stmt->execute([$hash, $user['id']]);

        $stmt = $pdo->prepare('UPDATE password_resets SET used = 1 WHERE token = ?');
        $stmt->execute([$token]);

        logActivity($pdo, $user['id'], 'reset_password', 'Password reset successfully');
        setFlash('success', 'Password updated! Please login.');
        header('Location: ' . BASE_URL . 'auth/login.php');
        exit;
    }
}

$pageTitle = 'Reset Password';
$isAuthPage = true;
require_once __DIR__ . '/../includes/header.php';
?>

<div class="auth-wrapper">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card auth-card p-4">
                    <h3 class="text-forest text-center mb-3">Reset Password</h3>

                    <?php if (!$validToken): ?>
                        <div class="alert alert-danger">Invalid or expired reset link.</div>
                        <a href="<?php echo BASE_URL; ?>auth/forgot_password.php" class="btn btn-outline-success">Request New Link</a>
                    <?php else: ?>
                        <?php foreach ($errors as $err): ?>
                            <div class="alert alert-danger"><?php echo $err; ?></div>
                        <?php endforeach; ?>
                        <form method="POST">
                            <input type="hidden" name="token" value="<?php echo $token; ?>">
                            <div class="mb-3">
                                <label class="form-label">New Password</label>
                                <input type="password" name="password" class="form-control" required minlength="8">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Confirm Password</label>
                                <input type="password" name="confirm_password" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-success w-100">Update Password</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
