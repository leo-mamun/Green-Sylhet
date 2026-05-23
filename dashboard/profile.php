<?php
/**
 * profile.php
 * Purpose: View user profile (Read)
 * Location: dashboard/profile.php
 */

require_once __DIR__ . '/../includes/config.php';
requireLogin();

$stmt = $pdo->prepare('SELECT * FROM users WHERE id = ?');
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

$pageTitle = 'My Profile';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container-fluid">
    <div class="row">
        <?php require_once __DIR__ . '/../includes/sidebar.php'; ?>
        <div class="col-lg-9 col-xl-10 p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="text-forest mb-0">My Profile</h3>
                <div>
                    <a href="<?php echo BASE_URL; ?>dashboard/edit_profile.php" class="btn btn-success me-2">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                    <a href="<?php echo BASE_URL; ?>dashboard/delete_account.php" class="btn btn-outline-danger">
                        <i class="bi bi-trash"></i> Delete Account
                    </a>
                </div>
            </div>

            <div class="card">
                <div class="card-body p-4">
                    <div class="row align-items-center">
                        <div class="col-md-3 text-center mb-3">
                            <img src="<?php echo BASE_URL; ?>uploads/profiles/<?php echo sanitize($user['profile_image']); ?>"
                                 class="rounded-circle img-thumbnail" width="150" height="150" alt="Profile"
                                 onerror="this.src='<?php echo BASE_URL; ?>assets/img/default_avatar.svg'">
                        </div>
                        <div class="col-md-9">
                            <table class="table">
                                <tr><th width="150">Full Name</th><td><?php echo sanitize($user['full_name']); ?></td></tr>
                                <tr><th>Username</th><td><?php echo sanitize($user['username']); ?></td></tr>
                                <tr><th>Email</th><td><?php echo sanitize($user['email']); ?></td></tr>
                                <tr><th>Phone</th><td><?php echo sanitize($user['phone']); ?></td></tr>
                                <tr><th>Role</th><td><span class="badge bg-<?php echo $user['role'] === 'admin' ? 'danger' : 'primary'; ?>"><?php echo ucfirst($user['role']); ?></span></td></tr>
                                <tr><th>Verified</th><td><?php echo $user['is_verified'] ? '✅ Yes' : '❌ No'; ?></td></tr>
                                <tr><th>Joined</th><td><?php echo date('M j, Y', strtotime($user['created_at'])); ?></td></tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
