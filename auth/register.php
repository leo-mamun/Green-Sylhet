<?php
/**
 * register.php
 * Purpose: User registration with validation and email verification
 * Location: auth/register.php
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/mailer.php';

if (isLoggedIn()) {
    header('Location: ' . BASE_URL . 'dashboard/dashboard.php');
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = sanitize($_POST['full_name'] ?? '');
    $username = sanitize($_POST['username'] ?? '');
    $email    = sanitize($_POST['email'] ?? '');
    $phone    = sanitize($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    // Validation
    if (strlen($fullName) < 2) $errors[] = 'Full name is required (min 2 chars).';
    if (!preg_match('/^[a-zA-Z0-9_]{3,20}$/', $username)) $errors[] = 'Username: 3-20 letters, numbers, underscore only.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email required.';
    if (!preg_match('/^[0-9+\-\s]{10,15}$/', $phone)) $errors[] = 'Valid phone number required.';
    if (strlen($password) < 8) $errors[] = 'Password must be at least 8 characters.';
    if (!preg_match('/[A-Z]/', $password) || !preg_match('/[0-9]/', $password)) {
        $errors[] = 'Password needs uppercase letter and number.';
    }
    if ($password !== $confirm) $errors[] = 'Passwords do not match.';

    // Check duplicates
    if (empty($errors)) {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? OR username = ?');
        $stmt->execute([$email, $username]);
        if ($stmt->fetch()) {
            $errors[] = 'Email or username already exists.';
        }
    }

    if (empty($errors)) {
        $hashedPass = password_hash($password, PASSWORD_DEFAULT);
        $verifyToken = generateToken();

        $stmt = $pdo->prepare('INSERT INTO users (full_name, username, email, phone, password, profile_image, verify_token) VALUES (?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([$fullName, $username, $email, $phone, $hashedPass, 'default.png', $verifyToken]);

        $userId = $pdo->lastInsertId();
        logActivity($pdo, $userId, 'register', 'User registered - pending email verification');

        sendVerificationEmail($email, $fullName, $verifyToken);

        setFlash('success', 'Registration successful! Check your email to verify before login.');
        header('Location: ' . BASE_URL . 'auth/login.php');
        exit;
    }
}

$pageTitle = 'Register';
$isAuthPage = true;
require_once __DIR__ . '/../includes/header.php';
?>

<div class="auth-wrapper">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card auth-card">
                    <div class="card-body p-4">
                        <h3 class="text-center text-forest mb-4">Create Account</h3>

                        <?php foreach ($errors as $err): ?>
                            <div class="alert alert-danger"><?php echo $err; ?></div>
                        <?php endforeach; ?>

                        <form method="POST" novalidate>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Full Name *</label>
                                    <input type="text" name="full_name" class="form-control" required
                                           value="<?php echo $_POST['full_name'] ?? ''; ?>">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Username *</label>
                                    <input type="text" name="username" class="form-control" required
                                           value="<?php echo $_POST['username'] ?? ''; ?>">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email *</label>
                                <input type="email" name="email" class="form-control" required
                                       value="<?php echo $_POST['email'] ?? ''; ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Phone *</label>
                                <input type="text" name="phone" class="form-control" required
                                       value="<?php echo $_POST['phone'] ?? ''; ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password *</label>
                                <input type="password" name="password" id="password" class="form-control" required>
                                <div class="progress mt-2" style="height:6px;">
                                    <div class="progress-bar strength-bar" id="strengthBar" style="width:10%"></div>
                                </div>
                                <small id="strengthText" class="text-muted"></small>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Confirm Password *</label>
                                <input type="password" name="confirm_password" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-success w-100">Register</button>
                        </form>
                        <p class="text-center mt-3 mb-0">Already have account? <a href="<?php echo BASE_URL; ?>auth/login.php">Login</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
