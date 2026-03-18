<?php
require_once 'config.php';

/**
 * Checks if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

/**
 * Checks if logged in user is admin
 */
function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

/**
 * Redirect helpers
 */
function redirect($path) {
    header("Location: " . $path);
    exit();
}

/**
 * Generate unique ticket code
 */
function generateTicketCode($length = 12) {
    $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $code = '';
    for ($i = 0; $i < $length; $i++) {
        $code .= $characters[rand(0, strlen($characters) - 1)];
    }
    return 'EF-' . $code;
}

/**
 * Formats currency
 */
function formatCurrency($amount) {
    return '$' . number_format($amount, 2);
}

/**
 * Gets user details
 */
function getUserDetails($user_id) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

/**
 * Updates available seats for an event
 */
function updateAvailableSeats($event_id, $change) {
    global $conn;
    $stmt = $conn->prepare("UPDATE events SET available_seats = available_seats + ? WHERE id = ?");
    $stmt->bind_param("ii", $change, $event_id);
    return $stmt->execute();
}
?>
