<?php
require_once '../config.php';
require_admin_login();

$page_title = 'Service Renewals';
$success = '';
$error = '';

// Handle mark renewal as paid and process
if (isset($_POST['process_renewal'])) {
    $renewal_id = (int)$_POST['renewal_id'];
    $admin_id = $_SESSION['admin_id'];
    
    // Get renewal details
    $renewal_query = "SELECT r.*, s.expiry_date, s.service_id 
                      FROM renewals r 
                      JOIN services s ON r.service_id = s.service_id 
                      WHERE r.renewal_id = $renewal_id";
    $renewal_result = mysqli_query($conn, $renewal_query);
    $renewal = mysqli_fetch_assoc($renewal_result);
    
    if ($renewal) {
        // Calculate new expiry date
        $current_expiry = $renewal['expiry_date'];
        $billing_cycle = $renewal['billing_cycle'];
        
        if ($billing_cycle == 'monthly') {
            $new_expiry = date('Y-m-d', strtotime($current_expiry . ' +1 month'));
        } else {
            $new_expiry = date('Y-m-d', strtotime($current_expiry . ' +1 year'));
        }
        
        // Update renewal status
        $update_renewal = "UPDATE renewals SET 
                           payment_status = 'paid',
                           new_expiry_date = '$new_expiry',
                           processed_by = $admin_id,
                           processed_at = NOW()
                           WHERE renewal_id = $renewal_id";
        
        // Update service expiry date
        $update_service = "UPDATE services SET expiry_date = '$new_expiry' WHERE service_id = {$renewal['service_id']}";
        
        // Add to payment history
        $add_payment = "INSERT INTO payment_history (user_id, renewal_id, service_id, amount, payment_type, payment_method, status, payment_date)
                        VALUES ({$renewal['user_id']}, $renewal_id, {$renewal['service_id']}, {$renewal['amount']}, 'renewal', 'Credit Card', 'completed', NOW())";
        
        if (mysqli_query($conn, $update_renewal) && mysqli_query($conn, $update_service) && mysqli_query($conn, $add_payment)) {
            // Send email notification
            $user_query = "SELECT email, name FROM users WHERE user_id = {$renewal['user_id']}";
            $user_result = mysqli_query($conn, $user_query);
            $user = mysqli_fetch_assoc($user_result);
            
            $service_query = "SELECT p.title FROM services s JOIN vps_plans p ON s.plan_id = p.plan_id WHERE s.service_id = {$renewal['service_id']}";
            $service_result = mysqli_query($conn, $service_query);
            $service = mysqli_fetch_assoc($service_result);
            
            $email_subject = "Service Renewed - " . SITE_NAME;
            $email_message = "
            <html>
            <body style='font-family: Arial, sans-serif;'>
                <h2 style='color: #0057FF;'>Service Renewed Successfully!</h2>
                <p>Dear " . htmlspecialchars($user['name']) . ",</p>
                <p>Your VPS service has been successfully renewed.</p>
                <h3>Renewal Details:</h3>
                <ul>
                    <li><strong>Service ID:</strong> #{$renewal['service_id']}</li>
                    <li><strong>Plan:</strong> {$service['title']}</li>
                    <li><strong>Amount Paid:</strong> $" . number_format($renewal['amount'], 2) . "</li>
                    <li><strong>Billing Cycle:</strong> " . ucfirst($billing_cycle) . "</li>
                    <li><strong>New Expiry Date:</strong> " . date('F d, Y', strtotime($new_expiry)) . "</li>
                </ul>
                <p>Thank you for your continued business!</p>
                <p>Best regards,<br>" . SITE_NAME . " Team</p>
            </body>
            </html>
            ";
            
            send_email($user['email'], $email_subject, $email_message);
            
            $success = 'Renewal processed successfully! Service expiry date updated to ' . date('M d, Y', strtotime($new_expiry));
        } else {
            $error = 'Failed to process renewal.';
        }
    }
}

// Get all renewals
$renewals_query = "SELECT r.*, u.name as user_name, u.email, s.service_id, p.title as plan_title, s.expiry_date
                   FROM renewals r
                   JOIN users u ON r.user_id = u.user_id
                   JOIN services s ON r.service_id = s.service_id
                   JOIN vps_plans p ON s.plan_id = p.plan_id
                   ORDER BY r.payment_status ASC, r.created_at DESC";
$renewals_result = mysqli_query($conn, $renewals_query);

// Get statistics
$pending_renewals = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM renewals WHERE payment_status = 'pending'"))['count'];
$paid_renewals = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM renewals WHERE payment_status = 'paid'"))['count'];
$total_renewal_revenue = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(amount), 0) as total FROM renewals WHERE payment_status = 'paid'"))['total'];

include 'includes/header.php';
?>

