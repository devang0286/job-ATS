<?php
// ============================================================
// Database Configuration
// ============================================================
define('DB_HOST', 'localhost');
define('DB_USER', 'root');       // Default XAMPP username
define('DB_PASS', '');           // Default XAMPP password (empty)
define('DB_NAME', 'jat_system');

// Create connection
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if (!$conn) {
    die("<h3 style='color:red;font-family:sans-serif;padding:20px;'>
        ⚠️ Database Connection Failed: " . mysqli_connect_error() . "
        <br><small>Make sure XAMPP MySQL is running and you have imported jat_system.sql</small>
    </h3>");
}

// Set charset to UTF-8
mysqli_set_charset($conn, 'utf8mb4');
?>
