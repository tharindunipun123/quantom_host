<?php
// ============================================
// QuantumHost.cloud Configuration File
// ============================================

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'quantumhost');

// Site Configuration
define('SITE_NAME', 'QuantumHost.cloud');
define('SITE_URL', 'http://localhost/webhost');
define('ADMIN_EMAIL', 'admin@quantumhost.cloud');

// Email Configuration (SMTP)
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'your-email@gmail.com');
define('SMTP_PASS', 'your-app-password');
define('SMTP_FROM', 'noreply@quantumhost.cloud');
define('SMTP_FROM_NAME', 'QuantumHost.cloud');

// Session Configuration
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 0); // Set to 1 if using HTTPS

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database Connection
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");

// Helper Functions
function redirect($url) {
    header("Location: " . SITE_URL . "/" . $url);
    exit();
}

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function is_admin_logged_in() {
    return isset($_SESSION['admin_id']);
}

function require_login() {
    if (!is_logged_in()) {
        redirect('login.php');
    }
}

function require_admin() {
    if (!is_admin_logged_in()) {
        redirect('admin/login.php');
    }
}

function require_admin_login() {
    if (!is_admin_logged_in()) {
        header("Location: " . SITE_URL . "/admin/login.php");
        exit();
    }
}

function clean_input($data) {
    global $conn;
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return mysqli_real_escape_string($conn, $data);
}

function send_email($to, $subject, $message) {
    $headers = "From: " . SMTP_FROM_NAME . " <" . SMTP_FROM . ">\r\n";
    $headers .= "Reply-To: " . SMTP_FROM . "\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    
    return mail($to, $subject, $message, $headers);
}

function format_currency($amount) {
    return '$' . number_format($amount, 2);
}

function generate_payment_link($order_id, $amount) {
    // Generate a dummy payment link (replace with actual payment gateway integration)
    return SITE_URL . "/payment.php?order=" . $order_id . "&amount=" . $amount . "&token=" . md5($order_id . time());
}
?>
