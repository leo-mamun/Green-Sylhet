<?php
/**
 * login.php
 * Purpose: User login with session and remember me
 * Location: auth/login.php
 */

require_once __DIR__ . '/../includes/config.php';
checkRememberMe($pdo);

if (isLoggedIn()) {
    header('Location: ' . BASE_URL . 'dashboard/dashboard.php');
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login    = sanitize($_POST['login'] ?? ''); // email or username
    $password = $_POST['password'] ?? '';
    $remember = isset($_POST['remember']);

    if (empty($login) || empty($password)) {
        $errors[] = 'Please enter login and password.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? OR username = ?');
        $stmt->execute([$login, $login]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            if (!$user['is_verified']) {
                $errors[] = 'Please verify your email first. <a href="' . BASE_URL . 'auth/resend_verify.php">Resend verification</a>';
                logLoginHistory($pdo, $user['id'], 'failed');
            } else {
                // Set session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['profile_image'] = $user['profile_image'];

                logLoginHistory($pdo, $user['id'], 'success');
                logActivity($pdo, $user['id'], 'login', 'User logged in successfully');

                if ($remember) {
                    setRememberCookie($pdo, $user['id']);
                }

                // Redirect admin to admin panel option, all to dashboard
                if ($user['role'] === 'admin') {
                    header('Location: ' . BASE_URL . 'admin/admin_dashboard.php');
                } else {
                    header('Location: ' . BASE_URL . 'dashboard/dashboard.php');
                }
                exit;
            }
        } else {
            $errors[] = 'Invalid email/username or password.';
            if ($user) {
                logLoginHistory($pdo, $user['id'], 'failed');
            }
        }
    }
}

$pageTitle = 'Login';
$isAuthPage = true;
require_once __DIR__ . '/../includes/header.php';
?>

<div class="auth-wrapper">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card auth-card">
                    <div class="card-body p-4">
                        <h3 class="text-center text-forest mb-4">Login</h3>

                        <?php foreach ($errors as $err): ?>
                            <div class="alert alert-danger"><?php echo $err; ?></div>
                        <?php endforeach; ?>

                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Email or Username</label>
                                <input type="text" name="login" class="form-control" required
                                       value="<?php echo $_POST['login'] ?? ''; ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <div class="mb-3 form-check">
                                <input type="checkbox" name="remember" class="form-check-input" id="remember">
                                <label class="form-check-label" for="remember">Remember me (30 days)</label>
                            </div>
                            <button type="submit" class="btn btn-success w-100">Login</button>
                        </form>
                        <p class="text-center mt-3">
                            <a href="<?php echo BASE_URL; ?>auth/forgot_password.php">Forgot Password?</a>
                        </p>
                        <p class="text-center mb-0">
                            No account? <a href="<?php echo BASE_URL; ?>auth/register.php">Register</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
