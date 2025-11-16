<?php
// Database Configuration
// Update these values when you import the database to your local AMPPS

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', 'mysql');
define('DB_NAME', 'smartvest_db');

// Global variable to track database connection status
$db_connected = false;
$db_error_message = '';

// Database Connection with Error Handling
try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    // Check connection
    if ($conn->connect_error) {
        throw new Exception("Connection failed: " . $conn->connect_error);
    }
    
    // Set charset to utf8mb4
    $conn->set_charset("utf8mb4");
    $db_connected = true;
    
} catch (Exception $e) {
    // Database connection failed - UI will still load with error message
    $db_connected = false;
    $db_error_message = "Database Connection Required: Please import database.sql into your phpMyAdmin first.";
    $conn = null;
}

// Function to check if database is connected
function is_db_connected() {
    global $db_connected;
    return $db_connected;
}

// Function to get database error message
function get_db_error() {
    global $db_error_message;
    return $db_error_message;
}
?>
