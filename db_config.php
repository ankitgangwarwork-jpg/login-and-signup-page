<?php
// ===== db_config.php =====
// Yahan apni MySQL details daalen

define('DB_HOST', 'localhost');
define('DB_USER', 'root');         // apna MySQL username
define('DB_PASS', '');             // apna MySQL password
define('DB_NAME', 'auth_system');  // database ka naam

// Database connection banao
function getConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $conn->set_charset("utf8mb4");
    return $conn;
}
?>
