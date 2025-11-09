<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>QuantumHost.cloud - Professional VPS Hosting</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    
    <!-- Custom CSS -->
    <style>
        :root {
            --primary-orange: #FF7A00;
            --primary-blue: #0057FF;
            --light-gray: #f8f9fa;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #ffffff;
        }
        
        .navbar {
            background: linear-gradient(135deg, var(--primary-blue) 0%, #003db3 100%);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 1rem 0;
        }
        
        .navbar-brand {
            font-size: 1.5rem;
            font-weight: 700;
            color: #ffffff !important;
        }
        
        .navbar-nav .nav-link {
            color: rgba(255,255,255,0.9) !important;
            font-weight: 500;
            margin: 0 0.5rem;
            transition: all 0.3s;
        }
        
        .navbar-nav .nav-link:hover {
            color: var(--primary-orange) !important;
        }
        
        .btn-orange {
            background-color: var(--primary-orange);
            border-color: var(--primary-orange);
            color: #ffffff;
            font-weight: 600;
            padding: 0.5rem 1.5rem;
            transition: all 0.3s;
        }
        
        .btn-orange:hover {
            background-color: #e66d00;
            border-color: #e66d00;
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(255,122,0,0.3);
        }
        
        .btn-blue {
            background-color: var(--primary-blue);
            border-color: var(--primary-blue);
            color: #ffffff;
            font-weight: 600;
            padding: 0.5rem 1.5rem;
            transition: all 0.3s;
        }
        
        .btn-blue:hover {
            background-color: #003db3;
            border-color: #003db3;
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,87,255,0.3);
        }
        
        .hero-section {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--primary-orange) 100%);
            color: #ffffff !important;
            padding: 4rem 0;
            margin-bottom: 3rem;
        }
        
        .hero-section h1,
        .hero-section h2,
        .hero-section h3,
        .hero-section h4,
        .hero-section h5,
        .hero-section h6,
        .hero-section p,
        .hero-section .lead {
            color: #ffffff !important;
        }
        
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            transition: all 0.3s;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(0,0,0,0.12);
        }
        
        .card-header {
            background: linear-gradient(135deg, var(--primary-blue) 0%, #003db3 100%);
            color: #ffffff;
            border: none;
            border-radius: 12px 12px 0 0 !important;
            padding: 1.5rem;
            font-weight: 600;
            font-size: 1.1rem;
        }
        
        .pricing-card {
            border: 2px solid #e9ecef;
            transition: all 0.3s;
        }
        
        .pricing-card:hover {
            border-color: var(--primary-orange);
        }
        
        .pricing-card .card-header {
            background: linear-gradient(135deg, var(--primary-orange) 0%, #e66d00 100%);
        }
        
        .badge-orange {
            background-color: var(--primary-orange);
        }
        
        .badge-blue {
            background-color: var(--primary-blue);
        }
        
        .badge-success {
            background-color: #28a745;
        }
        
        .badge-warning {
            background-color: #ffc107;
        }
        
        .badge-danger {
            background-color: #dc3545;
        }
        
        .alert {
            border-radius: 8px;
            border: none;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 0.2rem rgba(0,87,255,0.25);
        }
        
        .table {
            border-radius: 8px;
            overflow: hidden;
        }
        
        .table thead {
            background-color: var(--primary-blue);
            color: #ffffff;
        }
        
        footer {
            background-color: #1a1a1a;
            color: #ffffff !important;
            padding: 3rem 0 1rem;
            margin-top: 4rem;
        }
        
        footer h5,
        footer h6,
        footer p,
        footer .text-muted {
            color: rgba(255,255,255,0.9) !important;
        }
        
        footer a {
            color: rgba(255,255,255,0.8) !important;
            text-decoration: none;
            transition: color 0.3s;
        }
        
        footer a:hover {
            color: var(--primary-orange) !important;
        }
        
        .card-header h5,
        .card-header h6 {
            color: #ffffff !important;
        }
    </style>
    
    <!-- Tawk.io Live Chat -->
    <script type="text/javascript">
        var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
        (function(){
            var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
            s1.async=true;
            s1.src='https://embed.tawk.to/6869660f6cb5771918734a33/YOUR_WIDGET_ID';
            s1.charset='UTF-8';
            s1.setAttribute('crossorigin','*');
            s0.parentNode.insertBefore(s1,s0);
        })();
    </script>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="<?php echo SITE_URL; ?>">
                <i class="bi bi-cloud-fill"></i> QuantumHost.cloud
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo SITE_URL; ?>">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo SITE_URL; ?>/vps-plans.php">VPS Plans</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo SITE_URL; ?>/about.php">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo SITE_URL; ?>/contact.php">Contact</a>
                    </li>
                    <?php if (is_logged_in()): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo SITE_URL; ?>/dashboard.php">
                                <i class="bi bi-speedometer2"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo SITE_URL; ?>/cart.php">
                                <i class="bi bi-cart3"></i> Cart
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo SITE_URL; ?>/logout.php">Logout</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo SITE_URL; ?>/login.php">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-orange btn-sm ms-2" href="<?php echo SITE_URL; ?>/register.php">Get Started</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
