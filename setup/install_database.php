<?php
/**
 * install_database.php
 * Purpose: One-click install/fix database (run once in browser)
 * Open: http://localhost/Green%20Sylhet/setup/install_database.php
 * DELETE this file after successful install!
 */

require_once __DIR__ . '/../includes/config.php';

$messages = [];
$errors = [];

try {
    // Read SQL file
    $sqlFile = __DIR__ . '/../database/green_sylhet.sql';
    if (!file_exists($sqlFile)) {
        throw new Exception('SQL file not found: database/green_sylhet.sql');
    }

    $sql = file_get_contents($sqlFile);

    // Remove single-line comments
    $sql = preg_replace('/--[^\r\n]*/', '', $sql);

    // Split into statements
    $statements = array_filter(array_map('trim', explode(';', $sql)));

    foreach ($statements as $statement) {
        if ($statement === '') {
            continue;
        }
        $pdo->exec($statement);
    }

    $messages[] = 'Database installed successfully!';
    $messages[] = 'All tables created with correct columns.';

    // Verify users table
    $cols = $pdo->query('SHOW COLUMNS FROM users')->fetchAll(PDO::FETCH_COLUMN);
    if (in_array('username', $cols) && in_array('full_name', $cols)) {
        $messages[] = 'users table OK: ' . implode(', ', $cols);
    } else {
        $errors[] = 'users table still wrong. Contact support.';
    }

    $count = $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
    $messages[] = "Sample users loaded: $count accounts.";

} catch (Exception $e) {
    $errors[] = $e->getMessage();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Install Database - Green Sylhet</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-5">
<div class="container" style="max-width:600px">
    <div class="card shadow">
        <div class="card-body p-4">
            <h3 class="text-success mb-3">Green Sylhet – Database Install</h3>

            <?php foreach ($messages as $msg): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($msg); ?></div>
            <?php endforeach; ?>

            <?php foreach ($errors as $err): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($err); ?></div>
            <?php endforeach; ?>

            <?php if (empty($errors)): ?>
                <h5>Login Credentials:</h5>
                <table class="table table-sm">
                    <tr><td>Admin</td><td>admin@greensylhet.com</td><td>Admin@1234</td></tr>
                    <tr><td>User</td><td>karim@email.com</td><td>User@1234</td></tr>
                </table>
                <a href="<?php echo BASE_URL; ?>auth/login.php" class="btn btn-success">Go to Login</a>
                <p class="text-danger small mt-3 mb-0"><b>Security:</b> Delete setup/install_database.php after use!</p>
            <?php else: ?>
                <p>Check MySQL is running and DB_PORT in includes/config.php (currently <?php echo DB_PORT; ?>).</p>
                <a href="test_db.php" class="btn btn-outline-secondary">Test Connection</a>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>
