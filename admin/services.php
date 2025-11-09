<?php
require_once '../config.php';
require_admin();

$page_title = 'Services Management';

// Fetch all services
$services_query = "SELECT s.*, u.name, u.email, p.title as plan_title 
                   FROM services s 
                   JOIN users u ON s.user_id = u.user_id 
                   JOIN vps_plans p ON s.plan_id = p.plan_id 
                   ORDER BY s.created_at DESC";
$services_result = mysqli_query($conn, $services_query);

include 'includes/header.php';
?>

<div class="card">
    <div class="card-header bg-white">
        <h5 class="mb-0"><i class="bi bi-server"></i> All Services</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Service ID</th>
                        <th>Customer</th>
                        <th>Plan</th>
                        <th>Status</th>
                        <th>Region</th>
                        <th>Expiry Date</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($service = mysqli_fetch_assoc($services_result)): ?>
                        <tr>
                            <td><strong>#<?php echo $service['service_id']; ?></strong></td>
                            <td>
                                <?php echo htmlspecialchars($service['name']); ?><br>
                                <small class="text-muted"><?php echo htmlspecialchars($service['email']); ?></small>
                            </td>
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
                            <td><?php echo $service['region'] ? htmlspecialchars($service['region']) : '-'; ?></td>
                            <td>
                                <?php if ($service['expiry_date']): ?>
                                    <?php echo date('M d, Y', strtotime($service['expiry_date'])); ?>
                                <?php else: ?>
                                    <span class="text-muted">Not set</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo date('M d, Y', strtotime($service['created_at'])); ?></td>
                            <td>
                                <?php if ($service['status'] == 'pending'): ?>
                                    <a href="<?php echo SITE_URL; ?>/admin/activate-service.php?id=<?php echo $service['service_id']; ?>" 
                                       class="btn btn-sm btn-orange">
                                        <i class="bi bi-play-circle"></i> Activate
                                    </a>
                                <?php else: ?>
                                    <button class="btn btn-sm btn-outline-primary" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#serviceModal<?php echo $service['service_id']; ?>">
                                        <i class="bi bi-eye"></i> View
                                    </button>
                                <?php endif; ?>
                            </td>
                        </tr>
                        
                        <!-- Service Details Modal -->
                        <div class="modal fade" id="serviceModal<?php echo $service['service_id']; ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Service #<?php echo $service['service_id']; ?> Details</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <p><strong>Customer:</strong> <?php echo htmlspecialchars($service['name']); ?></p>
                                        <p><strong>Email:</strong> <?php echo htmlspecialchars($service['email']); ?></p>
                                        <p><strong>Plan:</strong> <?php echo htmlspecialchars($service['plan_title']); ?></p>
                                        <p><strong>Status:</strong> 
                                            <span class="badge bg-<?php echo $status_class; ?>">
                                                <?php echo strtoupper($service['status']); ?>
                                            </span>
                                        </p>
                                        
                                        <?php if ($service['status'] == 'active'): ?>
                                            <hr>
                                            <h6>Server Details:</h6>
                                            <p><strong>Username:</strong> <?php echo htmlspecialchars($service['server_username']); ?></p>
                                            <p><strong>Password:</strong> <?php echo htmlspecialchars($service['server_password']); ?></p>
                                            <p><strong>Region:</strong> <?php echo htmlspecialchars($service['region']); ?></p>
                                            <p><strong>Expiry Date:</strong> <?php echo $service['expiry_date'] ? date('F d, Y', strtotime($service['expiry_date'])) : 'Not set'; ?></p>
                                        <?php endif; ?>
                                        
                                        <p><strong>Created:</strong> <?php echo date('F d, Y H:i', strtotime($service['created_at'])); ?></p>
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
