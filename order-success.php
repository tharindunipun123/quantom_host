<?php
require_once 'config.php';
require_login();

$page_title = 'Order Success';

if (!isset($_GET['order'])) {
    redirect('dashboard.php');
}

$order_id = clean_input($_GET['order']);
$user_id = $_SESSION['user_id'];

// Fetch order details
$order_query = "SELECT * FROM orders WHERE order_id = $order_id AND user_id = $user_id";
$order_result = mysqli_query($conn, $order_query);

if (mysqli_num_rows($order_result) == 0) {
    redirect('dashboard.php');
}

$order = mysqli_fetch_assoc($order_result);

include 'includes/header.php';
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-success">
                <div class="card-body text-center p-5">
                    <div class="mb-4">
                        <i class="bi bi-check-circle-fill" style="font-size: 6rem; color: #28a745;"></i>
                    </div>
                    
                    <h2 class="fw-bold mb-3" style="color: var(--primary-blue);">
                        Order Placed Successfully!
                    </h2>
                    
                    <p class="lead mb-4">Thank you for your order. Your order has been received and is being processed.</p>
                    
                    <div class="alert alert-success">
                        <h5 class="mb-3">Order #<?php echo $order['order_id']; ?></h5>
                        <p class="mb-2"><strong>Amount:</strong> <?php echo format_currency($order['amount']); ?></p>
                        <p class="mb-0"><strong>Status:</strong> <span class="badge bg-warning">Pending Payment</span></p>
                    </div>
                    
                    <div class="card bg-light mb-4">
                        <div class="card-body">
                            <h5 class="fw-bold mb-3">
                                <i class="bi bi-envelope-fill"></i> Check Your Email
                            </h5>
                            <p class="mb-0">
                                We've sent a payment link to <strong><?php echo htmlspecialchars($_SESSION['user_email']); ?></strong>
                            </p>
                            <p class="text-muted small mt-2">
                                Please check your inbox (and spam folder) for the payment instructions.
                            </p>
                        </div>
                    </div>
                    
                    <div class="card bg-light mb-4">
                        <div class="card-body text-start">
                            <h6 class="fw-bold mb-3">
                                <i class="bi bi-list-check"></i> What Happens Next?
                            </h6>
                            <ol class="mb-0">
                                <li class="mb-2">
                                    <strong>Payment:</strong> Complete your payment using the link sent to your email
                                </li>
                                <li class="mb-2">
                                    <strong>Verification:</strong> Our team will verify your payment (usually within 1-2 hours)
                                </li>
                                <li class="mb-2">
                                    <strong>Activation:</strong> Your VPS will be activated and configured
                                </li>
                                <li class="mb-2">
                                    <strong>Credentials:</strong> You'll receive your server login details
                                </li>
                                <li>
                                    <strong>Access:</strong> Start using your VPS immediately!
                                </li>
                            </ol>
                        </div>
                    </div>
                    
                    <?php if ($order['payment_link']): ?>
                        <div class="mb-4">
                            <a href="<?php echo $order['payment_link']; ?>" class="btn btn-orange btn-lg me-3" target="_blank">
                                <i class="bi bi-credit-card"></i> Complete Payment Now
                            </a>
                        </div>
                    <?php endif; ?>
                    
                    <div class="d-flex gap-3 justify-content-center">
                        <a href="<?php echo SITE_URL; ?>/dashboard.php" class="btn btn-blue">
                            <i class="bi bi-speedometer2"></i> Go to Dashboard
                        </a>
                        <a href="<?php echo SITE_URL; ?>/my-services.php" class="btn btn-outline-primary">
                            <i class="bi bi-server"></i> View Services
                        </a>
                    </div>
                    
                    <div class="mt-4">
                        <p class="text-muted small">
                            <i class="bi bi-headset"></i> Need help? <a href="<?php echo SITE_URL; ?>/contact.php">Contact our support team</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
