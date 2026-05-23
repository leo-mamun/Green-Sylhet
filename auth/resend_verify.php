<?php
/**
 * resend_verify.php
 * Purpose: Resend email verification link
 * Location: auth/resend_verify.php
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/mailer.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');

    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? AND is_verified = 0');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {
        $token = generateToken();
        $stmt = $pdo->prepare('UPDATE users SET verify_token = ? WHERE id = ?');
        $stmt->execute([$token, $user['id']]);
        sendVerificationEmail($user['email'], $user['full_name'], $token);
        $message = 'Verification email sent! Check your inbox or logs/email_log.txt';
    } else {
        $message = 'Email not found or already verified.';
    }
}

$pageTitle = 'Resend Verification';
$isAuthPage = true;
require_once __DIR__ . '/../includes/header.php';
?>

<div class="auth-wrapper">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card auth-card p-4">
                    <h3 class="text-forest text-center mb-3">Resend Verification</h3>
                    <?php if ($message): ?>
                        <div class="alert alert-info"><?php echo $message; ?></div>
                    <?php endif; ?>
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Your Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-success w-100">Send Link</button>
                    </form>
                    <p class="text-center mt-3"><a href="<?php echo BASE_URL; ?>auth/login.php">Back to Login</a></p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
