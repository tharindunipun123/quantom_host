<?php
require_once 'config.php';

$page_title = 'VPS Plans';

// Fetch active VPS plans
$plans_query = "SELECT * FROM vps_plans WHERE active = 1 ORDER BY price_monthly ASC";
$plans_result = mysqli_query($conn, $plans_query);

// Handle Add to Cart
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_to_cart'])) {
    if (!is_logged_in()) {
        redirect('login.php');
    }
    
    $plan_id = clean_input($_POST['plan_id']);
    $billing_cycle = clean_input($_POST['billing_cycle']);
    $user_id = $_SESSION['user_id'];
    
    // Check if item already in cart
    $check_cart = "SELECT cart_id FROM cart WHERE user_id = $user_id AND plan_id = $plan_id AND billing_cycle = '$billing_cycle'";
    $check_result = mysqli_query($conn, $check_cart);
    
    if (mysqli_num_rows($check_result) == 0) {
        $insert_cart = "INSERT INTO cart (user_id, plan_id, billing_cycle) VALUES ($user_id, $plan_id, '$billing_cycle')";
        mysqli_query($conn, $insert_cart);
    }
    
    redirect('cart.php');
}

include 'includes/header.php';
?>

<div class="hero-section">
    <div class="container text-center">
        <h1 class="display-4 fw-bold mb-3">Choose Your Perfect VPS Plan</h1>
        <p class="lead">Enterprise-grade infrastructure with guaranteed performance and 24/7 support</p>
    </div>
</div>

<div class="container my-5">
    <div class="row g-4">
        <?php while ($plan = mysqli_fetch_assoc($plans_result)): ?>
            <div class="col-md-6 col-lg-3">
                <div class="card pricing-card h-100">
                    <div class="card-header text-center">
                        <h5 class="mb-0"><?php echo htmlspecialchars($plan['title']); ?></h5>
                    </div>
                    <div class="card-body d-flex flex-column">
                        <div class="text-center mb-4">
                            <h3 class="fw-bold" style="color: var(--primary-blue);">
                                <?php echo format_currency($plan['price_monthly']); ?>
                            </h3>
                            <small class="text-muted">per month</small>
                        </div>
                        
                        <ul class="list-unstyled mb-4 flex-grow-1">
                            <li class="mb-3">
                                <i class="bi bi-cpu text-primary me-2"></i>
                                <strong>CPU:</strong> <?php echo htmlspecialchars($plan['cpu']); ?>
                            </li>
                            <li class="mb-3">
                                <i class="bi bi-memory text-success me-2"></i>
                                <strong>RAM:</strong> <?php echo htmlspecialchars($plan['ram']); ?>
                            </li>
                            <li class="mb-3">
                                <i class="bi bi-device-hdd text-info me-2"></i>
                                <strong>Storage:</strong> <?php echo htmlspecialchars($plan['storage']); ?>
                            </li>
                            <li class="mb-3">
                                <i class="bi bi-speedometer2 text-warning me-2"></i>
                                <strong>Bandwidth:</strong> <?php echo htmlspecialchars($plan['bandwidth']); ?>
                            </li>
                            <li class="mb-3">
                                <i class="bi bi-shield-check text-success me-2"></i>
                                <strong>DDoS Protection</strong>
                            </li>
                            <li class="mb-3">
                                <i class="bi bi-key-fill text-primary me-2"></i>
                                <strong>Full Root Access</strong>
                            </li>
                        </ul>
                        
                        <form method="POST" action="">
                            <input type="hidden" name="plan_id" value="<?php echo $plan['plan_id']; ?>">
                            
                            <div class="mb-3">
                                <label class="form-label small">Select Billing Cycle:</label>
                                <select name="billing_cycle" class="form-select">
                                    <option value="monthly">Monthly - <?php echo format_currency($plan['price_monthly']); ?></option>
                                    <option value="yearly">Yearly - <?php echo format_currency($plan['price_yearly']); ?> (Save <?php echo round((1 - ($plan['price_yearly'] / ($plan['price_monthly'] * 12))) * 100); ?>%)</option>
                                </select>
                            </div>
                            
                            <button type="submit" name="add_to_cart" class="btn btn-orange w-100">
                                <i class="bi bi-cart-plus"></i> Add to Cart
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
    
    <!-- Features Section -->
    <div class="row mt-5 pt-5">
        <div class="col-md-12 text-center mb-4">
            <h3 class="fw-bold" style="color: var(--primary-blue);">All Plans Include</h3>
        </div>
        <div class="col-md-3 text-center mb-4">
            <i class="bi bi-lightning-charge-fill" style="font-size: 3rem; color: var(--primary-orange);"></i>
            <h6 class="mt-3 fw-bold">99.9% Uptime SLA</h6>
            <p class="text-muted small">Guaranteed reliability</p>
        </div>
        <div class="col-md-3 text-center mb-4">
            <i class="bi bi-hdd-rack-fill" style="font-size: 3rem; color: var(--primary-blue);"></i>
            <h6 class="mt-3 fw-bold">NVMe SSD Storage</h6>
            <p class="text-muted small">Ultra-fast performance</p>
        </div>
        <div class="col-md-3 text-center mb-4">
            <i class="bi bi-headset" style="font-size: 3rem; color: var(--primary-orange);"></i>
            <h6 class="mt-3 fw-bold">24/7 Support</h6>
            <p class="text-muted small">Expert assistance anytime</p>
        </div>
        <div class="col-md-3 text-center mb-4">
            <i class="bi bi-arrow-repeat" style="font-size: 3rem; color: var(--primary-blue);"></i>
            <h6 class="mt-3 fw-bold">Easy Upgrades</h6>
            <p class="text-muted small">Scale as you grow</p>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
