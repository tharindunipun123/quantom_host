<?php
require_once 'config.php';
$page_title = 'Privacy Policy';
include 'includes/header.php';
?>

<div class="hero-section">
    <div class="container text-center">
        <h1 class="display-4 fw-bold mb-3">Privacy Policy</h1>
        <p class="lead">Last Updated: <?php echo date('F d, Y'); ?></p>
    </div>
</div>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card">
                <div class="card-body p-5">
                    <h3 class="fw-bold mb-4" style="color: var(--primary-blue);">1. Information We Collect</h3>
                    <p>We collect information that you provide directly to us when you:</p>
                    <ul>
                        <li>Create an account or register for our services</li>
                        <li>Make a purchase or place an order</li>
                        <li>Contact us for support or inquiries</li>
                        <li>Subscribe to our newsletter or marketing communications</li>
                    </ul>
                    <p><strong>Information collected may include:</strong></p>
                    <ul>
                        <li>Name and contact information (email address, phone number)</li>
                        <li>Billing and payment information</li>
                        <li>Account credentials (username and password)</li>
                        <li>Server configuration and usage data</li>
                        <li>Communication preferences</li>
                    </ul>

                    <hr class="my-4">

                    <h3 class="fw-bold mb-4" style="color: var(--primary-blue);">2. How We Use Your Information</h3>
                    <p>We use the information we collect to:</p>
                    <ul>
                        <li>Provide, maintain, and improve our VPS hosting services</li>
                        <li>Process your transactions and send related information</li>
                        <li>Send you technical notices, updates, and support messages</li>
                        <li>Respond to your comments, questions, and customer service requests</li>
                        <li>Monitor and analyze trends, usage, and activities</li>
                        <li>Detect, prevent, and address technical issues and security threats</li>
                        <li>Comply with legal obligations and enforce our terms</li>
                    </ul>

                    <hr class="my-4">

                    <h3 class="fw-bold mb-4" style="color: var(--primary-blue);">3. Information Sharing and Disclosure</h3>
                    <p>We do not sell, trade, or rent your personal information to third parties. We may share your information only in the following circumstances:</p>
                    <ul>
                        <li><strong>Service Providers:</strong> With third-party vendors who perform services on our behalf (payment processing, data analysis, email delivery)</li>
                        <li><strong>Legal Requirements:</strong> When required by law or to respond to legal process</li>
                        <li><strong>Business Transfers:</strong> In connection with a merger, acquisition, or sale of assets</li>
                        <li><strong>With Your Consent:</strong> When you explicitly agree to share your information</li>
                    </ul>

                    <hr class="my-4">

                    <h3 class="fw-bold mb-4" style="color: var(--primary-blue);">4. Data Security</h3>
                    <p>We implement appropriate technical and organizational measures to protect your personal information against unauthorized access, alteration, disclosure, or destruction. These measures include:</p>
                    <ul>
                        <li>Encryption of data in transit and at rest</li>
                        <li>Regular security assessments and updates</li>
                        <li>Access controls and authentication mechanisms</li>
                        <li>Employee training on data protection</li>
                        <li>Secure data centers with physical security measures</li>
                    </ul>

                    <hr class="my-4">

                    <h3 class="fw-bold mb-4" style="color: var(--primary-blue);">5. Data Retention</h3>
                    <p>We retain your personal information for as long as necessary to:</p>
                    <ul>
                        <li>Provide you with our services</li>
                        <li>Comply with legal obligations</li>
                        <li>Resolve disputes and enforce our agreements</li>
                    </ul>
                    <p>When your information is no longer needed, we will securely delete or anonymize it.</p>

                    <hr class="my-4">

                    <h3 class="fw-bold mb-4" style="color: var(--primary-blue);">6. Your Rights and Choices</h3>
                    <p>You have the following rights regarding your personal information:</p>
                    <ul>
                        <li><strong>Access:</strong> Request access to your personal information</li>
                        <li><strong>Correction:</strong> Request correction of inaccurate information</li>
                        <li><strong>Deletion:</strong> Request deletion of your information</li>
                        <li><strong>Opt-Out:</strong> Unsubscribe from marketing communications</li>
                        <li><strong>Data Portability:</strong> Request a copy of your data in a portable format</li>
                    </ul>
                    <p>To exercise these rights, please contact us using the information provided below.</p>

                    <hr class="my-4">

                    <h3 class="fw-bold mb-4" style="color: var(--primary-blue);">7. Cookies and Tracking Technologies</h3>
                    <p>We use cookies and similar tracking technologies to:</p>
                    <ul>
                        <li>Remember your preferences and settings</li>
                        <li>Understand how you use our services</li>
                        <li>Improve our website and services</li>
                        <li>Provide personalized content</li>
                    </ul>
                    <p>You can control cookies through your browser settings. However, disabling cookies may affect your ability to use certain features of our services.</p>

                    <hr class="my-4">

                    <h3 class="fw-bold mb-4" style="color: var(--primary-blue);">8. Third-Party Links</h3>
                    <p>Our website may contain links to third-party websites. We are not responsible for the privacy practices of these external sites. We encourage you to read their privacy policies.</p>

                    <hr class="my-4">

                    <h3 class="fw-bold mb-4" style="color: var(--primary-blue);">9. Children's Privacy</h3>
                    <p>Our services are not intended for individuals under the age of 18. We do not knowingly collect personal information from children. If you believe we have collected information from a child, please contact us immediately.</p>

                    <hr class="my-4">

                    <h3 class="fw-bold mb-4" style="color: var(--primary-blue);">10. Changes to This Privacy Policy</h3>
                    <p>We may update this Privacy Policy from time to time. We will notify you of any changes by posting the new policy on this page and updating the "Last Updated" date. We encourage you to review this policy periodically.</p>

                    <hr class="my-4">

                    <h3 class="fw-bold mb-4" style="color: var(--primary-blue);">11. Contact Us</h3>
                    <p>If you have any questions about this Privacy Policy or our privacy practices, please contact us:</p>
                    <div class="alert alert-info">
                        <p class="mb-2"><strong>Email:</strong> privacy@quantumhost.cloud</p>
                        <p class="mb-0"><strong>Contact Form:</strong> <a href="<?php echo SITE_URL; ?>/contact.php">Submit a request</a></p>
                    </div>
                </div>
            </div>

            <div class="text-center mt-4">
                <a href="<?php echo SITE_URL; ?>/" class="btn btn-outline-primary">
                    <i class="bi bi-arrow-left"></i> Back to Home
                </a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
