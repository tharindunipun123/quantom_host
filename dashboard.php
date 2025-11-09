<?php
require_once 'config.php';
require_login();

$page_title = 'Dashboard';
$user_id = $_SESSION['user_id'];

// Get statistics
$active_services_query = "SELECT COUNT(*) as count FROM services WHERE user_id = $user_id AND status = 'active'";
$active_services_result = mysqli_query($conn, $active_services_query);
$active_services = mysqli_fetch_assoc($active_services_result)['count'];

$pending_orders_query = "SELECT COUNT(*) as count FROM orders WHERE user_id = $user_id AND payment_status = 'pending'";
$pending_orders_result = mysqli_query($conn, $pending_orders_query);
$pending_orders = mysqli_fetch_assoc($pending_orders_result)['count'];

$next_expiry_query = "SELECT MIN(expiry_date) as next_expiry FROM services WHERE user_id = $user_id AND status = 'active' AND expiry_date IS NOT NULL";
$next_expiry_result = mysqli_query($conn, $next_expiry_query);
$next_expiry = mysqli_fetch_assoc($next_expiry_result)['next_expiry'];

// Get total spent (commented out)
// $total_spent_query = "SELECT COALESCE(SUM(amount), 0) as total FROM payment_history WHERE user_id = $user_id AND status = 'completed'";
// $total_spent_result = mysqli_query($conn, $total_spent_query);
// $total_spent = mysqli_fetch_assoc($total_spent_result)['total'];

// Get recent services
$recent_services_query = "SELECT s.*, p.title as plan_title 
                          FROM services s 
                          JOIN vps_plans p ON s.plan_id = p.plan_id 
                          WHERE s.user_id = $user_id 
                          ORDER BY s.created_at DESC 
                          LIMIT 5";
$recent_services_result = mysqli_query($conn, $recent_services_query);

// Get payment history
$payment_history_query = "SELECT ph.*, s.service_id, p.title as plan_title, o.order_id
                          FROM payment_history ph
                          LEFT JOIN services s ON ph.service_id = s.service_id
                          LEFT JOIN vps_plans p ON s.plan_id = p.plan_id
                          LEFT JOIN orders o ON ph.order_id = o.order_id
                          WHERE ph.user_id = $user_id
                          ORDER BY ph.payment_date DESC
                          LIMIT 10";
$payment_history_result = mysqli_query($conn, $payment_history_query);

include 'includes/header.php';
?>

