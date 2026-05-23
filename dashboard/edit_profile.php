<?php
/**
 * edit_profile.php
 * Purpose: Edit user profile (Update)
 * Location: dashboard/edit_profile.php
 */

require_once __DIR__ . '/../includes/config.php';
requireLogin();

$userId = $_SESSION['user_id'];
$errors = [];

$stmt = $pdo->prepare('SELECT * FROM users WHERE id = ?');
$stmt->execute([$userId]);
$user = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = sanitize($_POST['full_name'] ?? '');
    $username = sanitize($_POST['username'] ?? '');
    $phone    = sanitize($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    if (strlen($fullName) < 2) $errors[] = 'Full name required.';
    if (!preg_match('/^[a-zA-Z0-9_]{3,20}$/', $username)) $errors[] = 'Invalid username.';

    // Check username duplicate
    $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ? AND id != ?');
    $stmt->execute([$username, $userId]);
    if ($stmt->fetch()) $errors[] = 'Username already taken.';

    $profileImage = $user['profile_image'];
    if (!empty($_FILES['profile_image']['name'])) {
        $upload = uploadImage($_FILES['profile_image'], UPLOAD_PROFILES, 'profile');
        if ($upload['success']) {
            $profileImage = $upload['filename'];
        } else {
            $errors[] = $upload['message'];
        }
    }

    // Password change (optional)
    $newPassword = null;
    if (!empty($password)) {
        if (strlen($password) < 8) $errors[] = 'New password min 8 chars.';
        if ($password !== $confirm) $errors[] = 'Passwords do not match.';
        if (!password_verify($_POST['current_password'] ?? '', $user['password'])) {
            $errors[] = 'Current password is incorrect.';
        }
        $newPassword = password_hash($password, PASSWORD_DEFAULT);
    }

    if (empty($errors)) {
        if ($newPassword) {
            $stmt = $pdo->prepare('UPDATE users SET full_name=?, username=?, phone=?, profile_image=?, password=? WHERE id=?');
            $stmt->execute([$fullName, $username, $phone, $profileImage, $newPassword, $userId]);
        } else {
            $stmt = $pdo->prepare('UPDATE users SET full_name=?, username=?, phone=?, profile_image=? WHERE id=?');
            $stmt->execute([$fullName, $username, $phone, $profileImage, $userId]);
        }

        $_SESSION['full_name'] = $fullName;
        $_SESSION['username'] = $username;
        $_SESSION['profile_image'] = $profileImage;

        logActivity($pdo, $userId, 'edit_profile', 'Profile updated');
        setFlash('success', 'Profile updated successfully!');
        header('Location: ' . BASE_URL . 'dashboard/profile.php');
        exit;
    }
}

$pageTitle = 'Edit Profile';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container-fluid">
    <div class="row">
        <?php require_once __DIR__ . '/../includes/sidebar.php'; ?>
        <div class="col-lg-9 col-xl-10 p-4">
            <h3 class="text-forest mb-4">Edit Profile</h3>

            <?php foreach ($errors as $err): ?>
                <div class="alert alert-danger"><?php echo $err; ?></div>
            <?php endforeach; ?>

            <div class="card">
                <div class="card-body p-4">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Full Name *</label>
                                <input type="text" name="full_name" class="form-control" required
                                       value="<?php echo sanitize($user['full_name']); ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Username *</label>
                                <input type="text" name="username" class="form-control" required
                                       value="<?php echo sanitize($user['username']); ?>">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Phone *</label>
                            <input type="text" name="phone" class="form-control" required
                                   value="<?php echo sanitize($user['phone']); ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email (cannot change)</label>
                            <input type="email" class="form-control" value="<?php echo sanitize($user['email']); ?>" disabled>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Profile Image</label>
                            <input type="file" name="profile_image" class="form-control image-upload"
                                   data-preview="profilePreview" accept="image/*">
                            <img id="profilePreview" class="img-preview mt-2" alt="Preview">
                        </div>
                        <hr>
                        <h5>Change Password (optional)</h5>
                        <div class="mb-3">
                            <label class="form-label">Current Password</label>
                            <input type="password" name="current_password" class="form-control">
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">New Password</label>
                                <input type="password" name="password" class="form-control">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Confirm New Password</label>
                                <input type="password" name="confirm_password" class="form-control">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-success">Save Changes</button>
                        <a href="<?php echo BASE_URL; ?>dashboard/profile.php" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
