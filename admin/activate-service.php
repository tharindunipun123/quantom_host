<?php
require_once '../config.php';
require_admin();

$page_title = 'Activate Service';
$success = '';
$error = '';

// Get service ID
if (!isset($_GET['id'])) {
    redirect('admin/services.php');
}

$service_id = clean_input($_GET['id']);

// Fetch service details
$service_query = "SELECT s.*, u.name, u.email, p.title as plan_title 
                  FROM services s 
                  JOIN users u ON s.user_id = u.user_id 
                  JOIN vps_plans p ON s.plan_id = p.plan_id 
                  WHERE s.service_id = $service_id";
$service_result = mysqli_query($conn, $service_query);

if (mysqli_num_rows($service_result) == 0) {
    redirect('admin/services.php');
}

$service = mysqli_fetch_assoc($service_result);

// Handle activation
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['activate'])) {
    $server_username = clean_input($_POST['server_username']);
    $server_password = clean_input($_POST['server_password']);
    $region = clean_input($_POST['region']);
    $billing_cycle = clean_input($_POST['billing_cycle']);
    
    // Calculate expiry date
    if ($billing_cycle == 'monthly') {
        $expiry_date = date('Y-m-d', strtotime('+1 month'));
    } else {
        $expiry_date = date('Y-m-d', strtotime('+1 year'));
    }
    
    // Update service
    $update_query = "UPDATE services SET 
                     status = 'active',
                     server_username = '$server_username',
                     server_password = '$server_password',
                     region = '$region',
                     expiry_date = '$expiry_date'
                     WHERE service_id = $service_id";
    
    if (mysqli_query($conn, $update_query)) {
        // Send activation email to customer
        $email_subject = "VPS Service Activated - QuantumHost.cloud";
        $email_message = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: linear-gradient(135deg, #0057FF 0%, #FF7A00 100%); color: white; padding: 20px; text-align: center; }
                .content { background: #f8f9fa; padding: 20px; }
                .credentials { background: white; padding: 15px; border-left: 4px solid #28a745; margin: 20px 0; }
                .footer { text-align: center; padding: 20px; color: #666; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>VPS Service Activated!</h1>
                </div>
                <div class='content'>
                    <p>Dear " . htmlspecialchars($service['name']) . ",</p>
                    <p>Great news! Your VPS service has been activated and is ready to use.</p>
                    
                    <div class='credentials'>
                        <h3>Server Login Details:</h3>
                        <p><strong>Plan:</strong> " . htmlspecialchars($service['plan_title']) . "</p>
                        <p><strong>Username:</strong> " . htmlspecialchars($server_username) . "</p>
                        <p><strong>Password:</strong> " . htmlspecialchars($server_password) . "</p>
                        <p><strong>Region:</strong> " . htmlspecialchars($region) . "</p>
                        <p><strong>Expiry Date:</strong> " . date('F d, Y', strtotime($expiry_date)) . "</p>
                    </div>
                    
                    <p><strong>Important:</strong> Please keep these credentials secure and change your password after first login.</p>
                    <p>You can manage your service from your dashboard.</p>
                </div>
                <div class='footer'>
                    <p>&copy; " . date('Y') . " QuantumHost.cloud. All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>
        ";
        
        send_email($service['email'], $email_subject, $email_message);
        
        $success = 'Service activated successfully! Customer has been notified via email.';
        
        // Redirect after 2 seconds
        header("refresh:2;url=" . SITE_URL . "/admin/services.php");
    } else {
        $error = 'Failed to activate service.';
    }
}

// Get billing cycle from order
$order_query = "SELECT oi.billing_cycle 
                FROM order_items oi 
                WHERE oi.order_id = " . $service['order_id'] . " 
                AND oi.plan_id = " . $service['plan_id'];
$order_result = mysqli_query($conn, $order_query);
$order_data = mysqli_fetch_assoc($order_result);
$billing_cycle = $order_data['billing_cycle'];

include 'includes/header.php';
?>

<?php if ($success): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle-fill"></i> <?php echo $success; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <i class="bi bi-exclamation-triangle-fill"></i> <?php echo $error; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-play-circle"></i> Activate VPS Service</h5>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <h6><i class="bi bi-info-circle"></i> Service Information</h6>
                    <p class="mb-1"><strong>Service ID:</strong> #<?php echo $service['service_id']; ?></p>
                    <p class="mb-1"><strong>Customer:</strong> <?php echo htmlspecialchars($service['name']); ?> (<?php echo htmlspecialchars($service['email']); ?>)</p>
                    <p class="mb-1"><strong>Plan:</strong> <?php echo htmlspecialchars($service['plan_title']); ?></p>
                    <p class="mb-0"><strong>Billing Cycle:</strong> <?php echo ucfirst($billing_cycle); ?></p>
                </div>
                
                <form method="POST" action="">
                    <input type="hidden" name="billing_cycle" value="<?php echo $billing_cycle; ?>">
                    
                    <div class="mb-3">
                        <label class="form-label">Server Username <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="server_username" 
                               placeholder="e.g., vps_user_001" required>
                        <small class="text-muted">Create a unique username for this VPS</small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Server Password <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="server_password" 
                               placeholder="Generate a strong password" required>
                        <small class="text-muted">Use a strong, secure password</small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Region <span class="text-danger">*</span></label>
                        <select class="form-select" name="region" required>
                            <option value="">Select Region</option>
                            <option value="Asia - Singapore">Asia - Singapore</option>
                            <option value="Asia - Mumbai">Asia - Mumbai</option>
                            <option value="Europe - London">Europe - London</option>
                            <option value="Europe - Frankfurt">Europe - Frankfurt</option>
                            <option value="US - New York">US - New York</option>
                            <option value="US - California">US - California</option>
                            <option value="Australia - Sydney">Australia - Sydney</option>
                        </select>
                    </div>
                    
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle"></i>
                        <strong>Note:</strong> Expiry date will be automatically set to 
                        <?php echo $billing_cycle == 'monthly' ? '1 month' : '1 year'; ?> from today.
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" name="activate" class="btn btn-orange">
                            <i class="bi bi-check-circle"></i> Activate Service
                        </button>
                        <a href="<?php echo SITE_URL; ?>/admin/services.php" class="btn btn-outline-secondary">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
