<?php
require_once 'config.php';
require_login();

$page_title = 'My Services';
$user_id = $_SESSION['user_id'];

// Fetch all services for the user
$services_query = "SELECT s.*, p.title as plan_title, p.cpu, p.ram, p.storage 
                   FROM services s 
                   JOIN vps_plans p ON s.plan_id = p.plan_id 
                   WHERE s.user_id = $user_id 
                   ORDER BY s.created_at DESC";
$services_result = mysqli_query($conn, $services_query);

include 'includes/header.php';
?>

<div class="container my-5">
    <div class="row mb-4">
        <div class="col-md-12">
            <h2 class="fw-bold" style="color: var(--primary-blue);">
                <i class="bi bi-server"></i> My VPS Services
            </h2>
            <p class="text-muted">View and manage all your VPS hosting services.</p>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-list-ul"></i> All Services</h5>
                    <a href="<?php echo SITE_URL; ?>/vps-plans.php" class="btn btn-orange btn-sm">
                        <i class="bi bi-plus-circle"></i> Order New VPS
                    </a>
                </div>
                <div class="card-body">
                    <?php if (mysqli_num_rows($services_result) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Service ID</th>
                                        <th>Plan Name</th>
                                        <th>Specifications</th>
                                        <th>Status</th>
                                        <th>Expiry Date</th>
                                        <th>Created</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($service = mysqli_fetch_assoc($services_result)): ?>
                                        <tr>
                                            <td>
                                                <strong>#<?php echo $service['service_id']; ?></strong>
                                            </td>
                                            <td>
                                                <strong><?php echo htmlspecialchars($service['plan_title']); ?></strong>
                                            </td>
                                            <td>
                                                <small>
                                                    <?php echo htmlspecialchars($service['cpu']); ?> | 
                                                    <?php echo htmlspecialchars($service['ram']); ?> | 
                                                    <?php echo htmlspecialchars($service['storage']); ?>
                                                </small>
                                            </td>
                                            <td>
                                                <?php
                                                $status_class = '';
                                                $status_icon = '';
                                                switch ($service['status']) {
                                                    case 'active':
                                                        $status_class = 'success';
                                                        $status_icon = 'check-circle-fill';
                                                        break;
                                                    case 'pending':
                                                        $status_class = 'warning';
                                                        $status_icon = 'clock-fill';
                                                        break;
                                                    case 'expired':
                                                        $status_class = 'danger';
                                                        $status_icon = 'x-circle-fill';
                                                        break;
                                                }
                                                ?>
                                                <span class="badge bg-<?php echo $status_class; ?>">
                                                    <i class="bi bi-<?php echo $status_icon; ?>"></i>
                                                    <?php echo strtoupper($service['status']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php if ($service['expiry_date']): ?>
                                                    <?php
                                                    $expiry = strtotime($service['expiry_date']);
                                                    $today = strtotime(date('Y-m-d'));
                                                    $days_left = floor(($expiry - $today) / (60 * 60 * 24));
                                                    ?>
                                                    <div>
                                                        <?php echo date('M d, Y', $expiry); ?>
                                                        <?php if ($days_left > 0 && $days_left <= 30): ?>
                                                            <br><small class="text-danger">(<?php echo $days_left; ?> days left)</small>
                                                        <?php endif; ?>
                                                    </div>
                                                <?php else: ?>
                                                    <span class="text-muted">N/A</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php echo date('M d, Y', strtotime($service['created_at'])); ?>
                                            </td>
                                            <td>
                                                <a href="<?php echo SITE_URL; ?>/service-view.php?id=<?php echo $service['service_id']; ?>" 
                                                   class="btn btn-sm btn-blue">
                                                    <i class="bi bi-eye"></i> Manage
                                                </a>
                                                <?php if ($service['status'] == 'active'): ?>
                                                    <a href="<?php echo SITE_URL; ?>/renew-service.php?id=<?php echo $service['service_id']; ?>" 
                                                       class="btn btn-sm btn-success">
                                                        <i class="bi bi-arrow-repeat"></i> Renew
                                                    </a>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="bi bi-inbox" style="font-size: 5rem; color: #ddd;"></i>
                            <h4 class="mt-4 mb-3">No Services Yet</h4>
                            <p class="text-muted mb-4">You haven't ordered any VPS services yet. Get started now!</p>
                            <a href="<?php echo SITE_URL; ?>/vps-plans.php" class="btn btn-orange btn-lg">
                                <i class="bi bi-cart-plus"></i> Browse VPS Plans
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Service Status Legend -->
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card bg-light">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">Service Status Guide:</h6>
                    <div class="row">
                        <div class="col-md-4">
                            <span class="badge bg-warning me-2">PENDING</span>
                            <small>Awaiting admin activation</small>
                        </div>
                        <div class="col-md-4">
                            <span class="badge bg-success me-2">ACTIVE</span>
                            <small>Service is running</small>
                        </div>
                        <div class="col-md-4">
                            <span class="badge bg-danger me-2">EXPIRED</span>
                            <small>Service has expired</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