<div class="container my-5">
    <div class="row mb-4">
        <div class="col-md-12">
            <h2 class="fw-bold" style="color: var(--primary-blue);">
                <i class="bi bi-speedometer2"></i> Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!
            </h2>
            <p class="text-muted">Manage your VPS services and account from here.</p>
        </div>
    </div>
    
    <!-- Statistics Cards -->
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <div class="mb-3">
                        <i class="bi bi-server" style="font-size: 3rem; color: var(--primary-blue);"></i>
                    </div>
                    <h3 class="fw-bold mb-2"><?php echo $active_services; ?></h3>
                    <p class="text-muted mb-0">Active Services</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <div class="mb-3">
                        <i class="bi bi-clock-history" style="font-size: 3rem; color: var(--primary-orange);"></i>
                    </div>
                    <h3 class="fw-bold mb-2"><?php echo $pending_orders; ?></h3>
                    <p class="text-muted mb-0">Pending Orders</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <div class="mb-3">
                        <i class="bi bi-calendar-event" style="font-size: 3rem; color: #28a745;"></i>
                    </div>
                    <h3 class="fw-bold mb-2">
                        <?php echo $next_expiry ? date('M d, Y', strtotime($next_expiry)) : 'N/A'; ?>
                    </h3>
                    <p class="text-muted mb-0">Next Expiry Date</p>
                </div>
            </div>
        </div>
        
        <!-- Total Spent Card (Commented Out) -->
        <?php /*
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <div class="mb-3">
                        <i class="bi bi-cash-stack" style="font-size: 3rem; color: var(--primary-blue);"></i>
                    </div>
                    <h3 class="fw-bold mb-2">$<?php echo number_format($total_spent, 2); ?></h3>
                    <p class="text-muted mb-0">Total Spent</p>
                </div>
            </div>
        </div>
        */ ?>
    </div>
    
    <!-- Quick Actions -->
    <div class="row mb-5">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-lightning-fill"></i> Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <a href="<?php echo SITE_URL; ?>/vps-plans.php" class="btn btn-orange w-100">
                                <i class="bi bi-cart-plus"></i> Order New VPS
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="<?php echo SITE_URL; ?>/my-services.php" class="btn btn-blue w-100">
                                <i class="bi bi-server"></i> My Services
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="<?php echo SITE_URL; ?>/cart.php" class="btn btn-outline-primary w-100">
                                <i class="bi bi-cart3"></i> View Cart
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="<?php echo SITE_URL; ?>/contact.php" class="btn btn-outline-secondary w-100">
                                <i class="bi bi-headset"></i> Support
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Recent Services -->
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-list-ul"></i> Recent Services</h5>
                    <a href="<?php echo SITE_URL; ?>/my-services.php" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
                <div class="card-body">
                    <?php if (mysqli_num_rows($recent_services_result) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Service ID</th>
                                        <th>Plan</th>
                                        <th>Status</th>
                                        <th>Expiry Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($service = mysqli_fetch_assoc($recent_services_result)): ?>
                                        <tr>
                                            <td>#<?php echo $service['service_id']; ?></td>
                                            <td><?php echo htmlspecialchars($service['plan_title']); ?></td>
                                            <td>
                                                <?php
                                                $status_class = '';
                                                switch ($service['status']) {
                                                    case 'active':
                                                        $status_class = 'success';
                                                        break;
                                                    case 'pending':
                                                        $status_class = 'warning';
                                                        break;
                                                    case 'expired':
                                                        $status_class = 'danger';
                                                        break;
                                                }
                                                ?>
                                                <span class="badge bg-<?php echo $status_class; ?>">
                                                    <?php echo strtoupper($service['status']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php echo $service['expiry_date'] ? date('M d, Y', strtotime($service['expiry_date'])) : 'N/A'; ?>
                                            </td>
                                            <td>
                                                <a href="<?php echo SITE_URL; ?>/service-view.php?id=<?php echo $service['service_id']; ?>" 
                                                   class="btn btn-sm btn-outline-primary">
                                                    <i class="bi bi-eye"></i> View
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="bi bi-inbox" style="font-size: 4rem; color: #ccc;"></i>
                            <p class="text-muted mt-3">No services yet. Order your first VPS now!</p>
                            <a href="<?php echo SITE_URL; ?>/vps-plans.php" class="btn btn-orange">
                                <i class="bi bi-cart-plus"></i> Browse Plans
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Payment History -->
    <div class="row mt-5">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-receipt"></i> Payment History</h5>
                    <a href="<?php echo SITE_URL; ?>/payment-methods.php" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-credit-card"></i> Manage Payment Methods
                    </a>
                </div>
                <div class="card-body">
                    <?php if (mysqli_num_rows($payment_history_result) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Description</th>
                                        <th>Type</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($payment = mysqli_fetch_assoc($payment_history_result)): ?>
                                        <tr>
                                            <td><?php echo date('M d, Y H:i', strtotime($payment['payment_date'])); ?></td>
                                            <td>
                                                <?php 
                                                if ($payment['payment_type'] == 'order') {
                                                    echo $payment['plan_title'] ? htmlspecialchars($payment['plan_title']) : 'VPS Order';
                                                    echo ' <small class="text-muted">(Order #' . $payment['order_id'] . ')</small>';
                                                } else {
                                                    echo 'Service Renewal';
                                                    echo ' <small class="text-muted">(Service #' . $payment['service_id'] . ')</small>';
                                                }
                                                ?>
                                            </td>
                                            <td>
                                                <span class="badge bg-<?php echo $payment['payment_type'] == 'order' ? 'primary' : 'info'; ?>">
                                                    <?php echo ucfirst($payment['payment_type']); ?>
                                                </span>
                                            </td>
                                            <td><strong>$<?php echo number_format($payment['amount'], 2); ?></strong></td>
                                            <td>
                                                <?php
                                                $status_class = '';
                                                switch ($payment['status']) {
                                                    case 'completed':
                                                        $status_class = 'success';
                                                        break;
                                                    case 'pending':
                                                        $status_class = 'warning';
                                                        break;
                                                    case 'failed':
                                                        $status_class = 'danger';
                                                        break;
                                                    case 'refunded':
                                                        $status_class = 'secondary';
                                                        break;
                                                }
                                                ?>
                                                <span class="badge bg-<?php echo $status_class; ?>">
                                                    <?php echo ucfirst($payment['status']); ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="bi bi-receipt" style="font-size: 4rem; color: #ccc;"></i>
                            <p class="text-muted mt-3">No payment history yet.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
