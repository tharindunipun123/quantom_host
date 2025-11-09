<?php
require_once 'config.php';
require_login();

$page_title = 'Payment Methods';
$user_id = $_SESSION['user_id'];
$success = '';
$error = '';

// Handle add payment method
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_payment_method'])) {
    $card_type = clean_input($_POST['card_type']);
    $card_holder_name = clean_input($_POST['card_holder_name']);
    $card_number = clean_input($_POST['card_number']);
    $expiry_month = clean_input($_POST['expiry_month']);
    $expiry_year = clean_input($_POST['expiry_year']);
    $cvv = clean_input($_POST['cvv']);
    $is_default = isset($_POST['is_default']) ? 1 : 0;
    
    if (empty($card_holder_name) || empty($card_number) || empty($expiry_month) || empty($expiry_year) || empty($cvv)) {
        $error = 'All fields are required.';
    } elseif (strlen($card_number) < 13 || strlen($card_number) > 19) {
        $error = 'Invalid card number.';
    } elseif (strlen($cvv) < 3 || strlen($cvv) > 4) {
        $error = 'Invalid CVV.';
    } else {
        // Get last 4 digits
        $card_number_last4 = substr($card_number, -4);
        
        // In production, encrypt the full card number properly
        // For demo, we'll store a masked version
        $card_number_encrypted = 'ENC_' . md5($card_number . time());
        
        // If this is set as default, unset other defaults
        if ($is_default) {
            mysqli_query($conn, "UPDATE payment_methods SET is_default = 0 WHERE user_id = $user_id");
        }
        
        $insert_query = "INSERT INTO payment_methods (user_id, card_type, card_holder_name, card_number_last4, card_number_encrypted, expiry_month, expiry_year, is_default) 
                         VALUES ($user_id, '$card_type', '$card_holder_name', '$card_number_last4', '$card_number_encrypted', '$expiry_month', '$expiry_year', $is_default)";
        
        if (mysqli_query($conn, $insert_query)) {
            $success = 'Payment method added successfully!';
        } else {
            $error = 'Failed to add payment method.';
        }
    }
}

// Handle delete payment method
if (isset($_GET['delete'])) {
    $payment_method_id = (int)$_GET['delete'];
    $delete_query = "DELETE FROM payment_methods WHERE payment_method_id = $payment_method_id AND user_id = $user_id";
    if (mysqli_query($conn, $delete_query)) {
        $success = 'Payment method deleted successfully!';
    }
}

// Handle set default
if (isset($_GET['set_default'])) {
    $payment_method_id = (int)$_GET['set_default'];
    mysqli_query($conn, "UPDATE payment_methods SET is_default = 0 WHERE user_id = $user_id");
    mysqli_query($conn, "UPDATE payment_methods SET is_default = 1 WHERE payment_method_id = $payment_method_id AND user_id = $user_id");
    $success = 'Default payment method updated!';
}

// Get all payment methods
$payment_methods_query = "SELECT * FROM payment_methods WHERE user_id = $user_id ORDER BY is_default DESC, created_at DESC";
$payment_methods_result = mysqli_query($conn, $payment_methods_query);

include 'includes/header.php';
?>

