<?php
/**
 * Database Configuration File
 * Uses PHP Data Objects (PDO) for secure database connection
 * Wait, the user specifically requested: "MySQLi (Prepared Statements)"
 * So I will use mysqli object-oriented approach.
 */

define('DB_HOST', 'localhost');
define('DB_USER', 'root'); // Change this based on your local environment
define('DB_PASS', '');     // Change this based on your local environment
define('DB_NAME', 'user_management');

// Enable error reporting for mysqli
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    // Create a new MySQLi connection
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    // Set charset to ensure proper encoding
    $conn->set_charset("utf8mb4");

} catch (Exception $e) {
    // If there is an error in connection, display error and stop execution
    die("Database Connection Failed: " . $e->getMessage());
}
?>
