<?php
/**
 * Setup Script: Payment Methods & Renewal Features
 * This script will create the necessary database tables and sample data
 */

require_once 'config.php';

echo "<!DOCTYPE html>
<html>
<head>
    <title>Setup Payment & Renewal Features - QuantumHost.cloud</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 1000px; margin: 50px auto; padding: 20px; background: #f5f5f5; }
        .success { color: green; font-weight: bold; padding: 10px; background: #d4edda; border-left: 4px solid #28a745; margin: 10px 0; }
        .error { color: red; font-weight: bold; padding: 10px; background: #f8d7da; border-left: 4px solid #dc3545; margin: 10px 0; }
        .info { color: #004085; padding: 10px; background: #d1ecf1; border-left: 4px solid #0057FF; margin: 10px 0; }
        .warning { color: #856404; padding: 10px; background: #fff3cd; border-left: 4px solid #FF7A00; margin: 10px 0; }
        h1 { color: #0057FF; }
        h2 { color: #FF7A00; margin-top: 30px; }
        .container { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        code { background: #f4f4f4; padding: 2px 5px; border-radius: 3px; font-family: monospace; }
    </style>
</head>
<body>
    <div class='container'>
    <h1>🚀 Setup Payment Methods & Renewal Features</h1>
    <p>This will add payment methods, renewal system, and payment history tracking to your QuantumHost platform.</p>
";

$errors = [];
$success_count = 0;

// Create payment_methods table
echo "<h2>📊 Creating Database Tables</h2>";

$create_payment_methods = "CREATE TABLE IF NOT EXISTS payment_methods (
    payment_method_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    card_type ENUM('visa', 'mastercard', 'amex', 'discover') NOT NULL,
    card_holder_name VARCHAR(100) NOT NULL,
    card_number_last4 VARCHAR(4) NOT NULL,
    card_number_encrypted VARCHAR(255) NOT NULL,
    expiry_month VARCHAR(2) NOT NULL,
    expiry_year VARCHAR(4) NOT NULL,
    is_default BOOLEAN DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if (mysqli_query($conn, $create_payment_methods)) {
    echo "<div class='success'>✓ Created payment_methods table</div>";
    $success_count++;
} else {
    if (strpos(mysqli_error($conn), 'already exists') === false) {
        echo "<div class='error'>✗ Failed to create payment_methods table: " . mysqli_error($conn) . "</div>";
        $errors[] = "payment_methods table";
    } else {
        echo "<div class='info'>ℹ payment_methods table already exists</div>";
    }
}

// Create renewals table
$create_renewals = "CREATE TABLE IF NOT EXISTS renewals (
    renewal_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    service_id INT UNSIGNED NOT NULL,
    user_id INT UNSIGNED NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    billing_cycle ENUM('monthly', 'yearly') NOT NULL DEFAULT 'monthly',
    payment_status ENUM('pending', 'paid', 'failed') NOT NULL DEFAULT 'pending',
    payment_link VARCHAR(255),
    payment_method_id INT UNSIGNED,
    old_expiry_date DATE,
    new_expiry_date DATE,
    processed_by INT UNSIGNED,
    processed_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (service_id) REFERENCES services(service_id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (payment_method_id) REFERENCES payment_methods(payment_method_id) ON DELETE SET NULL,
    FOREIGN KEY (processed_by) REFERENCES admin(admin_id) ON DELETE SET NULL,
    INDEX idx_service_id (service_id),
    INDEX idx_user_id (user_id),
    INDEX idx_payment_status (payment_status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if (mysqli_query($conn, $create_renewals)) {
    echo "<div class='success'>✓ Created renewals table</div>";
    $success_count++;
} else {
    if (strpos(mysqli_error($conn), 'already exists') === false) {
        echo "<div class='error'>✗ Failed to create renewals table: " . mysqli_error($conn) . "</div>";
        $errors[] = "renewals table";
    } else {
        echo "<div class='info'>ℹ renewals table already exists</div>";
    }
}

// Create payment_history table
$create_payment_history = "CREATE TABLE IF NOT EXISTS payment_history (
    payment_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    order_id INT UNSIGNED,
    renewal_id INT UNSIGNED,
    service_id INT UNSIGNED,
    amount DECIMAL(10, 2) NOT NULL,
    payment_type ENUM('order', 'renewal') NOT NULL,
    payment_method VARCHAR(50),
    transaction_id VARCHAR(100),
    status ENUM('pending', 'completed', 'failed', 'refunded') NOT NULL DEFAULT 'pending',
    payment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE SET NULL,
    FOREIGN KEY (renewal_id) REFERENCES renewals(renewal_id) ON DELETE SET NULL,
    FOREIGN KEY (service_id) REFERENCES services(service_id) ON DELETE SET NULL,
    INDEX idx_user_id (user_id),
    INDEX idx_payment_date (payment_date),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if (mysqli_query($conn, $create_payment_history)) {
    echo "<div class='success'>✓ Created payment_history table</div>";
    $success_count++;
} else {
    if (strpos(mysqli_error($conn), 'already exists') === false) {
        echo "<div class='error'>✗ Failed to create payment_history table: " . mysqli_error($conn) . "</div>";
        $errors[] = "payment_history table";
    } else {
        echo "<div class='info'>ℹ payment_history table already exists</div>";
    }
}

// Add sample payment methods
echo "<h2>💳 Adding Sample Payment Methods</h2>";

// For user@example.com
$user1_query = "SELECT user_id FROM users WHERE email = 'user@example.com' LIMIT 1";
$user1_result = mysqli_query($conn, $user1_query);
if ($user1 = mysqli_fetch_assoc($user1_result)) {
    $check_pm1 = mysqli_query($conn, "SELECT payment_method_id FROM payment_methods WHERE user_id = {$user1['user_id']} LIMIT 1");
    if (mysqli_num_rows($check_pm1) == 0) {
        $insert_pm1 = "INSERT INTO payment_methods (user_id, card_type, card_holder_name, card_number_last4, card_number_encrypted, expiry_month, expiry_year, is_default) 
                       VALUES ({$user1['user_id']}, 'visa', 'John Doe', '4242', 'ENC_" . md5('demo_card_1') . "', '12', '2026', 1)";
        if (mysqli_query($conn, $insert_pm1)) {
            echo "<div class='success'>✓ Added payment method for user@example.com</div>";
            $success_count++;
        }
    } else {
        echo "<div class='info'>ℹ Payment method already exists for user@example.com</div>";
    }
}

// For anudhmadawala@gmail.com
$user2_query = "SELECT user_id FROM users WHERE email = 'anudhmadawala@gmail.com' LIMIT 1";
$user2_result = mysqli_query($conn, $user2_query);
if ($user2 = mysqli_fetch_assoc($user2_result)) {
    $check_pm2 = mysqli_query($conn, "SELECT payment_method_id FROM payment_methods WHERE user_id = {$user2['user_id']} LIMIT 1");
    if (mysqli_num_rows($check_pm2) == 0) {
        $insert_pm2 = "INSERT INTO payment_methods (user_id, card_type, card_holder_name, card_number_last4, card_number_encrypted, expiry_month, expiry_year, is_default) 
                       VALUES ({$user2['user_id']}, 'mastercard', 'Anudh Madawala', '5555', 'ENC_" . md5('demo_card_2') . "', '09', '2027', 1)";
        if (mysqli_query($conn, $insert_pm2)) {
            echo "<div class='success'>✓ Added payment method for anudhmadawala@gmail.com</div>";
            $success_count++;
        }
    } else {
        echo "<div class='info'>ℹ Payment method already exists for anudhmadawala@gmail.com</div>";
    }
}

// Populate payment history from existing orders
echo "<h2>📜 Populating Payment History</h2>";

$check_history = mysqli_query($conn, "SELECT COUNT(*) as count FROM payment_history");
$history_count = mysqli_fetch_assoc($check_history)['count'];

if ($history_count == 0) {
    $populate_history = "INSERT INTO payment_history (user_id, order_id, service_id, amount, payment_type, payment_method, status, payment_date)
                         SELECT o.user_id, o.order_id, s.service_id, o.amount, 'order', 'Credit Card', 
                                CASE WHEN o.payment_status = 'paid' THEN 'completed' ELSE 'pending' END,
                                o.created_at
                         FROM orders o
                         LEFT JOIN services s ON o.order_id = s.order_id
                         WHERE o.payment_status = 'paid'";
    
    if (mysqli_query($conn, $populate_history)) {
        $inserted = mysqli_affected_rows($conn);
        echo "<div class='success'>✓ Populated payment history with $inserted records from existing orders</div>";
        $success_count++;
    } else {
        echo "<div class='error'>✗ Failed to populate payment history: " . mysqli_error($conn) . "</div>";
    }
} else {
    echo "<div class='info'>ℹ Payment history already has $history_count records</div>";
}

// Summary
echo "<h2>📋 Summary</h2>";

if (count($errors) == 0) {
    echo "<div class='success'>";
    echo "<h3>✅ Setup Completed Successfully!</h3>";
    echo "<p><strong>Total operations: $success_count</strong></p>";
    echo "<h4>New Features Added:</h4>";
    echo "<ul>";
    echo "<li>✓ Payment Methods Management - Users can save credit/debit cards</li>";
    echo "<li>✓ Service Renewal System - Users can request renewals</li>";
    echo "<li>✓ Payment History Tracking - Complete payment records</li>";
    echo "<li>✓ Admin Renewal Processing - Admins can process renewal payments</li>";
    echo "</ul>";
    echo "</div>";
    
    echo "<div class='info'>";
    echo "<h4>📍 New Pages Available:</h4>";
    echo "<ul>";
    echo "<li><strong>User Pages:</strong>";
    echo "<ul>";
    echo "<li><a href='dashboard.php'>Dashboard</a> - Now shows payment history</li>";
    echo "<li><a href='payment-methods.php'>Payment Methods</a> - Manage saved cards</li>";
    echo "<li><a href='my-services.php'>My Services</a> - Now has Renew button</li>";
    echo "<li><a href='renew-service.php'>Renew Service</a> - Request service renewal</li>";
    echo "</ul>";
    echo "</li>";
    echo "<li><strong>Admin Pages:</strong>";
    echo "<ul>";
    echo "<li><a href='admin/renewals.php'>Renewals</a> - Process renewal requests</li>";
    echo "</ul>";
    echo "</li>";
    echo "</ul>";
    echo "</div>";
    
    echo "<div class='warning'>";
    echo "<h4>⚠ IMPORTANT:</h4>";
    echo "<ul>";
    echo "<li>Delete this file (<code>setup_payment_renewal_features.php</code>) after use for security!</li>";
    echo "<li>Card numbers are encrypted for demo purposes - implement proper PCI-DSS compliant encryption in production</li>";
    echo "<li>Payment links are dummy URLs - integrate real payment gateway in production</li>";
    echo "</ul>";
    echo "</div>";
    
    echo "<div class='info'>";
    echo "<h4>🎯 How It Works:</h4>";
    echo "<ol>";
    echo "<li><strong>User saves payment method</strong> - Go to Payment Methods page</li>";
    echo "<li><strong>User requests renewal</strong> - Click Renew on active service</li>";
    echo "<li><strong>System sends payment link</strong> - Email with payment instructions</li>";
    echo "<li><strong>User completes payment</strong> - Via payment link</li>";
    echo "<li><strong>Admin processes renewal</strong> - Confirms payment and extends service</li>";
    echo "<li><strong>Service automatically renewed</strong> - Expiry date updated</li>";
    echo "</ol>";
    echo "</div>";
    
} else {
    echo "<div class='error'>";
    echo "<h3>⚠ Some Errors Occurred</h3>";
    echo "<p>Failed to create/update:</p>";
    echo "<ul>";
    foreach ($errors as $error) {
        echo "<li>$error</li>";
    }
    echo "</ul>";
    echo "</div>";
}

echo "<div style='margin-top: 30px; text-align: center;'>";
echo "<a href='dashboard.php' class='btn' style='background: #0057FF; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; display: inline-block; margin: 5px;'>Go to Dashboard</a>";
echo "<a href='admin/renewals.php' class='btn' style='background: #FF7A00; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; display: inline-block; margin: 5px;'>Admin Renewals</a>";
echo "</div>";

echo "</div></body></html>";
?>
