<?php
require_once 'includes/config.php';

// SQL to ensure admin user exists and reset password to 'admin'
$email = 'admin@example.com';
$password = password_hash('admin', PASSWORD_DEFAULT);
$name = 'System Admin';
$role = 'admin';

// Clear existing admin to avoid unique constraint issues
$conn->query("DELETE FROM users WHERE email = '$email'");

// Fresh Insert
$stmt = $conn->prepare("INSERT INTO users (full_name, email, password, role) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $name, $email, $password, $role);

echo "<h1>EventFlow Admin Reset Tool</h1>";

if ($stmt->execute()) {
    echo "<p style='color: green; font-weight: bold;'>SUCCESS: Admin account has been reset!</p>";
    echo "<ul>
            <li><strong>Email:</strong> admin@example.com</li>
            <li><strong>Password:</strong> admin</li>
          </ul>";
    echo "<a href='login.php' style='display: inline-block; padding: 10px 20px; background: #6366f1; color: white; border-radius: 5px; text-decoration: none;'>Go to Login Page</a>";
} else {
    echo "<p style='color: red;'>ERROR: " . $conn->error . "</p>";
}
?>
