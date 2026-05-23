<?php
/**
 * admin_dashboard.php
 * Purpose: Admin panel - stats, approve trees, manage users
 * Location: admin/admin_dashboard.php
 */

require_once __DIR__ . '/../includes/config.php';
requireAdmin();

// Handle tree approve/reject
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tree_action'])) {
    $treeId = intval($_POST['tree_id']);
    $action = sanitize($_POST['tree_action']);

    if (in_array($action, ['approved', 'rejected'])) {
        $stmt = $pdo->prepare('UPDATE trees SET status = ? WHERE id = ?');
        $stmt->execute([$action, $treeId]);

        $stmt = $pdo->prepare('SELECT tree_name, user_id FROM trees WHERE id = ?');
        $stmt->execute([$treeId]);
        $tree = $stmt->fetch();

        logActivity($pdo, $_SESSION['user_id'], 'admin_tree', "Tree '$action': " . $tree['tree_name']);
        setFlash('success', 'Tree ' . $action . ' successfully.');
    }
}

// Handle request status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['request_action'])) {
    $reqId = intval($_POST['request_id']);
    $action = sanitize($_POST['request_action']);
    $note = sanitize($_POST['admin_note'] ?? '');

    if (in_array($action, ['approved', 'rejected'])) {
        $stmt = $pdo->prepare('UPDATE plantation_requests SET status = ?, admin_note = ? WHERE id = ?');
        $stmt->execute([$action, $note, $reqId]);
        logActivity($pdo, $_SESSION['user_id'], 'admin_request', "Request $action");
        setFlash('success', 'Request updated.');
    }
}

// Global stats
$totalUsers = $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
$totalTrees = $pdo->query('SELECT COUNT(*) FROM trees')->fetchColumn();
$pendingTrees = $pdo->query("SELECT COUNT(*) FROM trees WHERE status = 'pending'")->fetchColumn();
$totalCo2 = $pdo->query("SELECT COALESCE(SUM(co2_absorbed_kg), 0) FROM trees WHERE status = 'approved'")->fetchColumn();

// Pending trees
$pendingTreeList = $pdo->query("SELECT t.*, u.full_name FROM trees t JOIN users u ON t.user_id = u.id WHERE t.status = 'pending' ORDER BY t.created_at DESC")->fetchAll();

// All users
$users = $pdo->query('SELECT id, full_name, username, email, role, is_verified, created_at FROM users ORDER BY created_at DESC')->fetchAll();

// Pending requests
$pendingRequests = $pdo->query("SELECT r.*, u.full_name FROM plantation_requests r JOIN users u ON r.user_id = u.id WHERE r.status = 'pending' ORDER BY r.created_at DESC")->fetchAll();

$pageTitle = 'Admin Panel';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container-fluid">
    <div class="row">
        <?php require_once __DIR__ . '/../includes/sidebar.php'; ?>
        <div class="col-lg-9 col-xl-10 p-4">
            <h3 class="text-forest mb-4"><i class="bi bi-shield-lock"></i> Admin Dashboard</h3>

            <!-- Global stats -->
            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <div class="card stat-card text-center p-3">
                        <h3><?php echo $totalUsers; ?></h3>
                        <small class="text-muted">Total Users</small>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card stat-card text-center p-3">
                        <h3><?php echo $totalTrees; ?></h3>
                        <small class="text-muted">Total Trees</small>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card stat-card text-center p-3">
                        <h3 class="text-warning"><?php echo $pendingTrees; ?></h3>
                        <small class="text-muted">Pending Trees</small>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card stat-card text-center p-3">
                        <h3><?php echo number_format($totalCo2, 1); ?> kg</h3>
                        <small class="text-muted">Total CO₂</small>
                    </div>
                </div>
            </div>

            <!-- Approve/Reject Trees -->
            <div class="card mb-4">
                <div class="card-header bg-warning bg-opacity-25">
                    <h5 class="mb-0">Pending Trees (Approve / Reject)</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr><th>Tree</th><th>User</th><th>Location</th><th>CO₂</th><th>Action</th></tr>
                            </thead>
                            <tbody>
                                <?php if (empty($pendingTreeList)): ?>
                                    <tr><td colspan="5" class="text-center text-muted py-3">No pending trees.</td></tr>
                                <?php else: ?>
                                    <?php foreach ($pendingTreeList as $tree): ?>
                                    <tr>
                                        <td><?php echo sanitize($tree['tree_name']); ?> <small class="text-muted">(<?php echo sanitize($tree['species']); ?>)</small></td>
                                        <td><?php echo sanitize($tree['full_name']); ?></td>
                                        <td><?php echo sanitize($tree['location']); ?></td>
                                        <td><?php echo $tree['co2_absorbed_kg']; ?> kg</td>
                                        <td>
                                            <form method="POST" class="d-inline">
                                                <input type="hidden" name="tree_id" value="<?php echo $tree['id']; ?>">
                                                <button name="tree_action" value="approved" class="btn btn-sm btn-success">Approve</button>
                                                <button name="tree_action" value="rejected" class="btn btn-sm btn-danger">Reject</button>
                                            </form>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Pending Requests -->
            <div class="card mb-4">
                <div class="card-header"><h5 class="mb-0">Pending Plantation Requests</h5></div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr><th>Area</th><th>User</th><th>Trees</th><th>Reason</th><th>Action</th></tr>
                            </thead>
                            <tbody>
                                <?php if (empty($pendingRequests)): ?>
                                    <tr><td colspan="5" class="text-center text-muted py-3">No pending requests.</td></tr>
                                <?php else: ?>
                                    <?php foreach ($pendingRequests as $req): ?>
                                    <tr>
                                        <td><?php echo sanitize($req['area_name']); ?></td>
                                        <td><?php echo sanitize($req['full_name']); ?></td>
                                        <td><?php echo $req['tree_count']; ?></td>
                                        <td class="small"><?php echo sanitize(substr($req['reason'], 0, 60)); ?>...</td>
                                        <td>
                                            <form method="POST" class="d-flex gap-1">
                                                <input type="hidden" name="request_id" value="<?php echo $req['id']; ?>">
                                                <input type="text" name="admin_note" class="form-control form-control-sm" placeholder="Note">
                                                <button name="request_action" value="approved" class="btn btn-sm btn-success">✓</button>
                                                <button name="request_action" value="rejected" class="btn btn-sm btn-danger">✗</button>
                                            </form>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- All Users -->
            <div class="card">
                <div class="card-header"><h5 class="mb-0">All Users</h5></div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr><th>Name</th><th>Username</th><th>Email</th><th>Role</th><th>Verified</th><th>Joined</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach ($users as $u): ?>
                                <tr>
                                    <td><?php echo sanitize($u['full_name']); ?></td>
                                    <td><?php echo sanitize($u['username']); ?></td>
                                    <td><?php echo sanitize($u['email']); ?></td>
                                    <td><span class="badge bg-<?php echo $u['role'] === 'admin' ? 'danger' : 'primary'; ?>"><?php echo $u['role']; ?></span></td>
                                    <td><?php echo $u['is_verified'] ? '✅' : '❌'; ?></td>
                                    <td><?php echo date('M j, Y', strtotime($u['created_at'])); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
