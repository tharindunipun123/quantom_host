-- ============================================
-- QUICK UPDATE: USD Pricing + Historical Data
-- Run this in phpMyAdmin SQL tab
-- ============================================

-- 1. UPDATE VPS PLANS TO USD
UPDATE vps_plans SET price_monthly = 5.00, price_yearly = 50.00 WHERE title = 'Starter VPS';
UPDATE vps_plans SET price_monthly = 15.00, price_yearly = 150.00 WHERE title = 'Professional VPS';
UPDATE vps_plans SET price_monthly = 35.00, price_yearly = 350.00 WHERE title = 'Business VPS';
UPDATE vps_plans SET price_monthly = 65.00, price_yearly = 650.00 WHERE title = 'Enterprise VPS';

-- 2. CREATE USER (if not exists)
INSERT INTO users (name, email, password, created_at) 
VALUES ('Anudh Madawala', 'anudhmadawala@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2024-09-01 10:30:00')
ON DUPLICATE KEY UPDATE email = email;

-- 3. GET IDs (you'll need to replace these with actual values)
-- Run this first to get the IDs:
-- SELECT user_id FROM users WHERE email = 'anudhmadawala@gmail.com';
-- SELECT plan_id FROM vps_plans WHERE title = 'Business VPS';

-- Replace @USER_ID and @PLAN_ID below with the actual numbers

-- 4. FIRST PURCHASE - September 10, 2024
INSERT INTO orders (user_id, amount, payment_status, payment_link, created_at) 
VALUES (2, 35.00, 'paid', 'https://payment.quantumhost.cloud/pay/ORD-SEP-001', '2024-09-10 14:25:00');

INSERT INTO order_items (order_id, plan_id, billing_cycle, amount) 
VALUES (LAST_INSERT_ID(), 3, 'monthly', 35.00);

INSERT INTO services (user_id, plan_id, order_id, status, server_username, server_password, region, expiry_date, created_at) 
VALUES (2, 3, LAST_INSERT_ID(), 'active', 'vps_anudh_001', 'Secure@Pass2024!', 'Asia - Singapore', '2024-11-10', '2024-09-10 15:00:00');

-- 5. SECOND PURCHASE - October 15, 2024
INSERT INTO orders (user_id, amount, payment_status, payment_link, created_at) 
VALUES (2, 35.00, 'paid', 'https://payment.quantumhost.cloud/pay/ORD-OCT-002', '2024-10-15 11:45:00');

INSERT INTO order_items (order_id, plan_id, billing_cycle, amount) 
VALUES (LAST_INSERT_ID(), 3, 'monthly', 35.00);

INSERT INTO services (user_id, plan_id, order_id, status, server_username, server_password, region, expiry_date, created_at) 
VALUES (2, 3, LAST_INSERT_ID(), 'active', 'vps_anudh_002', 'Secure@Pass2024#', 'Europe - London', '2024-12-15', '2024-10-15 12:30:00');
