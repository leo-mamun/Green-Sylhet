<?php
/**
 * activity_log.php
 * Purpose: View activity log and login history
 * Location: dashboard/activity_log.php
 */

require_once __DIR__ . '/../includes/config.php';
requireLogin();

$userId = $_SESSION['user_id'];

$stmt = $pdo->prepare('SELECT * FROM activity_log WHERE user_id = ? ORDER BY logged_at DESC LIMIT 50');
$stmt->execute([$userId]);
$activities = $stmt->fetchAll();

$stmt = $pdo->prepare('SELECT * FROM login_history WHERE user_id = ? ORDER BY login_at DESC LIMIT 30');
$stmt->execute([$userId]);
$logins = $stmt->fetchAll();

$pageTitle = 'Activity & Login History';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container-fluid">
    <div class="row">
        <?php require_once __DIR__ . '/../includes/sidebar.php'; ?>
        <div class="col-lg-9 col-xl-10 p-4">
            <h3 class="text-forest mb-4">Activity & Login History</h3>

            <!-- Activity Log -->
            <div class="card mb-4">
                <div class="card-header"><h5 class="mb-0"><i class="bi bi-list-check"></i> Activity Log</h5></div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr><th>Action</th><th>Description</th><th>IP</th><th>Time</th></tr>
                            </thead>
                            <tbody>
                                <?php if (empty($activities)): ?>
                                    <tr><td colspan="4" class="text-center text-muted py-3">No activity recorded.</td></tr>
                                <?php else: ?>
                                    <?php foreach ($activities as $act): ?>
                                    <tr>
                                        <td><span class="badge bg-secondary"><?php echo sanitize($act['action']); ?></span></td>
                                        <td><?php echo sanitize($act['description']); ?></td>
                                        <td><?php echo sanitize($act['ip_address']); ?></td>
                                        <td><?php echo date('M j, Y g:i A', strtotime($act['logged_at'])); ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Login History -->
            <div class="card">
                <div class="card-header"><h5 class="mb-0"><i class="bi bi-box-arrow-in-right"></i> Login History</h5></div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr><th>Status</th><th>IP Address</th><th>Browser</th><th>Time</th></tr>
                            </thead>
                            <tbody>
                                <?php if (empty($logins)): ?>
                                    <tr><td colspan="4" class="text-center text-muted py-3">No login history.</td></tr>
                                <?php else: ?>
                                    <?php foreach ($logins as $login): ?>
                                    <tr>
                                        <td><?php echo statusBadge($login['status']); ?></td>
                                        <td><?php echo sanitize($login['ip_address']); ?></td>
                                        <td class="small"><?php echo sanitize(substr($login['user_agent'] ?? '', 0, 50)); ?></td>
                                        <td><?php echo date('M j, Y g:i A', strtotime($login['login_at'])); ?></td>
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
