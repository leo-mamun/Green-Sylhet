<?php
/**
 * plantation_request.php
 * Purpose: Submit and view plantation requests
 * Location: dashboard/plantation_request.php
 */

require_once __DIR__ . '/../includes/config.php';
requireLogin();

$userId = $_SESSION['user_id'];
$errors = [];

// Handle form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $area   = sanitize($_POST['area_name'] ?? '');
    $count  = intval($_POST['tree_count'] ?? 0);
    $date   = sanitize($_POST['request_date'] ?? '');
    $reason = sanitize($_POST['reason'] ?? '');

    if (empty($area)) $errors[] = 'Area name is required.';
    if ($count < 1) $errors[] = 'Tree count must be at least 1.';
    if (empty($date)) $errors[] = 'Request date is required.';
    if (strlen($reason) < 10) $errors[] = 'Reason must be at least 10 characters.';

    if (empty($errors)) {
        $stmt = $pdo->prepare('INSERT INTO plantation_requests (user_id, area_name, tree_count, reason, request_date) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([$userId, $area, $count, $reason, $date]);
        logActivity($pdo, $userId, 'plantation_request', "Submitted request for $area ($count trees)");
        setFlash('success', 'Plantation request submitted!');
        header('Location: ' . BASE_URL . 'dashboard/plantation_request.php');
        exit;
    }
}

// Get user's requests
$stmt = $pdo->prepare('SELECT * FROM plantation_requests WHERE user_id = ? ORDER BY created_at DESC');
$stmt->execute([$userId]);
$requests = $stmt->fetchAll();

$pageTitle = 'Plantation Requests';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container-fluid">
    <div class="row">
        <?php require_once __DIR__ . '/../includes/sidebar.php'; ?>
        <div class="col-lg-9 col-xl-10 p-4">
            <h3 class="text-forest mb-4">Plantation Requests</h3>

            <?php foreach ($errors as $err): ?>
                <div class="alert alert-danger"><?php echo $err; ?></div>
            <?php endforeach; ?>

            <!-- Submit form -->
            <div class="card mb-4">
                <div class="card-header"><h5 class="mb-0">Submit New Request</h5></div>
                <div class="card-body">
                    <form method="POST" class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Area Name *</label>
                            <input type="text" name="area_name" class="form-control" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Tree Count *</label>
                            <input type="number" name="tree_count" class="form-control" min="1" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Request Date *</label>
                            <input type="date" name="request_date" class="form-control" required>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Reason *</label>
                            <textarea name="reason" class="form-control" rows="2" required minlength="10"></textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-success">Submit Request</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Requests list -->
            <div class="card">
                <div class="card-header"><h5 class="mb-0">My Requests</h5></div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr><th>Area</th><th>Trees</th><th>Date</th><th>Status</th><th>Admin Note</th></tr>
                            </thead>
                            <tbody>
                                <?php if (empty($requests)): ?>
                                    <tr><td colspan="5" class="text-center text-muted py-3">No requests yet.</td></tr>
                                <?php else: ?>
                                    <?php foreach ($requests as $req): ?>
                                    <tr>
                                        <td><?php echo sanitize($req['area_name']); ?></td>
                                        <td><?php echo $req['tree_count']; ?></td>
                                        <td><?php echo $req['request_date']; ?></td>
                                        <td><?php echo statusBadge($req['status']); ?></td>
                                        <td><?php echo sanitize($req['admin_note'] ?? '-'); ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
