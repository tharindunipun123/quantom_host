<?php
// Generate password hashes for admin and user accounts

echo "<h2>Password Hash Generator</h2>";

// Admin password: admin123
$admin_password = 'admin123';
$admin_hash = password_hash($admin_password, PASSWORD_DEFAULT);

echo "<h3>Admin Account</h3>";
echo "<strong>Username:</strong> admin<br>";
echo "<strong>Password:</strong> admin123<br>";
echo "<strong>Hash:</strong> " . $admin_hash . "<br><br>";

// User password: password123
$user_password = 'password123';
$user_hash = password_hash($user_password, PASSWORD_DEFAULT);

echo "<h3>User Account</h3>";
echo "<strong>Email:</strong> user@example.com<br>";
echo "<strong>Password:</strong> password123<br>";
echo "<strong>Hash:</strong> " . $user_hash . "<br><br>";

echo "<hr>";
echo "<h3>SQL Update Queries:</h3>";
echo "<pre>";
echo "-- Update admin password\n";
echo "UPDATE admin SET password = '$admin_hash' WHERE username = 'admin';\n\n";
echo "-- Update user password\n";
echo "UPDATE users SET password = '$user_hash' WHERE email = 'user@example.com';\n";
echo "</pre>";

echo "<hr>";
echo "<h3>Quick Fix:</h3>";
echo "<p>Run these queries in phpMyAdmin or execute the update below:</p>";

// Auto-update if database connection exists
if (file_exists('config.php')) {
    require_once 'config.php';
    
    // Update admin password
    $update_admin = "UPDATE admin SET password = '$admin_hash' WHERE username = 'admin'";
    if (mysqli_query($conn, $update_admin)) {
        echo "<div style='color: green; font-weight: bold;'>✓ Admin password updated successfully!</div>";
    } else {
        echo "<div style='color: red;'>✗ Failed to update admin password: " . mysqli_error($conn) . "</div>";
    }
    
    // Update user password
    $update_user = "UPDATE users SET password = '$user_hash' WHERE email = 'user@example.com'";
    if (mysqli_query($conn, $update_user)) {
        echo "<div style='color: green; font-weight: bold;'>✓ User password updated successfully!</div>";
    } else {
        echo "<div style='color: red;'>✗ Failed to update user password: " . mysqli_error($conn) . "</div>";
    }
    
    echo "<br><p><strong>You can now login with:</strong></p>";
    echo "<p>Admin - Username: <strong>admin</strong>, Password: <strong>admin123</strong></p>";
    echo "<p>User - Email: <strong>user@example.com</strong>, Password: <strong>password123</strong></p>";
    
    echo "<br><p style='color: red;'><strong>IMPORTANT:</strong> Delete this file (generate_password.php) after use for security!</p>";
}
?>
