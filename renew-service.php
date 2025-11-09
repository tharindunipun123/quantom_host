<?php
require_once 'config.php';
require_login();

$page_title = 'Renew Service';
$user_id = $_SESSION['user_id'];
$success = '';
$error = '';

// Get service ID from URL
if (!isset($_GET['id'])) {
    redirect('my-services.php');
}

$service_id = (int)$_GET['id'];

// Get service details
$service_query = "SELECT s.*, p.title, p.price_monthly, p.price_yearly, p.cpu, p.ram, p.storage, p.bandwidth
                  FROM services s
                  JOIN vps_plans p ON s.plan_id = p.plan_id
                  WHERE s.service_id = $service_id AND s.user_id = $user_id";
$service_result = mysqli_query($conn, $service_query);

if (mysqli_num_rows($service_result) == 0) {
    redirect('my-services.php');
}

$service = mysqli_fetch_assoc($service_result);

// Handle renewal request
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['request_renewal'])) {
    $billing_cycle = clean_input($_POST['billing_cycle']);
    $payment_method_id = isset($_POST['payment_method_id']) ? (int)$_POST['payment_method_id'] : null;
    
    // Calculate amount
    $amount = ($billing_cycle == 'monthly') ? $service['price_monthly'] : $service['price_yearly'];
    
    // Create renewal request first to get renewal_id
    $insert_query = "INSERT INTO renewals (service_id, user_id, amount, billing_cycle, payment_status, payment_link, payment_method_id, old_expiry_date)
                     VALUES ($service_id, $user_id, $amount, '$billing_cycle', 'pending', '', " . ($payment_method_id ? $payment_method_id : 'NULL') . ", '{$service['expiry_date']}')";
    
    if (mysqli_query($conn, $insert_query)) {
        $renewal_id = mysqli_insert_id($conn);
        
        // Generate payment link with renewal_id
        $payment_link = generate_payment_link($renewal_id, $amount);
        
        // Update renewal with payment link
        mysqli_query($conn, "UPDATE renewals SET payment_link = '$payment_link' WHERE renewal_id = $renewal_id");
        
        // Send email with payment link
        $user_query = "SELECT name, email FROM users WHERE user_id = $user_id";
        $user_result = mysqli_query($conn, $user_query);
        $user = mysqli_fetch_assoc($user_result);
        
        $email_subject = "Service Renewal Request - " . SITE_NAME;
        $email_message = "
        <html>
        <body style='font-family: Arial, sans-serif;'>
            <h2 style='color: #0057FF;'>Service Renewal Request</h2>
            <p>Dear " . htmlspecialchars($user['name']) . ",</p>
            <p>Your service renewal request has been received.</p>
            <h3>Renewal Details:</h3>
            <ul>
                <li><strong>Service ID:</strong> #$service_id</li>
                <li><strong>Plan:</strong> {$service['title']}</li>
                <li><strong>Billing Cycle:</strong> " . ucfirst($billing_cycle) . "</li>
                <li><strong>Amount:</strong> $" . number_format($amount, 2) . "</li>
                <li><strong>Current Expiry:</strong> " . date('F d, Y', strtotime($service['expiry_date'])) . "</li>
            </ul>
            <h3>Payment Information:</h3>
            <p>Please complete your payment using the link below:</p>
            <p><a href='$payment_link' style='background: #FF7A00; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; display: inline-block;'>Pay Now</a></p>
            <p>Once payment is confirmed, your service will be automatically renewed.</p>
            <p>Thank you for choosing " . SITE_NAME . "!</p>
            <p>Best regards,<br>" . SITE_NAME . " Team</p>
        </body>
        </html>
        ";
        
        send_email($user['email'], $email_subject, $email_message);
        
        $success = 'Renewal request submitted successfully! Check your email for payment instructions.';
    } else {
        $error = 'Failed to submit renewal request. Please try again.';
    }
}

// Get user's payment methods
$payment_methods_query = "SELECT * FROM payment_methods WHERE user_id = $user_id ORDER BY is_default DESC";
$payment_methods_result = mysqli_query($conn, $payment_methods_query);

include 'includes/header.php';
?>

