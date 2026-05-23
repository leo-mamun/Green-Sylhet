<?php
/**
 * test_db.php
 * Purpose: Quick database connection test (delete after use)
 * Open: http://localhost/Green%20Sylhet/setup/test_db.php
 */

$host = '127.0.0.1';
$ports = ['3307', '3306'];
$dbName = 'green_sylhet';
$user = 'root';
$pass = '';

echo '<h2>Database Connection Test</h2>';

foreach ($ports as $port) {
    echo "<p><strong>Trying port $port...</strong> ";
    try {
        $pdo = new PDO(
            "mysql:host=$host;port=$port;dbname=$dbName;charset=utf8mb4",
            $user,
            $pass,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
        echo '<span style="color:green">SUCCESS!</span></p>';
        echo '<p>Use in includes/config.php: <code>DB_PORT = \'' . $port . '\'</code></p>';

        // Check users table columns
        $cols = $pdo->query('SHOW COLUMNS FROM users')->fetchAll(PDO::FETCH_COLUMN);
        echo '<p>users table columns: ' . implode(', ', $cols) . '</p>';
        if (!in_array('full_name', $cols)) {
            echo '<p style="color:red"><b>Wrong table structure!</b> Re-import database/green_sylhet.sql (your table has old columns like "name" instead of "full_name").</p>';
        } else {
            echo '<p style="color:green">Table structure looks correct.</p>';
        }
        break;
    } catch (PDOException $e) {
        echo '<span style="color:red">FAILED: ' . htmlspecialchars($e->getMessage()) . '</span></p>';
    }
}

echo '<p><a href="../index.php">Back to Home</a></p>';
