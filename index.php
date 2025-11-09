<?php
require_once 'config.php';

$page_title = 'Home';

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
        if (mysqli_query($conn, $insert_cart)) {
            redirect('cart.php');
        }
    } else {
        redirect('cart.php');
    }
}

include 'includes/header.php';
?>

<!-- Hero Section -->
<div class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <h1 class="display-4 fw-bold mb-3">Professional VPS Hosting</h1>
                <p class="lead mb-4">Powerful, Secure, and Reliable Servers for Your Business</p>
                <p class="fs-5 mb-4">
                    <i class="bi bi-check-circle-fill me-2"></i> 99.9% Uptime Guarantee<br>
                    <i class="bi bi-check-circle-fill me-2"></i> NVMe SSD Storage<br>
                    <i class="bi bi-check-circle-fill me-2"></i> 24/7 Expert Support<br>
                    <i class="bi bi-check-circle-fill me-2"></i> Instant Activation
                </p>
                <a href="#pricing" class="btn btn-orange btn-lg me-3">
                    <i class="bi bi-rocket-takeoff"></i> View Plans
                </a>
                <a href="<?php echo SITE_URL; ?>/about.php" class="btn btn-outline-light btn-lg">
                    Learn More
                </a>
            </div>
            <div class="col-lg-6 text-center">
                <i class="bi bi-server" style="font-size: 15rem; opacity: 0.2;"></i>
            </div>
        </div>
    </div>
</div>

<!-- VPS Pricing Section -->
<div class="container my-5" id="pricing">
    <div class="text-center mb-5">
        <h2 class="display-5 fw-bold mb-3" style="color: var(--primary-blue);">VPS Hosting Plans</h2>
        <p class="lead text-muted">Choose the perfect plan for your needs. All plans include full root access and DDoS protection.</p>
    </div>
    
    <div class="row g-4">
        <?php while ($plan = mysqli_fetch_assoc($plans_result)): ?>
            <div class="col-md-6 col-lg-3">
                <div class="card pricing-card h-100">
                    <div class="card-header text-center">
                        <h5 class="mb-0"><?php echo htmlspecialchars($plan['title']); ?></h5>
                    </div>
                    <div class="card-body">
                        <div class="text-center mb-4">
                            <h3 class="fw-bold" style="color: var(--primary-blue);">
                                <?php echo format_currency($plan['price_monthly']); ?>
                            </h3>
                            <small class="text-muted">per month</small>
                        </div>
                        
                        <ul class="list-unstyled mb-4">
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
                        </ul>
                        
                        <form method="POST" action="">
                            <input type="hidden" name="plan_id" value="<?php echo $plan['plan_id']; ?>">
                            
                            <div class="mb-3">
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
</div>

<!-- Why Choose Us Section -->
<div class="container my-5 py-5" style="background-color: var(--light-gray); border-radius: 12px;">
    <div class="text-center mb-5">
        <h2 class="display-6 fw-bold" style="color: var(--primary-blue);">Why Choose QuantumHost.cloud?</h2>
    </div>
    
    <div class="row g-4">
        <div class="col-md-6 col-lg-3 text-center">
            <div class="mb-3">
                <i class="bi bi-lightning-charge-fill" style="font-size: 3rem; color: var(--primary-orange);"></i>
            </div>
            <h5 class="fw-bold">99.9% Uptime</h5>
            <p class="text-muted">Enterprise-grade infrastructure with guaranteed uptime SLA</p>
        </div>
        
        <div class="col-md-6 col-lg-3 text-center">
            <div class="mb-3">
                <i class="bi bi-hdd-rack-fill" style="font-size: 3rem; color: var(--primary-blue);"></i>
            </div>
            <h5 class="fw-bold">NVMe SSD Storage</h5>
            <p class="text-muted">Ultra-fast NVMe drives for maximum performance</p>
        </div>
        
        <div class="col-md-6 col-lg-3 text-center">
            <div class="mb-3">
                <i class="bi bi-headset" style="font-size: 3rem; color: var(--primary-orange);"></i>
            </div>
            <h5 class="fw-bold">24/7 Support</h5>
            <p class="text-muted">Expert technical support available round the clock</p>
        </div>
        
        <div class="col-md-6 col-lg-3 text-center">
            <div class="mb-3">
                <i class="bi bi-shield-check" style="font-size: 3rem; color: var(--primary-blue);"></i>
            </div>
            <h5 class="fw-bold">DDoS Protection</h5>
            <p class="text-muted">Advanced security with built-in DDoS mitigation</p>
        </div>
    </div>
</div>

<!-- Features Section -->
<div class="container my-5">
    <div class="row align-items-center">
        <div class="col-lg-6 mb-4 mb-lg-0">
            <h2 class="display-6 fw-bold mb-4" style="color: var(--primary-blue);">Enterprise-Grade Infrastructure</h2>
            <p class="lead mb-4">Our VPS hosting solutions are built on cutting-edge technology to deliver unmatched performance and reliability.</p>
            
            <div class="mb-3">
                <i class="bi bi-check-circle-fill me-2" style="color: var(--primary-orange);"></i>
                <strong>Full Root Access</strong> - Complete control over your server
            </div>
            <div class="mb-3">
                <i class="bi bi-check-circle-fill me-2" style="color: var(--primary-orange);"></i>
                <strong>Multiple OS Options</strong> - Ubuntu, CentOS, Debian, and more
            </div>
            <div class="mb-3">
                <i class="bi bi-check-circle-fill me-2" style="color: var(--primary-orange);"></i>
                <strong>Instant Provisioning</strong> - Get started in minutes
            </div>
            <div class="mb-3">
                <i class="bi bi-check-circle-fill me-2" style="color: var(--primary-orange);"></i>
                <strong>Scalable Resources</strong> - Upgrade anytime as you grow
            </div>
            
            <a href="<?php echo SITE_URL; ?>/register.php" class="btn btn-blue btn-lg mt-3">
                <i class="bi bi-rocket"></i> Get Started Now
            </a>
        </div>
        <div class="col-lg-6 text-center">
            <i class="bi bi-diagram-3-fill" style="font-size: 12rem; color: var(--primary-blue); opacity: 0.1;"></i>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
