<?php
require_once 'config.php';
require_login();

$page_title = 'Shopping Cart';
$user_id = $_SESSION['user_id'];

// Handle remove from cart
if (isset($_GET['remove'])) {
    $cart_id = clean_input($_GET['remove']);
    $delete_query = "DELETE FROM cart WHERE cart_id = $cart_id AND user_id = $user_id";
    mysqli_query($conn, $delete_query);
    redirect('cart.php');
}

// Fetch cart items
$cart_query = "SELECT c.*, p.title, p.cpu, p.ram, p.storage, p.price_monthly, p.price_yearly 
               FROM cart c 
               JOIN vps_plans p ON c.plan_id = p.plan_id 
               WHERE c.user_id = $user_id 
               ORDER BY c.created_at DESC";
$cart_result = mysqli_query($conn, $cart_query);

$total = 0;

include 'includes/header.php';
?>

<div class="container my-5">
    <div class="row mb-4">
        <div class="col-md-12">
            <h2 class="fw-bold" style="color: var(--primary-blue);">
                <i class="bi bi-cart3"></i> Shopping Cart
            </h2>
            <p class="text-muted">Review your items before checkout.</p>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-list-ul"></i> Cart Items</h5>
                </div>
                <div class="card-body">
                    <?php if (mysqli_num_rows($cart_result) > 0): ?>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Plan</th>
                                        <th>Specifications</th>
                                        <th>Billing Cycle</th>
                                        <th>Price</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($item = mysqli_fetch_assoc($cart_result)): ?>
                                        <?php
                                        $price = ($item['billing_cycle'] == 'monthly') ? $item['price_monthly'] : $item['price_yearly'];
                                        $total += $price;
                                        ?>
                                        <tr>
                                            <td>
                                                <strong><?php echo htmlspecialchars($item['title']); ?></strong>
                                            </td>
                                            <td>
                                                <small>
                                                    <?php echo htmlspecialchars($item['cpu']); ?><br>
                                                    <?php echo htmlspecialchars($item['ram']); ?><br>
                                                    <?php echo htmlspecialchars($item['storage']); ?>
                                                </small>
                                            </td>
                                            <td>
                                                <span class="badge badge-blue">
                                                    <?php echo strtoupper($item['billing_cycle']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <strong class="text-success">
                                                    <?php echo format_currency($price); ?>
                                                </strong>
                                            </td>
                                            <td>
                                                <a href="?remove=<?php echo $item['cart_id']; ?>" 
                                                   class="btn btn-sm btn-danger"
                                                   onclick="return confirm('Remove this item from cart?')">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <a href="<?php echo SITE_URL; ?>/vps-plans.php" class="btn btn-outline-primary">
                                <i class="bi bi-arrow-left"></i> Continue Shopping
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="bi bi-cart-x" style="font-size: 5rem; color: #ddd;"></i>
                            <h4 class="mt-4 mb-3">Your Cart is Empty</h4>
                            <p class="text-muted mb-4">Add some VPS plans to get started!</p>
                            <a href="<?php echo SITE_URL; ?>/vps-plans.php" class="btn btn-orange">
                                <i class="bi bi-cart-plus"></i> Browse VPS Plans
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <?php if (mysqli_num_rows($cart_result) > 0): ?>
            <?php mysqli_data_seek($cart_result, 0); // Reset pointer ?>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-receipt"></i> Order Summary</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-3">
                            <span>Subtotal:</span>
                            <strong><?php echo format_currency($total); ?></strong>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span>Tax:</span>
                            <strong>LKR 0.00</strong>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-4">
                            <h5 class="mb-0">Total:</h5>
                            <h5 class="mb-0 text-success"><?php echo format_currency($total); ?></h5>
                        </div>
                        
                        <a href="<?php echo SITE_URL; ?>/checkout.php" class="btn btn-orange w-100 btn-lg">
                            <i class="bi bi-credit-card"></i> Proceed to Checkout
                        </a>
                        
                        <div class="mt-4 text-center">
                            <small class="text-muted">
                                <i class="bi bi-shield-check"></i> Secure Checkout<br>
                                <i class="bi bi-lock-fill"></i> SSL Encrypted
                            </small>
                        </div>
                    </div>
                </div>
                
                <div class="card mt-3 bg-light">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3">
                            <i class="bi bi-info-circle"></i> What happens next?
                        </h6>
                        <ol class="small mb-0">
                            <li class="mb-2">Complete checkout</li>
                            <li class="mb-2">Receive payment link via email</li>
                            <li class="mb-2">Make payment</li>
                            <li class="mb-2">Admin activates your service</li>
                            <li>Start using your VPS!</li>
                        </ol>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
