<?php
/**
 * sidebar.php
 * Purpose: Dashboard sidebar navigation
 * Location: includes/sidebar.php
 */
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<div class="col-lg-3 col-xl-2 sidebar bg-forest text-white p-0 min-vh-100">
    <div class="p-3 border-bottom border-white border-opacity-25">
        <h5 class="mb-0"><i class="bi bi-tree-fill"></i> Menu</h5>
    </div>
    <nav class="nav flex-column p-2">
        <a class="nav-link <?php echo $currentPage === 'dashboard.php' ? 'active' : ''; ?>"
           href="<?php echo BASE_URL; ?>dashboard/dashboard.php">
            <i class="bi bi-speedometer2 me-2"></i>Dashboard
        </a>
        <a class="nav-link <?php echo $currentPage === 'add_tree.php' ? 'active' : ''; ?>"
           href="<?php echo BASE_URL; ?>dashboard/add_tree.php">
            <i class="bi bi-plus-circle me-2"></i>Log New Tree
        </a>
        <a class="nav-link <?php echo $currentPage === 'my_trees.php' ? 'active' : ''; ?>"
           href="<?php echo BASE_URL; ?>dashboard/my_trees.php">
            <i class="bi bi-grid me-2"></i>My Trees
        </a>
        <a class="nav-link <?php echo $currentPage === 'plantation_request.php' ? 'active' : ''; ?>"
           href="<?php echo BASE_URL; ?>dashboard/plantation_request.php">
            <i class="bi bi-send me-2"></i>Plantation Request
        </a>
        <a class="nav-link <?php echo $currentPage === 'profile.php' || $currentPage === 'edit_profile.php' ? 'active' : ''; ?>"
           href="<?php echo BASE_URL; ?>dashboard/profile.php">
            <i class="bi bi-person me-2"></i>Profile
        </a>
        <a class="nav-link <?php echo $currentPage === 'activity_log.php' ? 'active' : ''; ?>"
           href="<?php echo BASE_URL; ?>dashboard/activity_log.php">
            <i class="bi bi-clock-history me-2"></i>Activity & Login
        </a>
        <?php if ($_SESSION['role'] === 'admin'): ?>
        <hr class="border-white border-opacity-25 mx-2">
        <a class="nav-link <?php echo $currentPage === 'admin_dashboard.php' ? 'active' : ''; ?>"
           href="<?php echo BASE_URL; ?>admin/admin_dashboard.php">
            <i class="bi bi-shield-lock me-2"></i>Admin Panel
        </a>
        <?php endif; ?>
        <hr class="border-white border-opacity-25 mx-2">
        <a class="nav-link text-warning" href="<?php echo BASE_URL; ?>auth/logout.php">
            <i class="bi bi-box-arrow-right me-2"></i>Logout
        </a>
    </nav>
</div>