<div class="container-fluid px-4 py-4">
    <div class="row mb-4">
        <div class="col-md-12">
            <h2 class="fw-bold" style="color: var(--primary-blue);">
                <i class="bi bi-arrow-repeat"></i> Service Renewals
            </h2>
            <p class="text-muted">Manage customer service renewal requests and payments.</p>
        </div>
    </div>
    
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
    
    <!-- Statistics -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h3 class="fw-bold text-warning"><?php echo $pending_renewals; ?></h3>
                    <p class="text-muted mb-0">Pending Renewals</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h3 class="fw-bold text-success"><?php echo $paid_renewals; ?></h3>
                    <p class="text-muted mb-0">Completed Renewals</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h3 class="fw-bold text-primary">$<?php echo number_format($total_renewal_revenue, 2); ?></h3>
                    <p class="text-muted mb-0">Renewal Revenue</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Renewals Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0"><i class="bi bi-list-ul"></i> All Renewal Requests</h5>
        </div>
        <div class="card-body">
            <?php if (mysqli_num_rows($renewals_result) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Renewal ID</th>
                                <th>Customer</th>
                                <th>Service</th>
                                <th>Plan</th>
                                <th>Amount</th>
                                <th>Billing Cycle</th>
                                <th>Current Expiry</th>
                                <th>Status</th>
                                <th>Requested</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($renewal = mysqli_fetch_assoc($renewals_result)): ?>
                                <tr>
                                    <td>#<?php echo $renewal['renewal_id']; ?></td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($renewal['user_name']); ?></strong><br>
                                        <small class="text-muted"><?php echo htmlspecialchars($renewal['email']); ?></small>
                                    </td>
                                    <td>#<?php echo $renewal['service_id']; ?></td>
                                    <td><?php echo htmlspecialchars($renewal['plan_title']); ?></td>
                                    <td><strong>$<?php echo number_format($renewal['amount'], 2); ?></strong></td>
                                    <td>
                                        <span class="badge bg-info">
                                            <?php echo ucfirst($renewal['billing_cycle']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('M d, Y', strtotime($renewal['expiry_date'])); ?></td>
                                    <td>
                                        <?php
                                        $status_class = '';
                                        switch ($renewal['payment_status']) {
                                            case 'paid':
                                                $status_class = 'success';
                                                break;
                                            case 'pending':
                                                $status_class = 'warning';
                                                break;
                                            case 'failed':
                                                $status_class = 'danger';
                                                break;
                                        }
                                        ?>
                                        <span class="badge bg-<?php echo $status_class; ?>">
                                            <?php echo strtoupper($renewal['payment_status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('M d, Y', strtotime($renewal['created_at'])); ?></td>
                                    <td>
                                        <?php if ($renewal['payment_status'] == 'pending'): ?>
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="renewal_id" value="<?php echo $renewal['renewal_id']; ?>">
                                                <button type="submit" name="process_renewal" class="btn btn-sm btn-success"
                                                        onclick="return confirm('Confirm that payment has been received and process this renewal?');">
                                                    <i class="bi bi-check-circle"></i> Process
                                                </button>
                                            </form>
                                        <?php else: ?>
                                            <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#renewalModal<?php echo $renewal['renewal_id']; ?>">
                                                <i class="bi bi-eye"></i> View
                                            </button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                
                                <!-- Renewal Details Modal -->
                                <div class="modal fade" id="renewalModal<?php echo $renewal['renewal_id']; ?>" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Renewal Details #<?php echo $renewal['renewal_id']; ?></h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p><strong>Customer:</strong> <?php echo htmlspecialchars($renewal['user_name']); ?></p>
                                                <p><strong>Email:</strong> <?php echo htmlspecialchars($renewal['email']); ?></p>
                                                <p><strong>Service ID:</strong> #<?php echo $renewal['service_id']; ?></p>
                                                <p><strong>Plan:</strong> <?php echo htmlspecialchars($renewal['plan_title']); ?></p>
                                                <p><strong>Amount:</strong> $<?php echo number_format($renewal['amount'], 2); ?></p>
                                                <p><strong>Billing Cycle:</strong> <?php echo ucfirst($renewal['billing_cycle']); ?></p>
                                                <p><strong>Old Expiry:</strong> <?php echo date('M d, Y', strtotime($renewal['old_expiry_date'] ?? $renewal['expiry_date'])); ?></p>
                                                <?php if ($renewal['new_expiry_date']): ?>
                                                    <p><strong>New Expiry:</strong> <?php echo date('M d, Y', strtotime($renewal['new_expiry_date'])); ?></p>
                                                <?php endif; ?>
                                                <p><strong>Status:</strong> <span class="badge bg-<?php echo $status_class; ?>"><?php echo strtoupper($renewal['payment_status']); ?></span></p>
                                                <p><strong>Requested:</strong> <?php echo date('M d, Y H:i', strtotime($renewal['created_at'])); ?></p>
                                                <?php if ($renewal['processed_at']): ?>
                                                    <p><strong>Processed:</strong> <?php echo date('M d, Y H:i', strtotime($renewal['processed_at'])); ?></p>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="bi bi-arrow-repeat" style="font-size: 4rem; color: #ccc;"></i>
                    <p class="text-muted mt-3">No renewal requests yet.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
