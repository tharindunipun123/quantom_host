<?php
require_once '../config.php';
require_admin();

$page_title = 'Users Management';

// Fetch all users with statistics
$users_query = "SELECT u.*, 
                COUNT(DISTINCT s.service_id) as total_services,
                COUNT(DISTINCT o.order_id) as total_orders,
                SUM(CASE WHEN o.payment_status = 'paid' THEN o.amount ELSE 0 END) as total_spent
                FROM users u 
                LEFT JOIN services s ON u.user_id = s.user_id 
                LEFT JOIN orders o ON u.user_id = o.user_id 
                GROUP BY u.user_id 
                ORDER BY u.created_at DESC";
$users_result = mysqli_query($conn, $users_query);

include 'includes/header.php';
?>

<div class="card">
    <div class="card-header bg-white">
        <h5 class="mb-0"><i class="bi bi-people"></i> All Users</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>User ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Services</th>
                        <th>Orders</th>
                        <th>Total Spent</th>
                        <th>Registered</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($user = mysqli_fetch_assoc($users_result)): ?>
                        <tr>
                            <td><strong><?php echo $user['user_id']; ?></strong></td>
                            <td><?php echo htmlspecialchars($user['name']); ?></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td>
                                <span class="badge bg-primary"><?php echo $user['total_services']; ?></span>
                            </td>
                            <td>
                                <span class="badge bg-info"><?php echo $user['total_orders']; ?></span>
                            </td>
                            <td>
                                <strong><?php echo format_currency($user['total_spent']); ?></strong>
                            </td>
                            <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#userModal<?php echo $user['user_id']; ?>">
                                    <i class="bi bi-eye"></i> View
                                </button>
                            </td>
                        </tr>
                        
                        <!-- User Details Modal -->
                        <div class="modal fade" id="userModal<?php echo $user['user_id']; ?>" tabindex="-1">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">User Details - <?php echo htmlspecialchars($user['name']); ?></h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <h6>Personal Information</h6>
                                                <p><strong>User ID:</strong> <?php echo $user['user_id']; ?></p>
                                                <p><strong>Name:</strong> <?php echo htmlspecialchars($user['name']); ?></p>
                                                <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
                                                <p><strong>Registered:</strong> <?php echo date('F d, Y', strtotime($user['created_at'])); ?></p>
                                            </div>
                                            <div class="col-md-6">
                                                <h6>Statistics</h6>
                                                <p><strong>Total Services:</strong> <?php echo $user['total_services']; ?></p>
                                                <p><strong>Total Orders:</strong> <?php echo $user['total_orders']; ?></p>
                                                <p><strong>Total Spent:</strong> <?php echo format_currency($user['total_spent']); ?></p>
                                            </div>
                                        </div>
                                        
                                        <hr>
                                        
                                        <h6>Recent Services</h6>
                                        <?php
                                        $user_services_query = "SELECT s.*, p.title 
                                                               FROM services s 
                                                               JOIN vps_plans p ON s.plan_id = p.plan_id 
                                                               WHERE s.user_id = " . $user['user_id'] . " 
                                                               ORDER BY s.created_at DESC 
                                                               LIMIT 5";
                                        $user_services_result = mysqli_query($conn, $user_services_query);
                                        ?>
                                        <?php if (mysqli_num_rows($user_services_result) > 0): ?>
                                            <table class="table table-sm">
                                                <thead>
                                                    <tr>
                                                        <th>Service ID</th>
                                                        <th>Plan</th>
                                                        <th>Status</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php while ($svc = mysqli_fetch_assoc($user_services_result)): ?>
                                                        <tr>
                                                            <td>#<?php echo $svc['service_id']; ?></td>
                                                            <td><?php echo htmlspecialchars($svc['title']); ?></td>
                                                            <td>
                                                                <span class="badge bg-<?php echo $svc['status'] == 'active' ? 'success' : 'warning'; ?>">
                                                                    <?php echo strtoupper($svc['status']); ?>
                                                                </span>
                                                            </td>
                                                        </tr>
                                                    <?php endwhile; ?>
                                                </tbody>
                                            </table>
                                        <?php else: ?>
                                            <p class="text-muted">No services yet.</p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
