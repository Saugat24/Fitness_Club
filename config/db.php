<?php
// Database Configuration and Connection

define('DB_HOST', 'localhost');
define('DB_NAME', 'np03cs4a240094');
define('DB_USER', 'np03cs4a240094');
define('DB_PASS', 'dmZSqfIEIj');

// Create PDO connection with error handling
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    error_log("Database Connection Error: " . $e->getMessage());
    die("Database connection failed");
}

// Auto-update expired memberships (runs once per session per day)
if (!isset($_SESSION['expiry_checked']) || $_SESSION['expiry_checked'] < date('Y-m-d')) {
    $pdo->exec("UPDATE members SET status = 'Expired' WHERE membership_expiry < CURDATE() AND status != 'Expired'");
    $_SESSION['expiry_checked'] = date('Y-m-d');
}
?>