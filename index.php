<?php
/**
 * index.php
 * Purpose: Landing / home page
 * Location: index.php (project root)
 */

require_once __DIR__ . '/includes/config.php';
checkRememberMe($pdo);

if (isset($_GET['deleted'])) {
    setFlash('success', 'Your account has been permanently deleted.');
}

$pageTitle = 'Home';
require_once __DIR__ . '/includes/header.php';
?>

<section class="hero-section text-center">
    <div class="container">
        <h1 class="display-4 fw-bold mb-3">
            <i class="bi bi-tree-fill"></i> <?php echo SITE_NAME; ?>
        </h1>
        <p class="lead mb-4"><?php echo SITE_TAGLINE; ?></p>
        <p class="mb-4 opacity-75">Track tree plantations, manage requests, and monitor CO₂ absorption in Sylhet.</p>
        <?php if (isLoggedIn()): ?>
            <a href="<?php echo BASE_URL; ?>dashboard/dashboard.php" class="btn btn-light btn-lg me-2">
                <i class="bi bi-speedometer2"></i> Go to Dashboard
            </a>
        <?php else: ?>
            <a href="<?php echo BASE_URL; ?>auth/register.php" class="btn btn-light btn-lg me-2">
                <i class="bi bi-person-plus"></i> Get Started
            </a>
            <a href="<?php echo BASE_URL; ?>auth/login.php" class="btn btn-outline-light btn-lg">
                <i class="bi bi-box-arrow-in-right"></i> Login
            </a>
        <?php endif; ?>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <h2 class="text-center text-forest mb-5">Key Features</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card stat-card h-100 text-center p-4">
                    <div class="stat-icon bg-success bg-opacity-10 text-success mx-auto mb-3">
                        <i class="bi bi-tree"></i>
                    </div>
                    <h5>Tree Logging</h5>
                    <p class="text-muted">Record every tree you plant with photos, species, and CO₂ data.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card h-100 text-center p-4">
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary mx-auto mb-3">
                        <i class="bi bi-send"></i>
                    </div>
                    <h5>Plantation Requests</h5>
                    <p class="text-muted">Request group plantation drives for schools, roads, and hills.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card h-100 text-center p-4">
                    <div class="stat-icon bg-warning bg-opacity-10 text-warning mx-auto mb-3">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <h5>Admin Approval</h5>
                    <p class="text-muted">Admins verify and approve tree records for accurate reporting.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
