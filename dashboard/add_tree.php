<?php
/**
 * add_tree.php
 * Purpose: Log a new tree plantation
 * Location: dashboard/add_tree.php
 */

require_once __DIR__ . '/../includes/config.php';
requireLogin();

$errors = [];
$userId = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $treeName  = sanitize($_POST['tree_name'] ?? '');
    $species   = sanitize($_POST['species'] ?? '');
    $location  = sanitize($_POST['location'] ?? '');
    $date      = sanitize($_POST['planted_date'] ?? '');
    $co2       = floatval($_POST['co2_absorbed'] ?? 0);
    $desc      = sanitize($_POST['description'] ?? '');

    if (empty($treeName)) $errors[] = 'Tree name is required.';
    if (empty($species)) $errors[] = 'Species is required.';
    if (empty($location)) $errors[] = 'Location is required.';
    if (empty($date)) $errors[] = 'Planted date is required.';

    $treeImage = 'default_tree.png';
    if (!empty($_FILES['tree_image']['name'])) {
        $upload = uploadImage($_FILES['tree_image'], UPLOAD_TREES, 'tree');
        if ($upload['success']) {
            $treeImage = $upload['filename'];
        } else {
            $errors[] = $upload['message'];
        }
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare('INSERT INTO trees (user_id, tree_name, species, location, planted_date, tree_image, description, co2_absorbed_kg) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([$userId, $treeName, $species, $location, $date, $treeImage, $desc, $co2]);

        logActivity($pdo, $userId, 'add_tree', "Logged new tree: $treeName");
        setFlash('success', 'Tree logged successfully! Waiting for admin approval.');
        header('Location: ' . BASE_URL . 'dashboard/my_trees.php');
        exit;
    }
}

$pageTitle = 'Log New Tree';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container-fluid">
    <div class="row">
        <?php require_once __DIR__ . '/../includes/sidebar.php'; ?>
        <div class="col-lg-9 col-xl-10 p-4">
            <h3 class="text-forest mb-4">Log a New Tree</h3>

            <?php foreach ($errors as $err): ?>
                <div class="alert alert-danger"><?php echo $err; ?></div>
            <?php endforeach; ?>

            <div class="card">
                <div class="card-body p-4">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tree Name *</label>
                                <input type="text" name="tree_name" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Species *</label>
                                <input type="text" name="species" class="form-control" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Location *</label>
                            <input type="text" name="location" class="form-control" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Planted Date *</label>
                                <input type="date" name="planted_date" class="form-control" required
                                       max="<?php echo date('Y-m-d'); ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">CO₂ Absorbed (kg/year)</label>
                                <input type="number" name="co2_absorbed" class="form-control" step="0.01" min="0" value="0">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tree Image</label>
                            <input type="file" name="tree_image" class="form-control image-upload"
                                   data-preview="treePreview" accept="image/*">
                            <img id="treePreview" class="img-preview mt-2" alt="Preview">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="3"></textarea>
                        </div>
                        <button type="submit" class="btn btn-success">Submit Tree</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
