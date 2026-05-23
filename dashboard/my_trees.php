<?php
/**
 * my_trees.php
 * Purpose: Display user's trees in card grid
 * Location: dashboard/my_trees.php
 */

require_once __DIR__ . '/../includes/config.php';
requireLogin();

$userId = $_SESSION['user_id'];
$stmt = $pdo->prepare('SELECT * FROM trees WHERE user_id = ? ORDER BY created_at DESC');
$stmt->execute([$userId]);
$trees = $stmt->fetchAll();

$pageTitle = 'My Trees';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container-fluid">
    <div class="row">
        <?php require_once __DIR__ . '/../includes/sidebar.php'; ?>
        <div class="col-lg-9 col-xl-10 p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="text-forest mb-0">My Trees</h3>
                <a href="<?php echo BASE_URL; ?>dashboard/add_tree.php" class="btn btn-success">
                    <i class="bi bi-plus-circle"></i> Log New Tree
                </a>
            </div>

            <?php if (empty($trees)): ?>
                <div class="alert alert-info">No trees logged yet. <a href="<?php echo BASE_URL; ?>dashboard/add_tree.php">Add your first tree</a></div>
            <?php else: ?>
            <div class="row g-4">
                <?php foreach ($trees as $tree): ?>
                <div class="col-md-6 col-xl-4">
                    <div class="card tree-card h-100">
                        <img src="<?php echo BASE_URL; ?>uploads/trees/<?php echo sanitize($tree['tree_image']); ?>"
                             class="card-img-top" alt="Tree"
                             onerror="this.src='<?php echo BASE_URL; ?>assets/img/default_tree.svg'">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <h5 class="card-title"><?php echo sanitize($tree['tree_name']); ?></h5>
                                <?php echo statusBadge($tree['status']); ?>
                            </div>
                            <p class="text-muted small mb-1"><i class="bi bi-flower1"></i> <?php echo sanitize($tree['species']); ?></p>
                            <p class="text-muted small mb-1"><i class="bi bi-geo-alt"></i> <?php echo sanitize($tree['location']); ?></p>
                            <p class="text-muted small mb-1"><i class="bi bi-calendar"></i> <?php echo $tree['planted_date']; ?></p>
                            <p class="text-muted small"><i class="bi bi-cloud"></i> <?php echo $tree['co2_absorbed_kg']; ?> kg CO₂/yr</p>
                            <?php if ($tree['description']): ?>
                                <p class="small mt-2"><?php echo sanitize($tree['description']); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
