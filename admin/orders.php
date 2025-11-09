<?php
require_once '../config.php';
require_admin();

$page_title = 'Orders Management';
$success = '';

// Handle Mark as Paid
if (isset($_GET['mark_paid'])) {
    $order_id = clean_input($_GET['mark_paid']);
    $update_query = "UPDATE orders SET payment_status = 'paid' WHERE order_id = $order_id";
    if (mysqli_query($conn, $update_query)) {
        $success = 'Order marked as paid successfully!';
    }
}

// Fetch all orders
$orders_query = "SELECT o.*, u.name, u.email 
                 FROM orders o 
                 JOIN users u ON o.user_id = u.user_id 
                 ORDER BY o.created_at DESC";
$orders_result = mysqli_query($conn, $orders_query);

include 'includes/header.php';
?>

<?php if ($success): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle-fill"></i> <?php echo $success; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-header bg-white">
        <h5 class="mb-0"><i class="bi bi-receipt"></i> All Orders</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Email</th>
                        <th>Amount</th>
                        <th>Payment Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($order = mysqli_fetch_assoc($orders_result)): ?>
                        <tr>
                            <td><strong>#<?php echo $order['order_id']; ?></strong></td>
                            <td><?php echo htmlspecialchars($order['name']); ?></td>
                            <td><?php echo htmlspecialchars($order['email']); ?></td>
                            <td><strong><?php echo format_currency($order['amount']); ?></strong></td>
                            <td>
                                <span class="badge bg-<?php echo $order['payment_status'] == 'paid' ? 'success' : 'warning'; ?>">
                                    <?php echo strtoupper($order['payment_status']); ?>
                                </span>
                            </td>
                            <td><?php echo date('M d, Y H:i', strtotime($order['created_at'])); ?></td>
                            <td>
                                <?php if ($order['payment_status'] == 'pending'): ?>
                                    <a href="?mark_paid=<?php echo $order['order_id']; ?>" 
                                       class="btn btn-sm btn-success"
                                       onclick="return confirm('Mark this order as paid?')">
                                        <i class="bi bi-check-circle"></i> Mark Paid
                                    </a>
                                <?php else: ?>
                                    <span class="text-success"><i class="bi bi-check-circle-fill"></i> Paid</span>
                                <?php endif; ?>
                                <button class="btn btn-sm btn-outline-primary" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#orderModal<?php echo $order['order_id']; ?>">
                                    <i class="bi bi-eye"></i> View
                                </button>
                            </td>
                        </tr>
                        
                        <!-- Order Details Modal -->
                        <div class="modal fade" id="orderModal<?php echo $order['order_id']; ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Order #<?php echo $order['order_id']; ?> Details</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <?php
                                        $items_query = "SELECT oi.*, p.title 
                                                       FROM order_items oi 
                                                       JOIN vps_plans p ON oi.plan_id = p.plan_id 
                                                       WHERE oi.order_id = " . $order['order_id'];
                                        $items_result = mysqli_query($conn, $items_query);
                                        ?>
                                        <p><strong>Customer:</strong> <?php echo htmlspecialchars($order['name']); ?></p>
                                        <p><strong>Email:</strong> <?php echo htmlspecialchars($order['email']); ?></p>
                                        <p><strong>Date:</strong> <?php echo date('F d, Y H:i', strtotime($order['created_at'])); ?></p>
                                        
                                        <hr>
                                        <h6>Order Items:</h6>
                                        <table class="table table-sm">
                                            <thead>
                                                <tr>
                                                    <th>Plan</th>
                                                    <th>Cycle</th>
                                                    <th>Amount</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php while ($item = mysqli_fetch_assoc($items_result)): ?>
                                                    <tr>
                                                        <td><?php echo htmlspecialchars($item['title']); ?></td>
                                                        <td><?php echo ucfirst($item['billing_cycle']); ?></td>
                                                        <td><?php echo format_currency($item['amount']); ?></td>
                                                    </tr>
                                                <?php endwhile; ?>
                                            </tbody>
                                        </table>
                                        
                                        <hr>
                                        <p><strong>Total Amount:</strong> <span class="text-success"><?php echo format_currency($order['amount']); ?></span></p>
                                        
                                        <?php if ($order['payment_link']): ?>
                                            <p><strong>Payment Link:</strong><br>
                                            <a href="<?php echo $order['payment_link']; ?>" target="_blank" class="text-break"><?php echo $order['payment_link']; ?></a></p>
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
