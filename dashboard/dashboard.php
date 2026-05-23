<?php
/**
 * dashboard.php
 * Purpose: Main user dashboard with stats and recent activity
 * Location: dashboard/dashboard.php
 */

require_once __DIR__ . '/../includes/config.php';
requireLogin();

$userId = $_SESSION['user_id'];
$stats = getUserStats($pdo, $userId);

// Recent trees
$stmt = $pdo->prepare('SELECT * FROM trees WHERE user_id = ? ORDER BY created_at DESC LIMIT 5');
$stmt->execute([$userId]);
$recentTrees = $stmt->fetchAll();

// Recent activity
$stmt = $pdo->prepare('SELECT * FROM activity_log WHERE user_id = ? ORDER BY logged_at DESC LIMIT 8');
$stmt->execute([$userId]);
$activities = $stmt->fetchAll();

$pageTitle = 'Dashboard';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container-fluid">
    <div class="row">
        <?php require_once __DIR__ . '/../includes/sidebar.php'; ?>

        <div class="col-lg-9 col-xl-10 p-4">
            <!-- Welcome banner -->
            <div class="welcome-banner mb-4">
                <h2>Welcome, <?php echo sanitize($_SESSION['full_name']); ?>! 👋</h2>
                <p class="mb-0 opacity-75">
                    <i class="bi bi-calendar3"></i> <?php echo date('l, F j, Y'); ?>
                </p>
            </div>

            <!-- Stat cards -->
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="card stat-card">
                        <div class="card-body d-flex align-items-center">
                            <div class="stat-icon bg-success bg-opacity-10 text-success me-3">
                                <i class="bi bi-tree"></i>
                            </div>
                            <div>
                                <h3 class="mb-0"><?php echo $stats['trees']; ?></h3>
                                <small class="text-muted">Trees Planted</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card stat-card">
                        <div class="card-body d-flex align-items-center">
                            <div class="stat-icon bg-primary bg-opacity-10 text-primary me-3">
                                <i class="bi bi-send"></i>
                            </div>
                            <div>
                                <h3 class="mb-0"><?php echo $stats['requests']; ?></h3>
                                <small class="text-muted">Requests</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card stat-card">
                        <div class="card-body d-flex align-items-center">
                            <div class="stat-icon bg-warning bg-opacity-10 text-warning me-3">
                                <i class="bi bi-cloud"></i>
                            </div>
                            <div>
                                <h3 class="mb-0"><?php echo number_format($stats['co2'], 1); ?> kg</h3>
                                <small class="text-muted">CO₂ Absorbed</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <!-- Recent trees table -->
                <div class="col-lg-7">
                    <div class="card">
                        <div class="card-header bg-white d-flex justify-content-between">
                            <h5 class="mb-0">Recent Trees</h5>
                            <a href="<?php echo BASE_URL; ?>dashboard/add_tree.php" class="btn btn-sm btn-success">+ Add</a>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr><th>Name</th><th>Species</th><th>Status</th><th>Date</th></tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($recentTrees)): ?>
                                            <tr><td colspan="4" class="text-center text-muted py-3">No trees yet.</td></tr>
                                        <?php else: ?>
                                            <?php foreach ($recentTrees as $tree): ?>
                                            <tr>
                                                <td><?php echo sanitize($tree['tree_name']); ?></td>
                                                <td><?php echo sanitize($tree['species']); ?></td>
                                                <td><?php echo statusBadge($tree['status']); ?></td>
                                                <td><?php echo $tree['planted_date']; ?></td>
                                            </tr>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Activity timeline -->
                <div class="col-lg-5">
                    <div class="card h-100">
                        <div class="card-header bg-white">
                            <h5 class="mb-0">Recent Activity</h5>
                        </div>
                        <div class="card-body">
                            <?php if (empty($activities)): ?>
                                <p class="text-muted">No activity yet.</p>
                            <?php else: ?>
                                <?php foreach ($activities as $act): ?>
                                <div class="timeline-item">
                                    <strong><?php echo sanitize($act['action']); ?></strong>
                                    <p class="mb-0 small text-muted"><?php echo sanitize($act['description']); ?></p>
                                    <small class="text-muted"><?php echo date('M j, g:i A', strtotime($act['logged_at'])); ?></small>
                                </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
