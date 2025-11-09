<?php
require_once 'config.php';

$page_title = 'About Us';

include 'includes/header.php';
?>

<div class="hero-section">
    <div class="container text-center">
        <h1 class="display-4 fw-bold mb-3">About QuantumHost.cloud</h1>
        <p class="lead">Enterprise-Grade VPS Hosting Solutions Since 2015</p>
    </div>
</div>

<div class="container my-5">
    <!-- Who We Are -->
    <div class="row mb-5 align-items-center">
        <div class="col-lg-6 mb-4 mb-lg-0">
            <h2 class="fw-bold mb-4" style="color: var(--primary-blue);">Who We Are</h2>
            <p class="lead">QuantumHost.cloud is a leading provider of enterprise-grade VPS hosting solutions, serving thousands of businesses worldwide since 2015.</p>
            <p>We specialize in delivering high-performance, secure, and reliable virtual private servers backed by cutting-edge infrastructure and 24/7 expert support. Our mission is to empower businesses of all sizes with the tools and resources they need to succeed in the digital landscape.</p>
            <p>With data centers strategically located across the globe, we ensure low latency, high availability, and exceptional performance for your applications and services.</p>
        </div>
        <div class="col-lg-6 text-center">
            <i class="bi bi-building" style="font-size: 12rem; color: var(--primary-blue); opacity: 0.1;"></i>
        </div>
    </div>

    <!-- Our Infrastructure -->
    <div class="row mb-5 py-5" style="background-color: var(--light-gray); border-radius: 12px;">
        <div class="col-md-12 text-center mb-4">
            <h2 class="fw-bold" style="color: var(--primary-blue);">Our Infrastructure</h2>
            <p class="lead text-muted">Built on enterprise-grade technology for maximum performance</p>
        </div>
        
        <div class="col-md-3 text-center mb-4">
            <div class="mb-3">
                <i class="bi bi-hdd-rack-fill" style="font-size: 3.5rem; color: var(--primary-orange);"></i>
            </div>
            <h5 class="fw-bold">NVMe SSD Storage</h5>
            <p class="text-muted">Ultra-fast NVMe drives deliver up to 10x faster performance than traditional SSDs</p>
        </div>
        
        <div class="col-md-3 text-center mb-4">
            <div class="mb-3">
                <i class="bi bi-cpu-fill" style="font-size: 3.5rem; color: var(--primary-blue);"></i>
            </div>
            <h5 class="fw-bold">Latest Generation CPUs</h5>
            <p class="text-muted">Powered by Intel Xeon and AMD EPYC processors for maximum computing power</p>
        </div>
        
        <div class="col-md-3 text-center mb-4">
            <div class="mb-3">
                <i class="bi bi-globe" style="font-size: 3.5rem; color: var(--primary-orange);"></i>
            </div>
            <h5 class="fw-bold">Global Network</h5>
            <p class="text-muted">Multiple data centers worldwide with premium bandwidth and low latency</p>
        </div>
        
        <div class="col-md-3 text-center mb-4">
            <div class="mb-3">
                <i class="bi bi-shield-fill-check" style="font-size: 3.5rem; color: var(--primary-blue);"></i>
            </div>
            <h5 class="fw-bold">Advanced Security</h5>
            <p class="text-muted">DDoS protection, firewalls, and regular security updates included</p>
        </div>
    </div>

    <!-- Our Mission -->
    <div class="row mb-5 align-items-center">
        <div class="col-lg-6 text-center mb-4 mb-lg-0">
            <i class="bi bi-rocket-takeoff-fill" style="font-size: 12rem; color: var(--primary-orange); opacity: 0.1;"></i>
        </div>
        <div class="col-lg-6">
            <h2 class="fw-bold mb-4" style="color: var(--primary-blue);">Our Mission</h2>
            <p class="lead">To provide world-class VPS hosting solutions that enable businesses to scale, innovate, and succeed without limitations.</p>
            <p>We believe that every business deserves access to enterprise-grade infrastructure without the enterprise price tag. Our commitment is to deliver:</p>
            <ul class="list-unstyled">
                <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Uncompromising performance and reliability</li>
                <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Transparent and competitive pricing</li>
                <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Expert technical support when you need it</li>
                <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Continuous innovation and improvement</li>
                <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Customer success as our top priority</li>
            </ul>
        </div>
    </div>

    <!-- Why Customers Trust Us -->
    <div class="row mb-5 py-5">
        <div class="col-md-12 text-center mb-5">
            <h2 class="fw-bold" style="color: var(--primary-blue);">Why Customers Trust Us</h2>
            <p class="lead text-muted">Proven track record of excellence and reliability</p>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <div class="mb-3">
                        <i class="bi bi-award-fill" style="font-size: 3rem; color: var(--primary-orange);"></i>
                    </div>
                    <h5 class="fw-bold mb-3">Industry Experience</h5>
                    <p class="text-muted">Over 8 years of experience in providing enterprise-grade hosting solutions to businesses worldwide.</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <div class="mb-3">
                        <i class="bi bi-lightning-charge-fill" style="font-size: 3rem; color: var(--primary-blue);"></i>
                    </div>
                    <h5 class="fw-bold mb-3">99.9% Uptime SLA</h5>
                    <p class="text-muted">Guaranteed uptime backed by redundant infrastructure and proactive monitoring systems.</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <div class="mb-3">
                        <i class="bi bi-headset" style="font-size: 3rem; color: var(--primary-orange);"></i>
                    </div>
                    <h5 class="fw-bold mb-3">24/7 Expert Support</h5>
                    <p class="text-muted">Our technical support team is available round the clock to assist you with any issues.</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <div class="mb-3">
                        <i class="bi bi-people-fill" style="font-size: 3rem; color: var(--primary-blue);"></i>
                    </div>
                    <h5 class="fw-bold mb-3">10,000+ Customers</h5>
                    <p class="text-muted">Trusted by thousands of businesses, developers, and enterprises across the globe.</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <div class="mb-3">
                        <i class="bi bi-shield-check" style="font-size: 3rem; color: var(--primary-orange);"></i>
                    </div>
                    <h5 class="fw-bold mb-3">Enterprise Security</h5>
                    <p class="text-muted">Advanced security measures including DDoS protection, firewalls, and regular audits.</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <div class="mb-3">
                        <i class="bi bi-graph-up-arrow" style="font-size: 3rem; color: var(--primary-blue);"></i>
                    </div>
                    <h5 class="fw-bold mb-3">Scalable Solutions</h5>
                    <p class="text-muted">Easily upgrade your resources as your business grows without any downtime.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics -->
    <div class="row text-center py-5" style="background: linear-gradient(135deg, var(--primary-blue) 0%, var(--primary-orange) 100%); border-radius: 12px; color: white;">
        <div class="col-md-3 mb-4 mb-md-0">
            <h2 class="display-4 fw-bold">8+</h2>
            <p class="lead mb-0">Years in Business</p>
        </div>
        <div class="col-md-3 mb-4 mb-md-0">
            <h2 class="display-4 fw-bold">10K+</h2>
            <p class="lead mb-0">Happy Customers</p>
        </div>
        <div class="col-md-3 mb-4 mb-md-0">
            <h2 class="display-4 fw-bold">99.9%</h2>
            <p class="lead mb-0">Uptime Guarantee</p>
        </div>
        <div class="col-md-3">
            <h2 class="display-4 fw-bold">24/7</h2>
            <p class="lead mb-0">Expert Support</p>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="row mt-5 text-center">
        <div class="col-md-12">
            <h3 class="fw-bold mb-4" style="color: var(--primary-blue);">Ready to Get Started?</h3>
            <p class="lead mb-4">Join thousands of satisfied customers and experience the QuantumHost.cloud difference.</p>
            <a href="<?php echo SITE_URL; ?>/vps-plans.php" class="btn btn-orange btn-lg me-3">
                <i class="bi bi-rocket-takeoff"></i> View Plans
            </a>
            <a href="<?php echo SITE_URL; ?>/contact.php" class="btn btn-outline-primary btn-lg">
                <i class="bi bi-envelope"></i> Contact Us
            </a>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