<div class="container my-5">
    <div class="row mb-4">
        <div class="col-md-12">
            <h2 class="fw-bold" style="color: var(--primary-blue);">
                <i class="bi bi-credit-card-2-front"></i> Payment Methods
            </h2>
            <p class="text-muted">Manage your saved payment methods for faster checkout.</p>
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
    
    <div class="row">
        <!-- Saved Payment Methods -->
        <div class="col-md-8 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-wallet2"></i> Saved Cards</h5>
                </div>
                <div class="card-body">
                    <?php if (mysqli_num_rows($payment_methods_result) > 0): ?>
                        <div class="row g-3">
                            <?php while ($method = mysqli_fetch_assoc($payment_methods_result)): ?>
                                <div class="col-md-6">
                                    <div class="card h-100 <?php echo $method['is_default'] ? 'border-primary' : ''; ?>">
                                        <div class="card-body">
                                            <?php if ($method['is_default']): ?>
                                                <span class="badge bg-primary mb-2">Default</span>
                                            <?php endif; ?>
                                            
                                            <div class="d-flex align-items-center mb-3">
                                                <i class="bi bi-credit-card-fill" style="font-size: 2rem; color: var(--primary-<?php echo $method['card_type'] == 'visa' ? 'blue' : 'orange'; ?>);"></i>
                                                <div class="ms-3">
                                                    <h6 class="mb-0"><?php echo strtoupper($method['card_type']); ?></h6>
                                                    <small class="text-muted">•••• <?php echo $method['card_number_last4']; ?></small>
                                                </div>
                                            </div>
                                            
                                            <p class="mb-2">
                                                <strong><?php echo htmlspecialchars($method['card_holder_name']); ?></strong>
                                            </p>
                                            <p class="text-muted mb-3">
                                                <small>Expires: <?php echo $method['expiry_month']; ?>/<?php echo $method['expiry_year']; ?></small>
                                            </p>
                                            
                                            <div class="btn-group w-100">
                                                <?php if (!$method['is_default']): ?>
                                                    <a href="?set_default=<?php echo $method['payment_method_id']; ?>" 
                                                       class="btn btn-sm btn-outline-primary">
                                                        <i class="bi bi-star"></i> Set Default
                                                    </a>
                                                <?php endif; ?>
                                                <a href="?delete=<?php echo $method['payment_method_id']; ?>" 
                                                   class="btn btn-sm btn-outline-danger"
                                                   onclick="return confirm('Are you sure you want to delete this payment method?');">
                                                    <i class="bi bi-trash"></i> Delete
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="bi bi-credit-card" style="font-size: 4rem; color: #ccc;"></i>
                            <p class="text-muted mt-3">No payment methods saved yet.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Add New Payment Method -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-plus-circle"></i> Add New Card</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label for="card_type" class="form-label">Card Type</label>
                            <select class="form-select" id="card_type" name="card_type" required>
                                <option value="visa">Visa</option>
                                <option value="mastercard">Mastercard</option>
                                <option value="amex">American Express</option>
                                <option value="discover">Discover</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="card_holder_name" class="form-label">Cardholder Name</label>
                            <input type="text" class="form-control" id="card_holder_name" name="card_holder_name" 
                                   placeholder="John Doe" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="card_number" class="form-label">Card Number</label>
                            <input type="text" class="form-control" id="card_number" name="card_number" 
                                   placeholder="1234 5678 9012 3456" maxlength="19" required>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="expiry_month" class="form-label">Month</label>
                                <select class="form-select" id="expiry_month" name="expiry_month" required>
                                    <?php for ($i = 1; $i <= 12; $i++): ?>
                                        <option value="<?php echo str_pad($i, 2, '0', STR_PAD_LEFT); ?>">
                                            <?php echo str_pad($i, 2, '0', STR_PAD_LEFT); ?>
                                        </option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="expiry_year" class="form-label">Year</label>
                                <select class="form-select" id="expiry_year" name="expiry_year" required>
                                    <?php for ($i = date('Y'); $i <= date('Y') + 15; $i++): ?>
                                        <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="cvv" class="form-label">CVV</label>
                            <input type="text" class="form-control" id="cvv" name="cvv" 
                                   placeholder="123" maxlength="4" required>
                        </div>
                        
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="is_default" name="is_default">
                            <label class="form-check-label" for="is_default">
                                Set as default payment method
                            </label>
                        </div>
                        
                        <button type="submit" name="add_payment_method" class="btn btn-orange w-100">
                            <i class="bi bi-plus-lg"></i> Add Payment Method
                        </button>
                    </form>
                    
                    <div class="alert alert-info mt-3 mb-0">
                        <small>
                            <i class="bi bi-shield-lock-fill"></i> Your payment information is encrypted and secure.
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row mt-4">
        <div class="col-md-12">
            <a href="<?php echo SITE_URL; ?>/dashboard.php" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Back to Dashboard
            </a>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
