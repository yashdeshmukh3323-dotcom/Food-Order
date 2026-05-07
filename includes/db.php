<?php
/**
 * Database Configuration and Connection
 * Provides secure database connection with error handling
 */

// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'food_order');

// Create database connection
function getDBConnection() {
    static $conn = null;

    if ($conn === null) {
        try {
            $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

            // Check connection
            if ($conn->connect_error) {
                throw new Exception("Database connection failed: " . $conn->connect_error);
            }

            // Set charset to prevent encoding issues
            $conn->set_charset("utf8mb4");

        } catch (Exception $e) {
            error_log("Database connection error: " . $e->getMessage());
            die("Database connection failed. Please try again later.");
        }
    }

    return $conn;
}

// Close database connection
function closeDBConnection($conn = null) {
    if ($conn !== null) {
        $conn->close();
    } else {
        global $conn;
        if (isset($conn) && $conn !== null) {
            $conn->close();
        }
    }
}

// Sanitize input data
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Get global connection for backward compatibility
$conn = getDBConnection();
?>