<div class="container my-5">
    <div class="row mb-4">
        <div class="col-md-12">
            <h2 class="fw-bold" style="color: var(--primary-blue);">
                <i class="bi bi-arrow-repeat"></i> Renew Service
            </h2>
            <p class="text-muted">Extend your VPS service subscription.</p>
        </div>
    </div>
    
    <?php if ($success): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle-fill"></i> <?php echo $success; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <div class="text-center my-4">
            <a href="<?php echo SITE_URL; ?>/my-services.php" class="btn btn-primary">
                <i class="bi bi-arrow-left"></i> Back to My Services
            </a>
            <a href="<?php echo SITE_URL; ?>/dashboard.php" class="btn btn-outline-primary">
                <i class="bi bi-speedometer2"></i> Go to Dashboard
            </a>
        </div>
    <?php else: ?>
        <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-triangle-fill"></i> <?php echo $error; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <div class="row">
            <!-- Service Details -->
            <div class="col-md-7 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-server"></i> Service Details</h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <p class="mb-2"><strong>Service ID:</strong> #<?php echo $service['service_id']; ?></p>
                                <p class="mb-2"><strong>Plan:</strong> <?php echo htmlspecialchars($service['title']); ?></p>
                                <p class="mb-2"><strong>Status:</strong> 
                                    <span class="badge bg-<?php echo $service['status'] == 'active' ? 'success' : 'warning'; ?>">
                                        <?php echo strtoupper($service['status']); ?>
                                    </span>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-2"><strong>Current Expiry:</strong> 
                                    <?php echo date('M d, Y', strtotime($service['expiry_date'])); ?>
                                </p>
                                <p class="mb-2"><strong>Region:</strong> <?php echo htmlspecialchars($service['region']); ?></p>
                            </div>
                        </div>
                        
                        <hr>
                        
                        <h6 class="fw-bold mb-3">Plan Specifications:</h6>
                        <div class="row">
                            <div class="col-6 col-md-3 mb-3 text-center">
                                <i class="bi bi-cpu" style="font-size: 2rem; color: var(--primary-blue);"></i>
                                <p class="mb-0 mt-2"><strong><?php echo $service['cpu']; ?></strong></p>
                            </div>
                            <div class="col-6 col-md-3 mb-3 text-center">
                                <i class="bi bi-memory" style="font-size: 2rem; color: var(--primary-orange);"></i>
                                <p class="mb-0 mt-2"><strong><?php echo $service['ram']; ?></strong></p>
                            </div>
                            <div class="col-6 col-md-3 mb-3 text-center">
                                <i class="bi bi-hdd" style="font-size: 2rem; color: var(--primary-blue);"></i>
                                <p class="mb-0 mt-2"><strong><?php echo $service['storage']; ?></strong></p>
                            </div>
                            <div class="col-6 col-md-3 mb-3 text-center">
                                <i class="bi bi-speedometer" style="font-size: 2rem; color: var(--primary-orange);"></i>
                                <p class="mb-0 mt-2"><strong><?php echo $service['bandwidth']; ?></strong></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Renewal Form -->
            <div class="col-md-5">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-credit-card"></i> Renewal Options</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="">
                            <div class="mb-4">
                                <label class="form-label fw-bold">Select Billing Cycle:</label>
                                
                                <div class="form-check mb-3 p-3 border rounded">
                                    <input class="form-check-input" type="radio" name="billing_cycle" id="monthly" value="monthly" checked>
                                    <label class="form-check-label w-100" for="monthly">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <strong>Monthly</strong>
                                                <p class="mb-0 text-muted small">Renew for 1 month</p>
                                            </div>
                                            <div class="text-end">
                                                <h5 class="mb-0 text-primary">$<?php echo number_format($service['price_monthly'], 2); ?></h5>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                                
                                <div class="form-check p-3 border rounded">
                                    <input class="form-check-input" type="radio" name="billing_cycle" id="yearly" value="yearly">
                                    <label class="form-check-label w-100" for="yearly">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <strong>Yearly</strong>
                                                <p class="mb-0 text-muted small">Renew for 12 months</p>
                                                <span class="badge bg-success">Save <?php echo round((1 - ($service['price_yearly'] / ($service['price_monthly'] * 12))) * 100); ?>%</span>
                                            </div>
                                            <div class="text-end">
                                                <h5 class="mb-0 text-primary">$<?php echo number_format($service['price_yearly'], 2); ?></h5>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                            </div>
                            
                            <?php if (mysqli_num_rows($payment_methods_result) > 0): ?>
                                <div class="mb-4">
                                    <label class="form-label fw-bold">Payment Method (Optional):</label>
                                    <select class="form-select" name="payment_method_id">
                                        <option value="">Select payment method</option>
                                        <?php while ($method = mysqli_fetch_assoc($payment_methods_result)): ?>
                                            <option value="<?php echo $method['payment_method_id']; ?>" <?php echo $method['is_default'] ? 'selected' : ''; ?>>
                                                <?php echo strtoupper($method['card_type']); ?> •••• <?php echo $method['card_number_last4']; ?>
                                                <?php echo $method['is_default'] ? '(Default)' : ''; ?>
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                    <small class="text-muted">Or pay via the link sent to your email</small>
                                </div>
                            <?php endif; ?>
                            
                            <div class="alert alert-info">
                                <small>
                                    <i class="bi bi-info-circle-fill"></i> 
                                    After submitting, you'll receive a payment link via email. Your service will be renewed once payment is confirmed by our admin.
                                </small>
                            </div>
                            
                            <button type="submit" name="request_renewal" class="btn btn-orange w-100 btn-lg">
                                <i class="bi bi-arrow-repeat"></i> Request Renewal
                            </button>
                        </form>
                    </div>
                </div>
                
                <div class="card mt-3">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3">What happens next?</h6>
                        <ol class="mb-0">
                            <li class="mb-2">Submit renewal request</li>
                            <li class="mb-2">Receive payment link via email</li>
                            <li class="mb-2">Complete payment</li>
                            <li class="mb-2">Admin confirms payment</li>
                            <li>Service automatically renewed</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row mt-4">
            <div class="col-md-12">
                <a href="<?php echo SITE_URL; ?>/my-services.php" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Back to My Services
                </a>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
