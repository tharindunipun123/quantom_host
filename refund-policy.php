<?php
require_once 'config.php';
$page_title = 'Refund Policy';
include 'includes/header.php';
?>

<div class="hero-section">
    <div class="container text-center">
        <h1 class="display-4 fw-bold mb-3">Refund Policy</h1>
        <p class="lead">Last Updated: <?php echo date('F d, Y'); ?></p>
    </div>
</div>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card">
                <div class="card-body p-5">
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle-fill"></i> 
                        <strong>Customer Satisfaction:</strong> We strive to provide the best VPS hosting services. If you're not satisfied, please review our refund policy below.
                    </div>

                    <h3 class="fw-bold mb-4" style="color: var(--primary-blue);">1. Money-Back Guarantee</h3>
                    <p>We offer a <strong>7-day money-back guarantee</strong> for all new VPS hosting purchases.</p>
                    <ul>
                        <li>Applies to first-time customers only</li>
                        <li>Must be requested within 7 days of initial purchase</li>
                        <li>Full refund of the hosting fee (excluding setup fees, if any)</li>
                        <li>Does not apply to renewals or upgrades</li>
                    </ul>

                    <hr class="my-4">

                    <h3 class="fw-bold mb-4" style="color: var(--primary-blue);">2. Eligibility for Refunds</h3>
                    <p><strong>You are eligible for a refund if:</strong></p>
                    <ul>
                        <li>You are a first-time customer</li>
                        <li>You request a refund within 7 days of purchase</li>
                        <li>You have not violated our Terms of Service or Acceptable Use Policy</li>
                        <li>Your account is in good standing</li>
                    </ul>

                    <p class="mt-4"><strong>Refunds are NOT available for:</strong></p>
                    <ul>
                        <li>Service renewals (monthly or yearly)</li>
                        <li>Upgrades or downgrades</li>
                        <li>Additional services (backups, licenses, etc.)</li>
                        <li>Domain registrations or transfers</li>
                        <li>Accounts terminated for Terms of Service violations</li>
                        <li>Requests made after the 7-day period</li>
                        <li>Services used for more than 50% of the billing period</li>
                    </ul>

                    <hr class="my-4">

                    <h3 class="fw-bold mb-4" style="color: var(--primary-blue);">3. How to Request a Refund</h3>
                    <p>To request a refund, please follow these steps:</p>
                    <ol>
                        <li><strong>Contact Support:</strong> Submit a refund request through our <a href="<?php echo SITE_URL; ?>/contact.php">contact form</a></li>
                        <li><strong>Provide Information:</strong> Include your account email, order number, and reason for refund</li>
                        <li><strong>Wait for Review:</strong> Our team will review your request within 2-3 business days</li>
                        <li><strong>Receive Confirmation:</strong> You'll receive an email confirming approval or denial</li>
                        <li><strong>Processing Time:</strong> Approved refunds are processed within 5-10 business days</li>
                    </ol>

                    <hr class="my-4">

                    <h3 class="fw-bold mb-4" style="color: var(--primary-blue);">4. Refund Processing</h3>
                    <p><strong>4.1 Processing Time:</strong> Refunds are typically processed within 5-10 business days after approval.</p>
                    <p><strong>4.2 Refund Method:</strong> Refunds will be issued to the original payment method used for purchase.</p>
                    <p><strong>4.3 Bank Processing:</strong> Please allow an additional 3-5 business days for the refund to appear in your account, depending on your bank or card issuer.</p>
                    <p><strong>4.4 Partial Refunds:</strong> In some cases, partial refunds may be issued based on usage and circumstances.</p>

                    <hr class="my-4">

                    <h3 class="fw-bold mb-4" style="color: var(--primary-blue);">5. Service Cancellation</h3>
                    <p><strong>5.1 Cancellation Process:</strong> You can cancel your service at any time through your account dashboard.</p>
                    <p><strong>5.2 No Refund on Cancellation:</strong> Cancelling a service does not automatically entitle you to a refund unless within the 7-day guarantee period.</p>
                    <p><strong>5.3 Service Access:</strong> Upon cancellation, you will retain access to your service until the end of the current billing period.</p>
                    <p><strong>5.4 Data Retention:</strong> Your data will be retained for 7 days after service expiration, then permanently deleted.</p>

                    <hr class="my-4">

                    <h3 class="fw-bold mb-4" style="color: var(--primary-blue);">6. Chargebacks</h3>
                    <p>Filing a chargeback instead of contacting us for a refund may result in:</p>
                    <ul>
                        <li>Immediate account suspension</li>
                        <li>Permanent ban from our services</li>
                        <li>Loss of all data on your servers</li>
                        <li>Inability to receive future refunds</li>
                    </ul>
                    <p><strong>Please contact us first</strong> to resolve any billing issues before initiating a chargeback.</p>

                    <hr class="my-4">

                    <h3 class="fw-bold mb-4" style="color: var(--primary-blue);">7. Service Credits</h3>
                    <p>In lieu of refunds, we may offer service credits in certain situations:</p>
                    <ul>
                        <li>Extended downtime beyond our SLA guarantee</li>
                        <li>Service issues caused by our infrastructure</li>
                        <li>Billing errors or overcharges</li>
                    </ul>
                    <p>Service credits can be applied to future invoices and do not expire as long as your account remains active.</p>

                    <hr class="my-4">

                    <h3 class="fw-bold mb-4" style="color: var(--primary-blue);">8. Exceptions and Special Cases</h3>
                    <p><strong>8.1 Technical Issues:</strong> If you experience technical issues preventing service use, contact support immediately. We'll work to resolve the issue or consider a refund.</p>
                    <p><strong>8.2 Billing Errors:</strong> If you were incorrectly charged, we will issue a full refund regardless of the 7-day period.</p>
                    <p><strong>8.3 Service Unavailability:</strong> If we cannot provide the service you purchased, you're entitled to a full refund.</p>

                    <hr class="my-4">

                    <h3 class="fw-bold mb-4" style="color: var(--primary-blue);">9. Refund Policy Changes</h3>
                    <p>We reserve the right to modify this refund policy at any time. Changes will be effective immediately upon posting to our website. Your continued use of our services after changes constitutes acceptance of the updated policy.</p>

                    <hr class="my-4">

                    <h3 class="fw-bold mb-4" style="color: var(--primary-blue);">10. Contact Us</h3>
                    <p>If you have questions about our refund policy or wish to request a refund, please contact us:</p>
                    <div class="alert alert-info">
                        <p class="mb-2"><strong>Email:</strong> billing@quantumhost.cloud</p>
                        <p class="mb-0"><strong>Contact Form:</strong> <a href="<?php echo SITE_URL; ?>/contact.php">Submit a refund request</a></p>
                    </div>

                    <div class="alert alert-warning mt-4">
                        <i class="bi bi-exclamation-triangle-fill"></i> 
                        <strong>Important:</strong> Please review our <a href="<?php echo SITE_URL; ?>/terms-conditions.php">Terms & Conditions</a> for complete information about our services and policies.
                    </div>
                </div>
            </div>

            <div class="text-center mt-4">
                <a href="<?php echo SITE_URL; ?>/" class="btn btn-outline-primary">
                    <i class="bi bi-arrow-left"></i> Back to Home
                </a>
                <a href="<?php echo SITE_URL; ?>/contact.php" class="btn btn-orange">
                    <i class="bi bi-envelope-fill"></i> Contact Support
                </a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
