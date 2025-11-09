<?php
/**
 * Setup Script: USD Pricing + Historical Purchase Data
 * This script will:
 * 1. Update all VPS plans to USD pricing
 * 2. Add historical purchase data for anudhmadawala@gmail.com
 */

require_once 'config.php';

echo "<!DOCTYPE html>
<html>
<head>
    <title>Setup USD & Historical Data - QuantumHost.cloud</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 900px; margin: 50px auto; padding: 20px; background: #f5f5f5; }
        .success { color: green; font-weight: bold; padding: 10px; background: #d4edda; border-left: 4px solid #28a745; margin: 10px 0; }
        .error { color: red; font-weight: bold; padding: 10px; background: #f8d7da; border-left: 4px solid #dc3545; margin: 10px 0; }
        .info { color: #004085; padding: 10px; background: #d1ecf1; border-left: 4px solid #0057FF; margin: 10px 0; }
        .warning { color: #856404; padding: 10px; background: #fff3cd; border-left: 4px solid #FF7A00; margin: 10px 0; }
        h1 { color: #0057FF; }
        h2 { color: #FF7A00; margin-top: 30px; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; background: white; }
        th, td { padding: 12px; text-align: left; border: 1px solid #ddd; }
        th { background: #0057FF; color: white; }
        tr:nth-child(even) { background: #f9f9f9; }
        code { background: #f4f4f4; padding: 2px 5px; border-radius: 3px; font-family: monospace; }
        .container { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
    <div class='container'>
    <h1>🚀 Setup USD Pricing & Historical Data</h1>
";

$errors = [];
$success_count = 0;

// ============================================
// TASK 1: UPDATE VPS PLANS TO USD
// ============================================
echo "<h2>📊 Task 1: Updating VPS Plans to USD Pricing</h2>";

$usd_plans = [
    ['title' => 'Starter VPS', 'monthly' => 5.00, 'yearly' => 50.00],
    ['title' => 'Professional VPS', 'monthly' => 15.00, 'yearly' => 150.00],
    ['title' => 'Business VPS', 'monthly' => 35.00, 'yearly' => 350.00],
    ['title' => 'Enterprise VPS', 'monthly' => 65.00, 'yearly' => 650.00]
];

foreach ($usd_plans as $plan) {
    $title = mysqli_real_escape_string($conn, $plan['title']);
    $monthly = $plan['monthly'];
    $yearly = $plan['yearly'];
    
    $update_query = "UPDATE vps_plans SET price_monthly = $monthly, price_yearly = $yearly WHERE title = '$title'";
    
    if (mysqli_query($conn, $update_query)) {
        if (mysqli_affected_rows($conn) > 0) {
            echo "<div class='success'>✓ Updated {$plan['title']}: \${$monthly}/month, \${$yearly}/year</div>";
            $success_count++;
        } else {
            echo "<div class='info'>ℹ {$plan['title']} already has correct pricing or doesn't exist</div>";
        }
    } else {
        $errors[] = "Failed to update {$plan['title']}: " . mysqli_error($conn);
        echo "<div class='error'>✗ Failed to update {$plan['title']}</div>";
    }
}

// Show updated plans
echo "<h3>Updated VPS Plans:</h3>";
$plans_query = "SELECT title, cpu, ram, storage, bandwidth, price_monthly, price_yearly FROM vps_plans ORDER BY price_monthly";
$plans_result = mysqli_query($conn, $plans_query);

echo "<table>
<tr>
    <th>Plan</th>
    <th>Specs</th>
    <th>Monthly (USD)</th>
    <th>Yearly (USD)</th>
</tr>";

while ($plan = mysqli_fetch_assoc($plans_result)) {
    echo "<tr>
        <td><strong>{$plan['title']}</strong></td>
        <td>{$plan['cpu']}, {$plan['ram']}, {$plan['storage']}, {$plan['bandwidth']}</td>
        <td>\$" . number_format($plan['price_monthly'], 2) . "</td>
        <td>\$" . number_format($plan['price_yearly'], 2) . "</td>
    </tr>";
}
echo "</table>";

// ============================================
// TASK 2: ADD HISTORICAL PURCHASE DATA
// ============================================
echo "<h2>👤 Task 2: Adding Historical Purchase Data</h2>";

// Check if user exists
$email = 'anudhmadawala@gmail.com';
$check_user = "SELECT user_id FROM users WHERE email = '" . mysqli_real_escape_string($conn, $email) . "'";
$user_result = mysqli_query($conn, $check_user);

if (mysqli_num_rows($user_result) == 0) {
    // Create user
    $password_hash = password_hash('password123', PASSWORD_DEFAULT);
    $insert_user = "INSERT INTO users (name, email, password, created_at) VALUES 
                    ('Anudh Madawala', '$email', '$password_hash', '2024-09-01 10:30:00')";
    
    if (mysqli_query($conn, $insert_user)) {
        $user_id = mysqli_insert_id($conn);
        echo "<div class='success'>✓ Created new user: $email (ID: $user_id)</div>";
        $success_count++;
    } else {
        $errors[] = "Failed to create user: " . mysqli_error($conn);
        echo "<div class='error'>✗ Failed to create user</div>";
        die("</div></body></html>");
    }
} else {
    $user_data = mysqli_fetch_assoc($user_result);
    $user_id = $user_data['user_id'];
    echo "<div class='info'>ℹ User already exists: $email (ID: $user_id)</div>";
}

// Get Business VPS plan ID
$plan_query = "SELECT plan_id FROM vps_plans WHERE title = 'Business VPS'";
$plan_result = mysqli_query($conn, $plan_query);
$plan_data = mysqli_fetch_assoc($plan_result);
$business_plan_id = $plan_data['plan_id'];

echo "<div class='info'>ℹ Business VPS Plan ID: $business_plan_id</div>";

// ============================================
// PURCHASE 1: September 10, 2024
// ============================================
echo "<h3>📦 Purchase 1: September 10, 2024</h3>";

// Create order 1
$order1_query = "INSERT INTO orders (user_id, amount, payment_status, payment_link, created_at) VALUES 
                 ($user_id, 35.00, 'paid', 'https://payment.quantumhost.cloud/pay/ORD-SEP-001', '2024-09-10 14:25:00')";

if (mysqli_query($conn, $order1_query)) {
    $order1_id = mysqli_insert_id($conn);
    echo "<div class='success'>✓ Created Order #$order1_id - September 10, 2024 - \$35.00</div>";
    $success_count++;
    
    // Create order item 1
    $item1_query = "INSERT INTO order_items (order_id, plan_id, billing_cycle, amount) VALUES 
                    ($order1_id, $business_plan_id, 'monthly', 35.00)";
    mysqli_query($conn, $item1_query);
    
    // Create service 1
    $service1_query = "INSERT INTO services (user_id, plan_id, order_id, status, server_username, server_password, region, expiry_date, created_at) VALUES 
                       ($user_id, $business_plan_id, $order1_id, 'active', 'vps_anudh_001', 'Secure@Pass2024!', 'Asia - Singapore', '2024-11-10', '2024-09-10 15:00:00')";
    
    if (mysqli_query($conn, $service1_query)) {
        $service1_id = mysqli_insert_id($conn);
        echo "<div class='success'>✓ Created Service #$service1_id - Business VPS - Asia Singapore - Expires Nov 10</div>";
        $success_count++;
        
        // Add to payment history
        $payment1_query = "INSERT INTO payment_history (user_id, order_id, service_id, amount, payment_type, payment_method, status, payment_date) VALUES 
                           ($user_id, $order1_id, $service1_id, 35.00, 'order', 'Credit Card', 'completed', '2024-09-10 14:25:00')";
        if (mysqli_query($conn, $payment1_query)) {
            echo "<div class='success'>✓ Added payment history for Order #$order1_id</div>";
            $success_count++;
        }
    }
} else {
    $errors[] = "Failed to create order 1: " . mysqli_error($conn);
    echo "<div class='error'>✗ Failed to create order 1</div>";
}

// ============================================
// PURCHASE 2: September 15, 2024
// ============================================
echo "<h3>📦 Purchase 2: September 15, 2024</h3>";

// Create order 2
$order2_query = "INSERT INTO orders (user_id, amount, payment_status, payment_link, created_at) VALUES 
                 ($user_id, 35.00, 'paid', 'https://payment.quantumhost.cloud/pay/ORD-SEP-002', '2024-09-15 11:45:00')";

if (mysqli_query($conn, $order2_query)) {
    $order2_id = mysqli_insert_id($conn);
    echo "<div class='success'>✓ Created Order #$order2_id - September 15, 2024 - \$35.00</div>";
    $success_count++;
    
    // Create order item 2
    $item2_query = "INSERT INTO order_items (order_id, plan_id, billing_cycle, amount) VALUES 
                    ($order2_id, $business_plan_id, 'monthly', 35.00)";
    mysqli_query($conn, $item2_query);
    
    // Create service 2
    $service2_query = "INSERT INTO services (user_id, plan_id, order_id, status, server_username, server_password, region, expiry_date, created_at) VALUES 
                       ($user_id, $business_plan_id, $order2_id, 'active', 'vps_anudh_002', 'Secure@Pass2024#', 'Europe - London', '2024-11-15', '2024-09-15 12:30:00')";
    
    if (mysqli_query($conn, $service2_query)) {
        $service2_id = mysqli_insert_id($conn);
        echo "<div class='success'>✓ Created Service #$service2_id - Business VPS - Europe London - Expires Nov 15</div>";
        $success_count++;
        
        // Add to payment history
        $payment2_query = "INSERT INTO payment_history (user_id, order_id, service_id, amount, payment_type, payment_method, status, payment_date) VALUES 
                           ($user_id, $order2_id, $service2_id, 35.00, 'order', 'Credit Card', 'completed', '2024-09-15 11:45:00')";
        if (mysqli_query($conn, $payment2_query)) {
            echo "<div class='success'>✓ Added payment history for Order #$order2_id</div>";
            $success_count++;
        }
    }
} else {
    $errors[] = "Failed to create order 2: " . mysqli_error($conn);
    echo "<div class='error'>✗ Failed to create order 2</div>";
}

// ============================================
// RENEWAL 1: October 10, 2024 (for Service 1)
// ============================================
echo "<h3>🔄 Renewal 1: October 10, 2024</h3>";

// Get service 1 ID
$get_service1 = "SELECT service_id FROM services WHERE user_id = $user_id AND server_username = 'vps_anudh_001' LIMIT 1";
$service1_result = mysqli_query($conn, $get_service1);
if ($service1_data = mysqli_fetch_assoc($service1_result)) {
    $service1_id = $service1_data['service_id'];
    
    // Create renewal order
    $renewal1_order_query = "INSERT INTO orders (user_id, amount, payment_status, payment_link, created_at) VALUES 
                             ($user_id, 35.00, 'paid', 'https://payment.quantumhost.cloud/pay/REN-OCT-001', '2024-10-10 10:30:00')";
    
    if (mysqli_query($conn, $renewal1_order_query)) {
        $renewal1_order_id = mysqli_insert_id($conn);
        echo "<div class='success'>✓ Created Renewal Order #$renewal1_order_id - October 10, 2024 - \$35.00</div>";
        $success_count++;
        
        // Add to payment history
        $renewal1_payment_query = "INSERT INTO payment_history (user_id, order_id, service_id, amount, payment_type, payment_method, status, payment_date) VALUES 
                                    ($user_id, $renewal1_order_id, $service1_id, 35.00, 'renewal', 'Credit Card', 'completed', '2024-10-10 10:30:00')";
        if (mysqli_query($conn, $renewal1_payment_query)) {
            echo "<div class='success'>✓ Added payment history for Renewal #$renewal1_order_id</div>";
            $success_count++;
        }
    }
}

// ============================================
// RENEWAL 2: October 15, 2024 (for Service 2)
// ============================================
echo "<h3>🔄 Renewal 2: October 15, 2024</h3>";

// Get service 2 ID
$get_service2 = "SELECT service_id FROM services WHERE user_id = $user_id AND server_username = 'vps_anudh_002' LIMIT 1";
$service2_result = mysqli_query($conn, $get_service2);
if ($service2_data = mysqli_fetch_assoc($service2_result)) {
    $service2_id = $service2_data['service_id'];
    
    // Create renewal order
    $renewal2_order_query = "INSERT INTO orders (user_id, amount, payment_status, payment_link, created_at) VALUES 
                             ($user_id, 35.00, 'paid', 'https://payment.quantumhost.cloud/pay/REN-OCT-002', '2024-10-15 14:20:00')";
    
    if (mysqli_query($conn, $renewal2_order_query)) {
        $renewal2_order_id = mysqli_insert_id($conn);
        echo "<div class='success'>✓ Created Renewal Order #$renewal2_order_id - October 15, 2024 - \$35.00</div>";
        $success_count++;
        
        // Add to payment history
        $renewal2_payment_query = "INSERT INTO payment_history (user_id, order_id, service_id, amount, payment_type, payment_method, status, payment_date) VALUES 
                                    ($user_id, $renewal2_order_id, $service2_id, 35.00, 'renewal', 'Credit Card', 'completed', '2024-10-15 14:20:00')";
        if (mysqli_query($conn, $renewal2_payment_query)) {
            echo "<div class='success'>✓ Added payment history for Renewal #$renewal2_order_id</div>";
            $success_count++;
        }
    }
}

// ============================================
// VERIFICATION
// ============================================
echo "<h2>✅ Verification</h2>";

// Show user orders
echo "<h3>Orders for $email:</h3>";
$orders_query = "SELECT o.order_id, o.amount, o.payment_status, o.created_at 
                 FROM orders o 
                 WHERE o.user_id = $user_id 
                 ORDER BY o.created_at";
$orders_result = mysqli_query($conn, $orders_query);

echo "<table>
<tr>
    <th>Order ID</th>
    <th>Amount</th>
    <th>Status</th>
    <th>Date</th>
</tr>";

while ($order = mysqli_fetch_assoc($orders_result)) {
    echo "<tr>
        <td>#{$order['order_id']}</td>
        <td>\$" . number_format($order['amount'], 2) . "</td>
        <td><span style='color: green;'>{$order['payment_status']}</span></td>
        <td>" . date('F d, Y H:i', strtotime($order['created_at'])) . "</td>
    </tr>";
}
echo "</table>";

// Show user services
echo "<h3>Services for $email:</h3>";
$services_query = "SELECT s.service_id, p.title, s.status, s.server_username, s.region, s.expiry_date, s.created_at 
                   FROM services s 
                   JOIN vps_plans p ON s.plan_id = p.plan_id 
                   WHERE s.user_id = $user_id 
                   ORDER BY s.created_at";
$services_result = mysqli_query($conn, $services_query);

echo "<table>
<tr>
    <th>Service ID</th>
    <th>Plan</th>
    <th>Status</th>
    <th>Username</th>
    <th>Region</th>
    <th>Expiry</th>
    <th>Created</th>
</tr>";

while ($service = mysqli_fetch_assoc($services_result)) {
    echo "<tr>
        <td>#{$service['service_id']}</td>
        <td>{$service['title']}</td>
        <td><span style='color: green;'>{$service['status']}</span></td>
        <td><code>{$service['server_username']}</code></td>
        <td>{$service['region']}</td>
        <td>" . date('M d, Y', strtotime($service['expiry_date'])) . "</td>
        <td>" . date('M d, Y', strtotime($service['created_at'])) . "</td>
    </tr>";
}
echo "</table>";

// Show payment history
echo "<h3>Payment History for $email:</h3>";
$payment_history_query = "SELECT ph.*, p.title as plan_title 
                          FROM payment_history ph
                          LEFT JOIN services s ON ph.service_id = s.service_id
                          LEFT JOIN vps_plans p ON s.plan_id = p.plan_id
                          WHERE ph.user_id = $user_id 
                          ORDER BY ph.payment_date DESC";
$payment_history_result = mysqli_query($conn, $payment_history_query);

echo "<table>
<tr>
    <th>Payment ID</th>
    <th>Plan</th>
    <th>Type</th>
    <th>Amount</th>
    <th>Status</th>
    <th>Date</th>
</tr>";

while ($payment = mysqli_fetch_assoc($payment_history_result)) {
    echo "<tr>
        <td>#{$payment['payment_id']}</td>
        <td>{$payment['plan_title']}</td>
        <td><span style='color: " . ($payment['payment_type'] == 'order' ? '#0057FF' : '#FF7A00') . ";'>" . ucfirst($payment['payment_type']) . "</span></td>
        <td><strong>\$" . number_format($payment['amount'], 2) . "</strong></td>
        <td><span style='color: green;'>" . ucfirst($payment['status']) . "</span></td>
        <td>" . date('M d, Y H:i', strtotime($payment['payment_date'])) . "</td>
    </tr>";
}
echo "</table>";

// ============================================
// SUMMARY
// ============================================
echo "<h2>📋 Summary</h2>";

if (count($errors) == 0) {
    echo "<div class='success'>";
    echo "<h3>✅ All Tasks Completed Successfully!</h3>";
    echo "<p><strong>Total operations: $success_count</strong></p>";
    echo "<ul>";
    echo "<li>✓ All VPS plans updated to USD pricing</li>";
    echo "<li>✓ User <code>$email</code> created/verified</li>";
    echo "<li>✓ 2 Business VPS purchases added (\$35 each)</li>";
    echo "<li>✓ Initial purchase dates: September 10 & September 15, 2024</li>";
    echo "<li>✓ Renewal payment dates: October 10 & October 15, 2024</li>";
    echo "<li>✓ Current expiry dates: November 10 & November 15, 2024</li>";
    echo "<li>✓ Both services are ACTIVE with credentials</li>";
    echo "<li>✓ Total of 4 payment records created (2 purchases + 2 renewals)</li>";
    echo "</ul>";
    echo "</div>";
    
    echo "<div class='info'>";
    echo "<h3>🔐 Login Credentials for $email:</h3>";
    echo "<p><strong>Email:</strong> <code>$email</code><br>";
    echo "<strong>Password:</strong> <code>password123</code></p>";
    echo "<p>Login at: <a href='login.php'>http://localhost/webhost/login.php</a></p>";
    echo "</div>";
    
    echo "<div class='warning'>";
    echo "<strong>⚠ IMPORTANT:</strong> Delete this file (<code>setup_usd_and_history.php</code>) after use for security!";
    echo "</div>";
} else {
    echo "<div class='error'>";
    echo "<h3>⚠ Some Errors Occurred</h3>";
    echo "<ul>";
    foreach ($errors as $error) {
        echo "<li>$error</li>";
    }
    echo "</ul>";
    echo "</div>";
}

echo "</div></body></html>";
?>
