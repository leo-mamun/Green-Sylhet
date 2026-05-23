<?php
/**
 * forgot_password.php
 * Purpose: Send password reset link via email
 * Location: auth/forgot_password.php
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/mailer.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');

    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {
        $token = generateToken();
        $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));

        // Save to users table
        $stmt = $pdo->prepare('UPDATE users SET reset_token = ?, reset_expires = ? WHERE id = ?');
        $stmt->execute([$token, $expires, $user['id']]);

        // Also save to password_resets table
        $stmt = $pdo->prepare('INSERT INTO password_resets (email, token, expires_at) VALUES (?, ?, ?)');
        $stmt->execute([$email, $token, $expires]);

        sendResetEmail($user['email'], $user['full_name'], $token);
        logActivity($pdo, $user['id'], 'forgot_password', 'Password reset requested');
        $message = 'Reset link sent! Check email or logs/email_log.txt';
    } else {
        $message = 'If that email exists, a reset link has been sent.';
    }
}

$pageTitle = 'Forgot Password';
$isAuthPage = true;
require_once __DIR__ . '/../includes/header.php';
?>

<div class="auth-wrapper">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card auth-card p-4">
                    <h3 class="text-forest text-center mb-3">Forgot Password</h3>
                    <?php if ($message): ?>
                        <div class="alert alert-info"><?php echo $message; ?></div>
                    <?php endif; ?>
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-success w-100">Send Reset Link</button>
                    </form>
                    <p class="text-center mt-3"><a href="<?php echo BASE_URL; ?>auth/login.php">Back to Login</a></p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
