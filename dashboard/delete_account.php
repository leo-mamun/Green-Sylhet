<?php
/**
 * delete_account.php
 * Purpose: Delete user account with confirmation (Delete)
 * Location: dashboard/delete_account.php
 */

require_once __DIR__ . '/../includes/config.php';
requireLogin();

$userId = $_SESSION['user_id'];
$errors = [];

$stmt = $pdo->prepare('SELECT * FROM users WHERE id = ?');
$stmt->execute([$userId]);
$user = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';
    $confirmDelete = sanitize($_POST['confirm_delete'] ?? '');

    if (!password_verify($password, $user['password'])) {
        $errors[] = 'Incorrect password.';
    }
    if ($confirmDelete !== 'DELETE') {
        $errors[] = 'Please type DELETE to confirm.';
    }

    if (empty($errors)) {
        // Delete profile image if not default
        if ($user['profile_image'] !== 'default.png' && file_exists(UPLOAD_PROFILES . $user['profile_image'])) {
            unlink(UPLOAD_PROFILES . $user['profile_image']);
        }

        clearRememberCookie($pdo, $userId);
        $stmt = $pdo->prepare('DELETE FROM users WHERE id = ?');
        $stmt->execute([$userId]);

        session_unset();
        session_destroy();

        header('Location: ' . BASE_URL . '?deleted=1');
        exit;
    }
}

$pageTitle = 'Delete Account';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container-fluid">
    <div class="row">
        <?php require_once __DIR__ . '/../includes/sidebar.php'; ?>
        <div class="col-lg-9 col-xl-10 p-4">
            <h3 class="text-danger mb-4"><i class="bi bi-exclamation-triangle"></i> Delete Account</h3>

            <?php foreach ($errors as $err): ?>
                <div class="alert alert-danger"><?php echo $err; ?></div>
            <?php endforeach; ?>

            <div class="card border-danger">
                <div class="card-body p-4">
                    <p class="text-danger">This action is permanent. All your trees, requests, and data will be deleted.</p>
                    <form method="POST" id="deleteAccountForm">
                        <div class="mb-3">
                            <label class="form-label">Enter your password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Type <strong>DELETE</strong> to confirm</label>
                            <input type="text" name="confirm_delete" id="confirm_delete" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-danger">Permanently Delete My Account</button>
                        <a href="<?php echo BASE_URL; ?>dashboard/profile.php" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
