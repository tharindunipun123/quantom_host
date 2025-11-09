-- ============================================
-- Add Payment Methods & Renewal Features
-- ============================================

-- Create payment_methods table to store user credit card details
CREATE TABLE IF NOT EXISTS payment_methods (
    payment_method_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    card_type ENUM('visa', 'mastercard', 'amex', 'discover') NOT NULL,
    card_holder_name VARCHAR(100) NOT NULL,
    card_number_last4 VARCHAR(4) NOT NULL,
    card_number_encrypted VARCHAR(255) NOT NULL,
    expiry_month VARCHAR(2) NOT NULL,
    expiry_year VARCHAR(4) NOT NULL,
    is_default BOOLEAN DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create renewals table to track service renewal requests
CREATE TABLE IF NOT EXISTS renewals (
    renewal_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    service_id INT UNSIGNED NOT NULL,
    user_id INT UNSIGNED NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    billing_cycle ENUM('monthly', 'yearly') NOT NULL DEFAULT 'monthly',
    payment_status ENUM('pending', 'paid', 'failed') NOT NULL DEFAULT 'pending',
    payment_link VARCHAR(255),
    payment_method_id INT UNSIGNED,
    old_expiry_date DATE,
    new_expiry_date DATE,
    processed_by INT UNSIGNED,
    processed_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (service_id) REFERENCES services(service_id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (payment_method_id) REFERENCES payment_methods(payment_method_id) ON DELETE SET NULL,
    FOREIGN KEY (processed_by) REFERENCES admin(admin_id) ON DELETE SET NULL,
    INDEX idx_service_id (service_id),
    INDEX idx_user_id (user_id),
    INDEX idx_payment_status (payment_status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create payment_history table for tracking all payments
CREATE TABLE IF NOT EXISTS payment_history (
    payment_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    order_id INT UNSIGNED,
    renewal_id INT UNSIGNED,
    service_id INT UNSIGNED,
    amount DECIMAL(10, 2) NOT NULL,
    payment_type ENUM('order', 'renewal') NOT NULL,
    payment_method VARCHAR(50),
    transaction_id VARCHAR(100),
    status ENUM('pending', 'completed', 'failed', 'refunded') NOT NULL DEFAULT 'pending',
    payment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE SET NULL,
    FOREIGN KEY (renewal_id) REFERENCES renewals(renewal_id) ON DELETE SET NULL,
    FOREIGN KEY (service_id) REFERENCES services(service_id) ON DELETE SET NULL,
    INDEX idx_user_id (user_id),
    INDEX idx_payment_date (payment_date),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Add sample payment method for existing user
INSERT INTO payment_methods (user_id, card_type, card_holder_name, card_number_last4, card_number_encrypted, expiry_month, expiry_year, is_default) 
SELECT user_id, 'visa', 'John Doe', '4242', 'encrypted_card_data_here', '12', '2026', 1
FROM users WHERE email = 'user@example.com' LIMIT 1;

-- Add sample payment method for anudhmadawala@gmail.com
INSERT INTO payment_methods (user_id, card_type, card_holder_name, card_number_last4, card_number_encrypted, expiry_month, expiry_year, is_default) 
SELECT user_id, 'mastercard', 'Anudh Madawala', '5555', 'encrypted_card_data_here', '09', '2027', 1
FROM users WHERE email = 'anudhmadawala@gmail.com' LIMIT 1;

-- Create payment history for existing orders
INSERT INTO payment_history (user_id, order_id, service_id, amount, payment_type, payment_method, status, payment_date)
SELECT o.user_id, o.order_id, s.service_id, o.amount, 'order', 'Credit Card', 
       CASE WHEN o.payment_status = 'paid' THEN 'completed' ELSE 'pending' END,
       o.created_at
FROM orders o
LEFT JOIN services s ON o.order_id = s.order_id
WHERE o.payment_status = 'paid';

-- Verification queries
SELECT 'Payment Methods Created:' as Info;
SELECT pm.payment_method_id, u.email, pm.card_type, pm.card_holder_name, 
       CONCAT('****', pm.card_number_last4) as card_number, 
       CONCAT(pm.expiry_month, '/', pm.expiry_year) as expiry
FROM payment_methods pm
JOIN users u ON pm.user_id = u.user_id;

SELECT 'Payment History Created:' as Info;
SELECT ph.payment_id, u.email, ph.amount, ph.payment_type, ph.status, ph.payment_date
FROM payment_history ph
JOIN users u ON ph.user_id = u.user_id
ORDER BY ph.payment_date DESC;

SELECT '✅ Database updated successfully with payment methods and renewal features!' as Summary;
