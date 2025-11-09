<?php
/**
 * Password Fix Script
 * This script updates the admin and user passwords to the correct hashes
 * Run this once after importing the database
 */

require_once 'config.php';

echo "<!DOCTYPE html>
<html>
<head>
    <title>Fix Passwords - QuantumHost.cloud</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 50px auto; padding: 20px; }
        .success { color: green; font-weight: bold; padding: 10px; background: #d4edda; border: 1px solid #c3e6cb; margin: 10px 0; }
        .error { color: red; font-weight: bold; padding: 10px; background: #f8d7da; border: 1px solid #f5c6cb; margin: 10px 0; }
        .info { color: #004085; padding: 10px; background: #d1ecf1; border: 1px solid #bee5eb; margin: 10px 0; }
        .warning { color: #856404; padding: 10px; background: #fff3cd; border: 1px solid #ffeaa7; margin: 10px 0; }
        h1 { color: #0057FF; }
        h2 { color: #FF7A00; }
        code { background: #f4f4f4; padding: 2px 5px; border-radius: 3px; }
    </style>
</head>
<body>
    <h1>🔧 Password Fix Script</h1>
    <p>This script will update the admin and user passwords to work correctly.</p>
";

// Generate correct password hashes
$admin_password = 'admin123';
$admin_hash = password_hash($admin_password, PASSWORD_DEFAULT);

$user_password = 'password123';
$user_hash = password_hash($user_password, PASSWORD_DEFAULT);

$errors = 0;
$success = 0;

// Update admin password
echo "<h2>Updating Admin Password...</h2>";
$update_admin = "UPDATE admin SET password = '" . mysqli_real_escape_string($conn, $admin_hash) . "' WHERE username = 'admin'";
if (mysqli_query($conn, $update_admin)) {
    if (mysqli_affected_rows($conn) > 0) {
        echo "<div class='success'>✓ Admin password updated successfully!</div>";
        $success++;
    } else {
        echo "<div class='info'>ℹ Admin password was already correct or admin user doesn't exist.</div>";
    }
} else {
    echo "<div class='error'>✗ Failed to update admin password: " . mysqli_error($conn) . "</div>";
    $errors++;
}

// Update user password
echo "<h2>Updating User Password...</h2>";
$update_user = "UPDATE users SET password = '" . mysqli_real_escape_string($conn, $user_hash) . "' WHERE email = 'user@example.com'";
if (mysqli_query($conn, $update_user)) {
    if (mysqli_affected_rows($conn) > 0) {
        echo "<div class='success'>✓ User password updated successfully!</div>";
        $success++;
    } else {
        echo "<div class='info'>ℹ User password was already correct or user doesn't exist.</div>";
    }
} else {
    echo "<div class='error'>✗ Failed to update user password: " . mysqli_error($conn) . "</div>";
    $errors++;
}

// Verify admin login
echo "<h2>Verifying Admin Login...</h2>";
$verify_admin = "SELECT admin_id, username, password FROM admin WHERE username = 'admin'";
$result = mysqli_query($conn, $verify_admin);
if ($result && mysqli_num_rows($result) == 1) {
    $admin = mysqli_fetch_assoc($result);
    if (password_verify('admin123', $admin['password'])) {
        echo "<div class='success'>✓ Admin login verification successful! Password 'admin123' works correctly.</div>";
    } else {
        echo "<div class='error'>✗ Admin login verification failed! Password doesn't match.</div>";
        $errors++;
    }
} else {
    echo "<div class='error'>✗ Admin user not found in database!</div>";
    $errors++;
}

// Verify user login
echo "<h2>Verifying User Login...</h2>";
$verify_user = "SELECT user_id, name, email, password FROM users WHERE email = 'user@example.com'";
$result = mysqli_query($conn, $verify_user);
if ($result && mysqli_num_rows($result) == 1) {
    $user = mysqli_fetch_assoc($result);
    if (password_verify('password123', $user['password'])) {
        echo "<div class='success'>✓ User login verification successful! Password 'password123' works correctly.</div>";
    } else {
        echo "<div class='error'>✗ User login verification failed! Password doesn't match.</div>";
        $errors++;
    }
} else {
    echo "<div class='error'>✗ User not found in database!</div>";
    $errors++;
}

// Summary
echo "<hr>";
echo "<h2>Summary</h2>";
if ($errors == 0) {
    echo "<div class='success'>";
    echo "<h3>✓ All passwords fixed successfully!</h3>";
    echo "<p>You can now login with these credentials:</p>";
    echo "<p><strong>Admin Panel:</strong> <a href='admin/login.php'>http://localhost/webhost/admin/login.php</a><br>";
    echo "Username: <code>admin</code><br>";
    echo "Password: <code>admin123</code></p>";
    echo "<p><strong>Customer Portal:</strong> <a href='login.php'>http://localhost/webhost/login.php</a><br>";
    echo "Email: <code>user@example.com</code><br>";
    echo "Password: <code>password123</code></p>";
    echo "</div>";
    
    echo "<div class='warning'>";
    echo "<strong>⚠ IMPORTANT SECURITY NOTICE:</strong><br>";
    echo "Please delete this file (<code>fix_passwords.php</code>) immediately after use!<br>";
    echo "Keeping this file on your server is a security risk.";
    echo "</div>";
} else {
    echo "<div class='error'>";
    echo "<h3>✗ Some errors occurred ($errors errors)</h3>";
    echo "<p>Please check the error messages above and try again.</p>";
    echo "</div>";
}

echo "</body></html>";
?>
