<?php
require_once '../config.php';
require_admin();

$page_title = 'VPS Plans Management';
$success = '';
$error = '';

// Handle Add/Edit Plan
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_plan'])) {
    $title = clean_input($_POST['title']);
    $cpu = clean_input($_POST['cpu']);
    $ram = clean_input($_POST['ram']);
    $storage = clean_input($_POST['storage']);
    $bandwidth = clean_input($_POST['bandwidth']);
    $price_monthly = clean_input($_POST['price_monthly']);
    $price_yearly = clean_input($_POST['price_yearly']);
    $active = isset($_POST['active']) ? 1 : 0;
    
    if (isset($_POST['plan_id']) && !empty($_POST['plan_id'])) {
        // Update existing plan
        $plan_id = clean_input($_POST['plan_id']);
        $update_query = "UPDATE vps_plans SET 
                        title = '$title',
                        cpu = '$cpu',
                        ram = '$ram',
                        storage = '$storage',
                        bandwidth = '$bandwidth',
                        price_monthly = $price_monthly,
                        price_yearly = $price_yearly,
                        active = $active
                        WHERE plan_id = $plan_id";
        
        if (mysqli_query($conn, $update_query)) {
            $success = 'Plan updated successfully!';
        } else {
            $error = 'Failed to update plan.';
        }
    } else {
        // Add new plan
        $insert_query = "INSERT INTO vps_plans (title, cpu, ram, storage, bandwidth, price_monthly, price_yearly, active) 
                        VALUES ('$title', '$cpu', '$ram', '$storage', '$bandwidth', $price_monthly, $price_yearly, $active)";
        
        if (mysqli_query($conn, $insert_query)) {
            $success = 'Plan added successfully!';
        } else {
            $error = 'Failed to add plan.';
        }
    }
}

// Handle Delete Plan
if (isset($_GET['delete'])) {
    $plan_id = clean_input($_GET['delete']);
    $delete_query = "DELETE FROM vps_plans WHERE plan_id = $plan_id";
    if (mysqli_query($conn, $delete_query)) {
        $success = 'Plan deleted successfully!';
    } else {
        $error = 'Cannot delete plan. It may be in use.';
    }
}

// Fetch all plans
$plans_query = "SELECT * FROM vps_plans ORDER BY price_monthly ASC";
$plans_result = mysqli_query($conn, $plans_query);

// Get plan for editing
$edit_plan = null;
if (isset($_GET['edit'])) {
    $edit_id = clean_input($_GET['edit']);
    $edit_query = "SELECT * FROM vps_plans WHERE plan_id = $edit_id";
    $edit_result = mysqli_query($conn, $edit_query);
    $edit_plan = mysqli_fetch_assoc($edit_result);
}

include 'includes/header.php';
?>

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
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="bi bi-<?php echo $edit_plan ? 'pencil' : 'plus-circle'; ?>"></i> 
                    <?php echo $edit_plan ? 'Edit Plan' : 'Add New Plan'; ?>
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" action="">
                    <?php if ($edit_plan): ?>
                        <input type="hidden" name="plan_id" value="<?php echo $edit_plan['plan_id']; ?>">
                    <?php endif; ?>
                    
                    <div class="mb-3">
                        <label class="form-label">Plan Title</label>
                        <input type="text" class="form-control" name="title" 
                               value="<?php echo $edit_plan ? htmlspecialchars($edit_plan['title']) : ''; ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">CPU</label>
                        <input type="text" class="form-control" name="cpu" 
                               value="<?php echo $edit_plan ? htmlspecialchars($edit_plan['cpu']) : ''; ?>" 
                               placeholder="e.g., 2 vCPU" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">RAM</label>
                        <input type="text" class="form-control" name="ram" 
                               value="<?php echo $edit_plan ? htmlspecialchars($edit_plan['ram']) : ''; ?>" 
                               placeholder="e.g., 4GB RAM" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Storage</label>
                        <input type="text" class="form-control" name="storage" 
                               value="<?php echo $edit_plan ? htmlspecialchars($edit_plan['storage']) : ''; ?>" 
                               placeholder="e.g., 80GB NVMe" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Bandwidth</label>
                        <input type="text" class="form-control" name="bandwidth" 
                               value="<?php echo $edit_plan ? htmlspecialchars($edit_plan['bandwidth']) : ''; ?>" 
                               placeholder="e.g., 1TB" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Monthly Price (LKR)</label>
                        <input type="number" step="0.01" class="form-control" name="price_monthly" 
                               value="<?php echo $edit_plan ? $edit_plan['price_monthly'] : ''; ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Yearly Price (LKR)</label>
                        <input type="number" step="0.01" class="form-control" name="price_yearly" 
                               value="<?php echo $edit_plan ? $edit_plan['price_yearly'] : ''; ?>" required>
                    </div>
                    
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" name="active" id="active" 
                               <?php echo (!$edit_plan || $edit_plan['active']) ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="active">Active</label>
                    </div>
                    
                    <button type="submit" name="save_plan" class="btn btn-orange w-100">
                        <i class="bi bi-save"></i> <?php echo $edit_plan ? 'Update Plan' : 'Add Plan'; ?>
                    </button>
                    
                    <?php if ($edit_plan): ?>
                        <a href="<?php echo SITE_URL; ?>/admin/plans.php" class="btn btn-outline-secondary w-100 mt-2">
                            Cancel
                        </a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-list-ul"></i> All VPS Plans</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Specs</th>
                                <th>Monthly</th>
                                <th>Yearly</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($plan = mysqli_fetch_assoc($plans_result)): ?>
                                <tr>
                                    <td><strong><?php echo $plan['plan_id']; ?></strong></td>
                                    <td><strong><?php echo htmlspecialchars($plan['title']); ?></strong></td>
                                    <td>
                                        <small>
                                            <?php echo htmlspecialchars($plan['cpu']); ?><br>
                                            <?php echo htmlspecialchars($plan['ram']); ?><br>
                                            <?php echo htmlspecialchars($plan['storage']); ?>
                                        </small>
                                    </td>
                                    <td><?php echo format_currency($plan['price_monthly']); ?></td>
                                    <td><?php echo format_currency($plan['price_yearly']); ?></td>
                                    <td>
                                        <span class="badge bg-<?php echo $plan['active'] ? 'success' : 'secondary'; ?>">
                                            <?php echo $plan['active'] ? 'Active' : 'Inactive'; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="?edit=<?php echo $plan['plan_id']; ?>" class="btn btn-sm btn-blue">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="?delete=<?php echo $plan['plan_id']; ?>" 
                                           class="btn btn-sm btn-danger"
                                           onclick="return confirm('Delete this plan?')">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
