<?php
// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Session initialization (Must be first)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'event_booking');

// Establishing connection
try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
} catch (Exception $e) {
    die("Database Connection Error: " . $e->getMessage());
}

// Site settings
define('SITE_NAME', 'EventFlow');
define('BASE_URL', 'http://localhost/event-booking');
?>
