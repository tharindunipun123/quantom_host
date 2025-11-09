-- ============================================
-- Task 1: Update VPS Plans to USD Pricing
-- Task 2: Add Historical Purchase Data for anudhmadawala@gmail.com
-- ============================================

-- ============================================
-- TASK 1: UPDATE ALL VPS PLANS TO USD PRICING
-- ============================================

-- Update all VPS plans with USD pricing
UPDATE vps_plans SET 
    price_monthly = 5.00,
    price_yearly = 50.00
WHERE title = 'Starter VPS';

UPDATE vps_plans SET 
    price_monthly = 15.00,
    price_yearly = 150.00
WHERE title = 'Professional VPS';

UPDATE vps_plans SET 
    price_monthly = 35.00,
    price_yearly = 350.00
WHERE title = 'Business VPS';

UPDATE vps_plans SET 
    price_monthly = 65.00,
    price_yearly = 650.00
WHERE title = 'Enterprise VPS';

-- ============================================
-- TASK 2: ADD HISTORICAL PURCHASE DATA
-- ============================================

-- Step 1: Create user if doesn't exist
INSERT INTO users (name, email, password, created_at) 
SELECT 'Anudh Madawala', 'anudhmadawala@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2024-09-01 10:30:00'
WHERE NOT EXISTS (
    SELECT 1 FROM users WHERE email = 'anudhmadawala@gmail.com'
);

-- Get the user_id and Business VPS plan_id for use in subsequent queries
SET @user_id = (SELECT user_id FROM users WHERE email = 'anudhmadawala@gmail.com');
SET @business_plan_id = (SELECT plan_id FROM vps_plans WHERE title = 'Business VPS');

-- ============================================
-- FIRST PURCHASE: September 10, 2024
-- ============================================

-- Create Order 1 (September 10, 2024)
INSERT INTO orders (user_id, amount, payment_status, payment_link, created_at) VALUES
(@user_id, 35.00, 'paid', 'https://payment.quantumhost.cloud/pay/ORD-SEP-001', '2024-09-10 14:25:00');

SET @order_id_1 = LAST_INSERT_ID();

-- Create Order Item 1
INSERT INTO order_items (order_id, plan_id, billing_cycle, amount) VALUES
(@order_id_1, @business_plan_id, 'monthly', 35.00);

-- Create Service 1 (Active - September 10, 2024)
INSERT INTO services (user_id, plan_id, order_id, status, server_username, server_password, region, expiry_date, created_at) VALUES
(@user_id, @business_plan_id, @order_id_1, 'active', 'vps_anudh_001', 'Secure@Pass2024!', 'Asia - Singapore', '2024-11-10', '2024-09-10 15:00:00');

-- ============================================
-- SECOND PURCHASE: October 15, 2024
-- ============================================

-- Create Order 2 (October 15, 2024)
INSERT INTO orders (user_id, amount, payment_status, payment_link, created_at) VALUES
(@user_id, 35.00, 'paid', 'https://payment.quantumhost.cloud/pay/ORD-OCT-002', '2024-10-15 11:45:00');

SET @order_id_2 = LAST_INSERT_ID();

-- Create Order Item 2
INSERT INTO order_items (order_id, plan_id, billing_cycle, amount) VALUES
(@order_id_2, @business_plan_id, 'monthly', 35.00);

-- Create Service 2 (Active - October 15, 2024)
INSERT INTO services (user_id, plan_id, order_id, status, server_username, server_password, region, expiry_date, created_at) VALUES
(@user_id, @business_plan_id, @order_id_2, 'active', 'vps_anudh_002', 'Secure@Pass2024#', 'Europe - London', '2024-12-15', '2024-10-15 12:30:00');

-- ============================================
-- VERIFICATION QUERIES
-- ============================================

-- Verify user exists
SELECT 'User Information:' as Info;
SELECT user_id, name, email, created_at FROM users WHERE email = 'anudhmadawala@gmail.com';

-- Verify orders
SELECT 'Orders for anudhmadawala@gmail.com:' as Info;
SELECT o.order_id, o.amount, o.payment_status, o.created_at 
FROM orders o 
WHERE o.user_id = @user_id 
ORDER BY o.created_at;

-- Verify services
SELECT 'Services for anudhmadawala@gmail.com:' as Info;
SELECT s.service_id, p.title as plan_name, s.status, s.server_username, s.region, s.expiry_date, s.created_at 
FROM services s 
JOIN vps_plans p ON s.plan_id = p.plan_id 
WHERE s.user_id = @user_id 
ORDER BY s.created_at;

-- Verify updated VPS plans pricing
SELECT 'Updated VPS Plans (USD):' as Info;
SELECT plan_id, title, cpu, ram, storage, 
       CONCAT('$', price_monthly) as monthly_price_usd, 
       CONCAT('$', price_yearly) as yearly_price_usd 
FROM vps_plans 
ORDER BY price_monthly;

-- ============================================
-- SUMMARY
-- ============================================
SELECT '
✅ TASK 1 COMPLETED: All VPS plans updated to USD pricing
✅ TASK 2 COMPLETED: Historical data added for anudhmadawala@gmail.com
   - User created/verified
   - 2 Business VPS purchases at $35/month
   - Purchase 1: September 10, 2024
   - Purchase 2: October 15, 2024
   - Both services are ACTIVE with server credentials
' as Summary;
