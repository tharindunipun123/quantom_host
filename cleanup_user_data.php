<?php
/**
 * Cleanup Script - Remove existing data for anudhmadawala@gmail.com
 * Run this before running setup_usd_and_history.php again
 */

require_once 'config.php';

echo "<!DOCTYPE html>
<html>
<head>
    <title>Cleanup User Data - QuantumHost.cloud</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 50px auto; padding: 20px; background: #f5f5f5; }
        .success { color: green; font-weight: bold; padding: 10px; background: #d4edda; border-left: 4px solid #28a745; margin: 10px 0; }
        .error { color: red; font-weight: bold; padding: 10px; background: #f8d7da; border-left: 4px solid #dc3545; margin: 10px 0; }
        .info { color: #004085; padding: 10px; background: #d1ecf1; border-left: 4px solid #0057FF; margin: 10px 0; }
        .warning { color: #856404; padding: 10px; background: #fff3cd; border-left: 4px solid #FF7A00; margin: 10px 0; }
        h1 { color: #0057FF; }
        h2 { color: #FF7A00; margin-top: 30px; }
        .container { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
    <div class='container'>
    <h1>🧹 Cleanup User Data</h1>
    <p>This will remove all existing data for anudhmadawala@gmail.com so you can run the setup script fresh.</p>
";

$email = 'anudhmadawala@gmail.com';
$deleted_count = 0;

// Get user ID
$user_query = "SELECT user_id FROM users WHERE email = '$email'";
$user_result = mysqli_query($conn, $user_query);

if ($user_data = mysqli_fetch_assoc($user_result)) {
    $user_id = $user_data['user_id'];
    
    echo "<div class='info'>Found user: $email (ID: $user_id)</div>";
    echo "<h2>Deleting Data...</h2>";
    
    // Delete payment history
    $delete_payment_history = "DELETE FROM payment_history WHERE user_id = $user_id";
    if (mysqli_query($conn, $delete_payment_history)) {
        $count = mysqli_affected_rows($conn);
        echo "<div class='success'>✓ Deleted $count payment history records</div>";
        $deleted_count += $count;
    }
    
    // Delete renewals
    $delete_renewals = "DELETE FROM renewals WHERE user_id = $user_id";
    if (mysqli_query($conn, $delete_renewals)) {
        $count = mysqli_affected_rows($conn);
        echo "<div class='success'>✓ Deleted $count renewal records</div>";
        $deleted_count += $count;
    }
    
    // Delete payment methods
    $delete_payment_methods = "DELETE FROM payment_methods WHERE user_id = $user_id";
    if (mysqli_query($conn, $delete_payment_methods)) {
        $count = mysqli_affected_rows($conn);
        echo "<div class='success'>✓ Deleted $count payment methods</div>";
        $deleted_count += $count;
    }
    
    // Delete services (this will cascade to related records)
    $delete_services = "DELETE FROM services WHERE user_id = $user_id";
    if (mysqli_query($conn, $delete_services)) {
        $count = mysqli_affected_rows($conn);
        echo "<div class='success'>✓ Deleted $count services</div>";
        $deleted_count += $count;
    }
    
    // Delete order items (via orders)
    $delete_order_items = "DELETE FROM order_items WHERE order_id IN (SELECT order_id FROM orders WHERE user_id = $user_id)";
    if (mysqli_query($conn, $delete_order_items)) {
        $count = mysqli_affected_rows($conn);
        echo "<div class='success'>✓ Deleted $count order items</div>";
        $deleted_count += $count;
    }
    
    // Delete orders
    $delete_orders = "DELETE FROM orders WHERE user_id = $user_id";
    if (mysqli_query($conn, $delete_orders)) {
        $count = mysqli_affected_rows($conn);
        echo "<div class='success'>✓ Deleted $count orders</div>";
        $deleted_count += $count;
    }
    
    // Delete cart items
    $delete_cart = "DELETE FROM cart WHERE user_id = $user_id";
    if (mysqli_query($conn, $delete_cart)) {
        $count = mysqli_affected_rows($conn);
        echo "<div class='success'>✓ Deleted $count cart items</div>";
        $deleted_count += $count;
    }
    
    // Optionally delete the user (uncomment if you want to recreate the user)
    // $delete_user = "DELETE FROM users WHERE user_id = $user_id";
    // if (mysqli_query($conn, $delete_user)) {
    //     echo "<div class='success'>✓ Deleted user account</div>";
    //     $deleted_count++;
    // }
    
    echo "<h2>✅ Cleanup Complete</h2>";
    echo "<div class='success'>";
    echo "<h3>Successfully cleaned up data for $email</h3>";
    echo "<p><strong>Total records deleted: $deleted_count</strong></p>";
    echo "<p>You can now run the setup script again to create fresh data.</p>";
    echo "</div>";
    
    echo "<div class='info'>";
    echo "<h4>Next Steps:</h4>";
    echo "<ol>";
    echo "<li>Run <a href='setup_usd_and_history.php'>setup_usd_and_history.php</a> to create fresh data</li>";
    echo "<li>Delete this cleanup file for security</li>";
    echo "</ol>";
    echo "</div>";
    
} else {
    echo "<div class='info'>User $email not found. Nothing to clean up.</div>";
}

echo "<div class='warning'>";
echo "<strong>⚠ IMPORTANT:</strong> Delete this file (<code>cleanup_user_data.php</code>) after use!";
echo "</div>";

echo "</div></body></html>";
?>
