<?php
require_once 'config.php';
require_login();

$page_title = 'Checkout';
$user_id = $_SESSION['user_id'];

// Fetch cart items
$cart_query = "SELECT c.*, p.title, p.price_monthly, p.price_yearly 
               FROM cart c 
               JOIN vps_plans p ON c.plan_id = p.plan_id 
               WHERE c.user_id = $user_id";
$cart_result = mysqli_query($conn, $cart_query);

// Check if cart is empty
if (mysqli_num_rows($cart_result) == 0) {
    redirect('cart.php');
}

// Calculate total
$total = 0;
$items = [];
while ($item = mysqli_fetch_assoc($cart_result)) {
    $price = ($item['billing_cycle'] == 'monthly') ? $item['price_monthly'] : $item['price_yearly'];
    $total += $price;
    $items[] = $item;
}

// Handle checkout
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['confirm_checkout'])) {
    // Start transaction
    mysqli_begin_transaction($conn);
    
    try {
        // Create order
        $insert_order = "INSERT INTO orders (user_id, amount, payment_status) VALUES ($user_id, $total, 'pending')";
        mysqli_query($conn, $insert_order);
        $order_id = mysqli_insert_id($conn);
        
        // Generate payment link
        $payment_link = generate_payment_link($order_id, $total);
        
        // Update order with payment link
        $update_order = "UPDATE orders SET payment_link = '$payment_link' WHERE order_id = $order_id";
        mysqli_query($conn, $update_order);
        
        // Insert order items and create services
        foreach ($items as $item) {
            $plan_id = $item['plan_id'];
            $billing_cycle = $item['billing_cycle'];
            $price = ($billing_cycle == 'monthly') ? $item['price_monthly'] : $item['price_yearly'];
            
            // Insert order item
            $insert_item = "INSERT INTO order_items (order_id, plan_id, billing_cycle, amount) 
                           VALUES ($order_id, $plan_id, '$billing_cycle', $price)";
            mysqli_query($conn, $insert_item);
            
            // Create service (pending activation)
            $insert_service = "INSERT INTO services (user_id, plan_id, order_id, status) 
                              VALUES ($user_id, $plan_id, $order_id, 'pending')";
            mysqli_query($conn, $insert_service);
        }
        
        // Clear cart
        $clear_cart = "DELETE FROM cart WHERE user_id = $user_id";
        mysqli_query($conn, $clear_cart);
        
        // Send email with payment link
        $user_query = "SELECT name, email FROM users WHERE user_id = $user_id";
        $user_result = mysqli_query($conn, $user_query);
        $user = mysqli_fetch_assoc($user_result);
        
        $email_subject = "Order Confirmation - QuantumHost.cloud";
        $email_message = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: linear-gradient(135deg, #0057FF 0%, #FF7A00 100%); color: white; padding: 20px; text-align: center; }
                .content { background: #f8f9fa; padding: 20px; }
                .button { background: #FF7A00; color: white; padding: 12px 30px; text-decoration: none; display: inline-block; border-radius: 5px; }
                .footer { text-align: center; padding: 20px; color: #666; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>Order Confirmation</h1>
                </div>
                <div class='content'>
                    <p>Dear " . htmlspecialchars($user['name']) . ",</p>
                    <p>Thank you for your order! Your order #" . $order_id . " has been received.</p>
                    <p><strong>Order Total: " . format_currency($total) . "</strong></p>
                    <p>Please complete your payment using the link below:</p>
                    <p style='text-align: center; margin: 30px 0;'>
                        <a href='" . $payment_link . "' class='button'>Complete Payment</a>
                    </p>
                    <p>After payment confirmation, our team will activate your VPS service within 24 hours.</p>
                    <p>You can track your order status in your dashboard.</p>
                </div>
                <div class='footer'>
                    <p>&copy; " . date('Y') . " QuantumHost.cloud. All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>
        ";
        
        send_email($user['email'], $email_subject, $email_message);
        
        // Commit transaction
        mysqli_commit($conn);
        
        // Redirect to success page
        redirect('order-success.php?order=' . $order_id);
        
    } catch (Exception $e) {
        mysqli_rollback($conn);
        $error = "Checkout failed. Please try again.";
    }
}

include 'includes/header.php';
?>

<div class="container my-5">
    <div class="row mb-4">
        <div class="col-md-12">
            <h2 class="fw-bold" style="color: var(--primary-blue);">
                <i class="bi bi-credit-card"></i> Checkout
            </h2>
            <p class="text-muted">Review your order and complete checkout.</p>
        </div>
    </div>
    
    <?php if (isset($error)): ?>
        <div class="alert alert-danger">
            <i class="bi bi-exclamation-triangle-fill"></i> <?php echo $error; ?>
        </div>
    <?php endif; ?>
    
    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-list-check"></i> Order Summary</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Plan</th>
                                    <th>Billing Cycle</th>
                                    <th>Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($items as $item): ?>
                                    <?php
                                    $price = ($item['billing_cycle'] == 'monthly') ? $item['price_monthly'] : $item['price_yearly'];
                                    ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($item['title']); ?></strong></td>
                                        <td>
                                            <span class="badge badge-blue">
                                                <?php echo strtoupper($item['billing_cycle']); ?>
                                            </span>
                                        </td>
                                        <td><strong><?php echo format_currency($price); ?></strong></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="2" class="text-end"><h5>Total Amount:</h5></td>
                                    <td><h5 class="text-success"><?php echo format_currency($total); ?></h5></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-person-circle"></i> Billing Information</h5>
                </div>
                <div class="card-body">
                    <?php
                    $user_query = "SELECT * FROM users WHERE user_id = $user_id";
                    $user_result = mysqli_query($conn, $user_query);
                    $user = mysqli_fetch_assoc($user_result);
                    ?>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <strong>Name:</strong>
                            <p><?php echo htmlspecialchars($user['name']); ?></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Email:</strong>
                            <p><?php echo htmlspecialchars($user['email']); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card sticky-top" style="top: 20px;">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-receipt"></i> Payment Details</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-3">
                        <span>Subtotal:</span>
                        <strong><?php echo format_currency($total); ?></strong>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span>Tax:</span>
                        <strong>LKR 0.00</strong>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-4">
                        <h5 class="mb-0">Total:</h5>
                        <h5 class="mb-0 text-success"><?php echo format_currency($total); ?></h5>
                    </div>
                    
                    <form method="POST" action="">
                        <button type="submit" name="confirm_checkout" class="btn btn-orange w-100 btn-lg mb-3">
                            <i class="bi bi-check-circle"></i> Confirm Order
                        </button>
                    </form>
                    
                    <a href="<?php echo SITE_URL; ?>/cart.php" class="btn btn-outline-secondary w-100">
                        <i class="bi bi-arrow-left"></i> Back to Cart
                    </a>
                    
                    <div class="mt-4">
                        <div class="alert alert-info">
                            <small>
                                <i class="bi bi-info-circle"></i>
                                <strong>What happens next?</strong><br>
                                1. You'll receive a payment link via email<br>
                                2. Complete the payment<br>
                                3. Admin will activate your service<br>
                                4. You'll receive server credentials
                            </small>
                        </div>
                    </div>
                    
                    <div class="text-center mt-3">
                        <small class="text-muted">
                            <i class="bi bi-shield-check"></i> Secure Checkout<br>
                            <i class="bi bi-lock-fill"></i> SSL Encrypted
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
