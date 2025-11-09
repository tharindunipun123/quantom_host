<?php
require_once 'config.php';
require_login();

$page_title = 'Service Details';
$user_id = $_SESSION['user_id'];

// Get service ID
if (!isset($_GET['id'])) {
    redirect('my-services.php');
}

$service_id = clean_input($_GET['id']);

// Fetch service details
$service_query = "SELECT s.*, p.title as plan_title, p.cpu, p.ram, p.storage, p.bandwidth, 
                  o.order_id, oi.billing_cycle, oi.amount
                  FROM services s 
                  JOIN vps_plans p ON s.plan_id = p.plan_id 
                  JOIN orders o ON s.order_id = o.order_id
                  JOIN order_items oi ON o.order_id = oi.order_id AND s.plan_id = oi.plan_id
                  WHERE s.service_id = $service_id AND s.user_id = $user_id";
$service_result = mysqli_query($conn, $service_query);

if (mysqli_num_rows($service_result) == 0) {
    redirect('my-services.php');
}

$service = mysqli_fetch_assoc($service_result);

include 'includes/header.php';
?>

<div class="container my-5">
    <div class="row mb-4">
        <div class="col-md-12">
            <a href="<?php echo SITE_URL; ?>/my-services.php" class="btn btn-outline-secondary mb-3">
                <i class="bi bi-arrow-left"></i> Back to Services
            </a>
            <h2 class="fw-bold" style="color: var(--primary-blue);">
                <i class="bi bi-server"></i> Service Details #<?php echo $service['service_id']; ?>
            </h2>
        </div>
    </div>
    
    <div class="row">
        <!-- Service Status Card -->
        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-info-circle"></i> Status</h5>
                </div>
                <div class="card-body text-center">
                    <?php
                    $status_class = '';
                    $status_icon = '';
                    $status_text = '';
                    switch ($service['status']) {
                        case 'active':
                            $status_class = 'success';
                            $status_icon = 'check-circle-fill';
                            $status_text = 'Service is Active';
                            break;
                        case 'pending':
                            $status_class = 'warning';
                            $status_icon = 'clock-fill';
                            $status_text = 'Pending Activation';
                            break;
                        case 'expired':
                            $status_class = 'danger';
                            $status_icon = 'x-circle-fill';
                            $status_text = 'Service Expired';
                            break;
                    }
                    ?>
                    <div class="mb-3">
                        <i class="bi bi-<?php echo $status_icon; ?>" style="font-size: 4rem; color: var(--bs-<?php echo $status_class; ?>);"></i>
                    </div>
                    <h4 class="text-<?php echo $status_class; ?> mb-2"><?php echo strtoupper($service['status']); ?></h4>
                    <p class="text-muted"><?php echo $status_text; ?></p>
                    
                    <?php if ($service['status'] == 'pending'): ?>
                        <div class="alert alert-warning mt-3">
                            <i class="bi bi-hourglass-split"></i>
                            <strong>Awaiting Activation</strong><br>
                            <small>Our team will activate your service shortly after payment confirmation.</small>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Plan Details Card -->
        <div class="col-md-8 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-box"></i> Plan Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <strong>Plan Name:</strong>
                            <p class="mb-0"><?php echo htmlspecialchars($service['plan_title']); ?></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Billing Cycle:</strong>
                            <p class="mb-0">
                                <span class="badge badge-blue">
                                    <?php echo strtoupper($service['billing_cycle']); ?>
                                </span>
                            </p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>CPU:</strong>
                            <p class="mb-0"><i class="bi bi-cpu text-primary"></i> <?php echo htmlspecialchars($service['cpu']); ?></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>RAM:</strong>
                            <p class="mb-0"><i class="bi bi-memory text-success"></i> <?php echo htmlspecialchars($service['ram']); ?></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Storage:</strong>
                            <p class="mb-0"><i class="bi bi-device-hdd text-info"></i> <?php echo htmlspecialchars($service['storage']); ?></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Bandwidth:</strong>
                            <p class="mb-0"><i class="bi bi-speedometer2 text-warning"></i> <?php echo htmlspecialchars($service['bandwidth']); ?></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Amount Paid:</strong>
                            <p class="mb-0 text-success fw-bold"><?php echo format_currency($service['amount']); ?></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Order ID:</strong>
                            <p class="mb-0">#<?php echo $service['order_id']; ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php if ($service['status'] == 'active'): ?>
        <!-- Server Access Details -->
        <div class="row">
            <div class="col-md-12 mb-4">
                <div class="card border-success">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="bi bi-key-fill"></i> Server Access Details</h5>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle-fill"></i>
                            <strong>Important:</strong> Keep these credentials secure. Do not share them with anyone.
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <strong>Server Username:</strong>
                                <div class="input-group mt-2">
                                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($service['server_username']); ?>" readonly>
                                    <button class="btn btn-outline-secondary" onclick="copyToClipboard('<?php echo htmlspecialchars($service['server_username']); ?>')">
                                        <i class="bi bi-clipboard"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <strong>Server Password:</strong>
                                <div class="input-group mt-2">
                                    <input type="password" class="form-control" id="serverPassword" value="<?php echo htmlspecialchars($service['server_password']); ?>" readonly>
                                    <button class="btn btn-outline-secondary" onclick="togglePassword()">
                                        <i class="bi bi-eye" id="toggleIcon"></i>
                                    </button>
                                    <button class="btn btn-outline-secondary" onclick="copyToClipboard('<?php echo htmlspecialchars($service['server_password']); ?>')">
                                        <i class="bi bi-clipboard"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <strong>Region:</strong>
                                <p class="mt-2">
                                    <span class="badge bg-primary fs-6">
                                        <i class="bi bi-geo-alt-fill"></i> <?php echo htmlspecialchars($service['region']); ?>
                                    </span>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
    
    <!-- Service Timeline -->
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-calendar-event"></i> Service Timeline</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <strong>Created Date:</strong>
                            <p class="mb-0"><?php echo date('F d, Y', strtotime($service['created_at'])); ?></p>
                            <small class="text-muted"><?php echo date('h:i A', strtotime($service['created_at'])); ?></small>
                        </div>
                        <div class="col-md-4 mb-3">
                            <strong>Expiry Date:</strong>
                            <p class="mb-0">
                                <?php if ($service['expiry_date']): ?>
                                    <?php
                                    $expiry = strtotime($service['expiry_date']);
                                    $today = strtotime(date('Y-m-d'));
                                    $days_left = floor(($expiry - $today) / (60 * 60 * 24));
                                    ?>
                                    <?php echo date('F d, Y', $expiry); ?>
                                    <?php if ($days_left > 0): ?>
                                        <br><span class="badge bg-<?php echo $days_left <= 7 ? 'danger' : ($days_left <= 30 ? 'warning' : 'success'); ?>">
                                            <?php echo $days_left; ?> days remaining
                                        </span>
                                    <?php elseif ($days_left == 0): ?>
                                        <br><span class="badge bg-warning">Expires today</span>
                                    <?php else: ?>
                                        <br><span class="badge bg-danger">Expired</span>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="text-muted">Not set</span>
                                <?php endif; ?>
                            </p>
                        </div>
                        <div class="col-md-4 mb-3">
                            <strong>Service Duration:</strong>
                            <p class="mb-0">
                                <?php
                                $created = strtotime($service['created_at']);
                                $now = time();
                                $duration_days = floor(($now - $created) / (60 * 60 * 24));
                                echo $duration_days . ' days';
                                ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function togglePassword() {
    var passwordField = document.getElementById('serverPassword');
    var toggleIcon = document.getElementById('toggleIcon');
    
    if (passwordField.type === 'password') {
        passwordField.type = 'text';
        toggleIcon.classList.remove('bi-eye');
        toggleIcon.classList.add('bi-eye-slash');
    } else {
        passwordField.type = 'password';
        toggleIcon.classList.remove('bi-eye-slash');
        toggleIcon.classList.add('bi-eye');
    }
}

function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        alert('Copied to clipboard!');
    });
}
</script>

<?php include 'includes/footer.php'; ?>
