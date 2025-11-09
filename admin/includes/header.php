<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>Admin Panel - QuantumHost.cloud</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    
    <!-- Custom CSS -->
    <style>
        :root {
            --primary-orange: #FF7A00;
            --primary-blue: #0057FF;
            --sidebar-width: 250px;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }
        
        .admin-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: var(--sidebar-width);
            background: linear-gradient(180deg, var(--primary-blue) 0%, #003db3 100%);
            color: white;
            overflow-y: auto;
            z-index: 1000;
        }
        
        .admin-sidebar .brand {
            padding: 1.5rem;
            font-size: 1.3rem;
            font-weight: 700;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .admin-sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 0.75rem 1.5rem;
            transition: all 0.3s;
            border-left: 3px solid transparent;
        }
        
        .admin-sidebar .nav-link:hover,
        .admin-sidebar .nav-link.active {
            color: white;
            background-color: rgba(255,255,255,0.1);
            border-left-color: var(--primary-orange);
        }
        
        .admin-content {
            margin-left: var(--sidebar-width);
            padding: 2rem;
        }
        
        .admin-header {
            background: white;
            padding: 1rem 2rem;
            margin: -2rem -2rem 2rem -2rem;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        
        .stat-card {
            border-left: 4px solid var(--primary-blue);
        }
        
        .stat-card.orange {
            border-left-color: var(--primary-orange);
        }
        
        .btn-orange {
            background-color: var(--primary-orange);
            border-color: var(--primary-orange);
            color: white;
        }
        
        .btn-orange:hover {
            background-color: #e66d00;
            border-color: #e66d00;
            color: white;
        }
        
        .btn-blue {
            background-color: var(--primary-blue);
            border-color: var(--primary-blue);
            color: white;
        }
        
        .btn-blue:hover {
            background-color: #003db3;
            border-color: #003db3;
            color: white;
        }
        
        .table thead {
            background-color: var(--primary-blue);
            color: white;
        }
        
        .card {
            border: none;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        
        .badge-orange {
            background-color: var(--primary-orange);
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="admin-sidebar">
        <div class="brand">
            <i class="bi bi-shield-lock-fill"></i> Admin Panel
        </div>
        <nav class="nav flex-column">
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>" 
               href="<?php echo SITE_URL; ?>/admin/dashboard.php">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'plans.php' ? 'active' : ''; ?>" 
               href="<?php echo SITE_URL; ?>/admin/plans.php">
                <i class="bi bi-box"></i> VPS Plans
            </a>
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'orders.php' ? 'active' : ''; ?>" 
               href="<?php echo SITE_URL; ?>/admin/orders.php">
                <i class="bi bi-receipt"></i> Orders
            </a>
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'services.php' ? 'active' : ''; ?>" 
               href="<?php echo SITE_URL; ?>/admin/services.php">
                <i class="bi bi-server"></i> Services
            </a>
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'users.php' ? 'active' : ''; ?>" 
               href="<?php echo SITE_URL; ?>/admin/users.php">
                <i class="bi bi-people"></i> Users
            </a>
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'renewals.php' ? 'active' : ''; ?>" 
               href="<?php echo SITE_URL; ?>/admin/renewals.php">
                <i class="bi bi-arrow-repeat"></i> Renewals
            </a>
            <hr style="border-color: rgba(255,255,255,0.1);">
            <a class="nav-link" href="<?php echo SITE_URL; ?>/" target="_blank">
                <i class="bi bi-globe"></i> View Website
            </a>
            <a class="nav-link" href="<?php echo SITE_URL; ?>/admin/logout.php">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </nav>
    </div>
    
    <!-- Main Content -->
    <div class="admin-content">
        <div class="admin-header">
            <div class="d-flex justify-content-between align-items-center">
                <h4 class="mb-0" style="color: var(--primary-blue);">
                    <?php echo isset($page_title) ? $page_title : 'Admin Panel'; ?>
                </h4>
                <div>
                    <span class="text-muted">
                        <i class="bi bi-person-circle"></i> 
                        <?php echo isset($_SESSION['admin_username']) ? htmlspecialchars($_SESSION['admin_username']) : 'Admin'; ?>
                    </span>
                </div>
            </div>
        </div>
