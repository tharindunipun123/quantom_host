<?php
require_once '../config.php';
require_admin();

$page_title = 'Dashboard';

// Get statistics
$total_users_query = "SELECT COUNT(*) as count FROM users";
$total_users = mysqli_fetch_assoc(mysqli_query($conn, $total_users_query))['count'];

$total_orders_query = "SELECT COUNT(*) as count FROM orders";
$total_orders = mysqli_fetch_assoc(mysqli_query($conn, $total_orders_query))['count'];

$pending_payments_query = "SELECT COUNT(*) as count FROM orders WHERE payment_status = 'pending'";
$pending_payments = mysqli_fetch_assoc(mysqli_query($conn, $pending_payments_query))['count'];

$pending_services_query = "SELECT COUNT(*) as count FROM services WHERE status = 'pending'";
$pending_services = mysqli_fetch_assoc(mysqli_query($conn, $pending_services_query))['count'];

$active_services_query = "SELECT COUNT(*) as count FROM services WHERE status = 'active'";
$active_services = mysqli_fetch_assoc(mysqli_query($conn, $active_services_query))['count'];

$total_revenue_query = "SELECT SUM(amount) as total FROM orders WHERE payment_status = 'paid'";
$total_revenue = mysqli_fetch_assoc(mysqli_query($conn, $total_revenue_query))['total'] ?? 0;

// Recent orders
$recent_orders_query = "SELECT o.*, u.name, u.email 
                        FROM orders o 
                        JOIN users u ON o.user_id = u.user_id 
                        ORDER BY o.created_at DESC 
                        LIMIT 10";
$recent_orders_result = mysqli_query($conn, $recent_orders_query);

// Pending services
$pending_services_list_query = "SELECT s.*, u.name, u.email, p.title as plan_title 
                                 FROM services s 
                                 JOIN users u ON s.user_id = u.user_id 
                                 JOIN vps_plans p ON s.plan_id = p.plan_id 
                                 WHERE s.status = 'pending' 
                                 ORDER BY s.created_at DESC 
                                 LIMIT 5";
$pending_services_list_result = mysqli_query($conn, $pending_services_list_query);

include 'includes/header.php';
?>

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Total Users</h6>
                        <h3 class="mb-0"><?php echo $total_users; ?></h3>
                    </div>
                    <div>
                        <i class="bi bi-people" style="font-size: 2.5rem; color: var(--primary-blue); opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card stat-card orange">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Total Orders</h6>
                        <h3 class="mb-0"><?php echo $total_orders; ?></h3>
                    </div>
                    <div>
                        <i class="bi bi-receipt" style="font-size: 2.5rem; color: var(--primary-orange); opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Pending Payments</h6>
                        <h3 class="mb-0"><?php echo $pending_payments; ?></h3>
                    </div>
                    <div>
                        <i class="bi bi-clock-history" style="font-size: 2.5rem; color: #ffc107; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card stat-card orange">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Pending Services</h6>
                        <h3 class="mb-0"><?php echo $pending_services; ?></h3>
                    </div>
                    <div>
                        <i class="bi bi-hourglass-split" style="font-size: 2.5rem; color: var(--primary-orange); opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="card stat-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Active Services</h6>
                        <h3 class="mb-0"><?php echo $active_services; ?></h3>
                    </div>
                    <div>
                        <i class="bi bi-server" style="font-size: 2.5rem; color: #28a745; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card stat-card orange">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Total Revenue</h6>
                        <h3 class="mb-0"><?php echo format_currency($total_revenue); ?></h3>
                    </div>
                    <div>
                        <i class="bi bi-currency-dollar" style="font-size: 2.5rem; color: var(--primary-orange); opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-7">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-receipt"></i> Recent Orders</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($order = mysqli_fetch_assoc($recent_orders_result)): ?>
                                <tr>
                                    <td><strong>#<?php echo $order['order_id']; ?></strong></td>
                                    <td><?php echo htmlspecialchars($order['name']); ?></td>
                                    <td><?php echo format_currency($order['amount']); ?></td>
                                    <td>
                                        <span class="badge bg-<?php echo $order['payment_status'] == 'paid' ? 'success' : 'warning'; ?>">
                                            <?php echo strtoupper($order['payment_status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
                <div class="text-center mt-3">
                    <a href="<?php echo SITE_URL; ?>/admin/orders.php" class="btn btn-outline-primary">View All Orders</a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-5">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-hourglass-split"></i> Pending Activations</h5>
            </div>
            <div class="card-body">
                <?php if (mysqli_num_rows($pending_services_list_result) > 0): ?>
                    <div class="list-group list-group-flush">
                        <?php while ($service = mysqli_fetch_assoc($pending_services_list_result)): ?>
                            <div class="list-group-item px-0">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h6 class="mb-1"><?php echo htmlspecialchars($service['name']); ?></h6>
                                        <small class="text-muted"><?php echo htmlspecialchars($service['plan_title']); ?></small>
                                    </div>
                                    <a href="<?php echo SITE_URL; ?>/admin/activate-service.php?id=<?php echo $service['service_id']; ?>" 
                                       class="btn btn-sm btn-orange">
                                        Activate
                                    </a>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                    <div class="text-center mt-3">
                        <a href="<?php echo SITE_URL; ?>/admin/services.php" class="btn btn-outline-primary">View All Services</a>
                    </div>
                <?php else: ?>
                    <div class="text-center py-4">
                        <i class="bi bi-check-circle" style="font-size: 3rem; color: #28a745;"></i>
                        <p class="text-muted mt-2 mb-0">No pending activations</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
