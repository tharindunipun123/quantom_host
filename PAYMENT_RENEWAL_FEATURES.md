# Payment Methods & Renewal Features Documentation

## 🎯 Overview

This document describes the new payment methods management and service renewal features added to QuantumHost.cloud.

## ✨ New Features

### 1. **Payment Methods Management**
- Users can save multiple credit/debit cards
- Support for Visa, Mastercard, American Express, and Discover
- Set default payment method
- Secure card storage (last 4 digits shown)
- Easy card management (add/delete/set default)

### 2. **Payment History Tracking**
- Complete payment history for all transactions
- Track both initial orders and renewals
- Payment status tracking (completed, pending, failed, refunded)
- Visible on user dashboard
- Detailed transaction information

### 3. **Service Renewal System**
- Users can request service renewals
- Choose monthly or yearly billing cycles
- Automatic payment link generation
- Email notifications
- Admin approval workflow

### 4. **Admin Renewal Processing**
- Dedicated admin panel for renewals
- View all renewal requests
- Process payments and extend services
- Automatic expiry date calculation
- Email notifications to customers

## 📁 New Files Created

### User Pages:
- `payment-methods.php` - Manage saved payment methods
- `renew-service.php` - Request service renewal

### Admin Pages:
- `admin/renewals.php` - Process renewal requests

### Setup Scripts:
- `setup_payment_renewal_features.php` - Automated setup script
- `add_payment_and_renewal_features.sql` - SQL schema

### Documentation:
- `PAYMENT_RENEWAL_FEATURES.md` - This file

## 🗄️ Database Changes

### New Tables:

#### 1. `payment_methods`
Stores user payment card information securely.

```sql
- payment_method_id (Primary Key)
- user_id (Foreign Key to users)
- card_type (visa, mastercard, amex, discover)
- card_holder_name
- card_number_last4 (Only last 4 digits stored)
- card_number_encrypted (Encrypted full number)
- expiry_month
- expiry_year
- is_default (Boolean)
- created_at
```

#### 2. `renewals`
Tracks service renewal requests and processing.

```sql
- renewal_id (Primary Key)
- service_id (Foreign Key to services)
- user_id (Foreign Key to users)
- amount
- billing_cycle (monthly, yearly)
- payment_status (pending, paid, failed)
- payment_link
- payment_method_id (Foreign Key to payment_methods)
- old_expiry_date
- new_expiry_date
- processed_by (Foreign Key to admin)
- processed_at
- created_at
```

#### 3. `payment_history`
Complete payment transaction history.

```sql
- payment_id (Primary Key)
- user_id (Foreign Key to users)
- order_id (Foreign Key to orders)
- renewal_id (Foreign Key to renewals)
- service_id (Foreign Key to services)
- amount
- payment_type (order, renewal)
- payment_method
- transaction_id
- status (pending, completed, failed, refunded)
- payment_date
```

## 🚀 Installation

### Step 1: Run Setup Script

Open in your browser:
```
http://localhost/webhost/setup_payment_renewal_features.php
```

This will:
- Create all necessary database tables
- Add sample payment methods for demo users
- Populate payment history from existing orders
- Verify everything is set up correctly

### Step 2: Delete Setup File

After successful setup, delete the setup file for security:
```
setup_payment_renewal_features.php
```

## 💡 How to Use

### For Customers:

#### Managing Payment Methods

1. **Add Payment Method:**
   - Go to Dashboard → "Manage Payment Methods"
   - Or directly: `http://localhost/webhost/payment-methods.php`
   - Fill in card details
   - Optionally set as default
   - Click "Add Payment Method"

2. **View Saved Cards:**
   - All saved cards displayed with last 4 digits
   - Card type (Visa/Mastercard) shown
   - Default card highlighted

3. **Delete Payment Method:**
   - Click "Delete" on any saved card
   - Confirm deletion

4. **Set Default Card:**
   - Click "Set Default" on preferred card

#### Viewing Payment History

1. **On Dashboard:**
   - Scroll to "Payment History" section
   - View all past payments
   - See payment type (Order/Renewal)
   - Check payment status

2. **Payment Details Include:**
   - Date and time
   - Description (plan name, order/service ID)
   - Amount paid
   - Payment status

#### Renewing Services

1. **From My Services Page:**
   - Go to "My Services"
   - Find active service
   - Click "Renew" button

2. **On Renewal Page:**
   - Review service details
   - Choose billing cycle (Monthly/Yearly)
   - Optionally select saved payment method
   - Click "Request Renewal"

3. **After Submission:**
   - Receive confirmation message
   - Get payment link via email
   - Complete payment
   - Wait for admin confirmation

4. **What Happens:**
   - Renewal request created
   - Payment link sent to email
   - Admin receives notification
   - After payment confirmed, service extended

### For Admins:

#### Processing Renewals

1. **Access Renewals Page:**
   - Login to admin panel
   - Click "Renewals" in sidebar
   - Or: `http://localhost/webhost/admin/renewals.php`

2. **View Statistics:**
   - Pending renewals count
   - Completed renewals count
   - Total renewal revenue

3. **Process Renewal:**
   - Find pending renewal in table
   - Verify payment received
   - Click "Process" button
   - Confirm action

4. **What Happens:**
   - Renewal marked as paid
   - Service expiry date automatically extended
   - Customer receives confirmation email
   - Payment added to history

5. **View Completed Renewals:**
   - Click "View" on processed renewals
   - See all renewal details
   - Check new expiry date
   - View processing information

## 📧 Email Notifications

### Renewal Request (to Customer):
- Sent when customer requests renewal
- Contains service details
- Includes payment link
- Shows billing cycle and amount

### Renewal Confirmation (to Customer):
- Sent when admin processes renewal
- Confirms payment received
- Shows new expiry date
- Thanks customer for business

## 🔒 Security Features

### Payment Card Storage:
- Only last 4 digits displayed
- Full card number encrypted
- PCI-DSS considerations noted
- Secure database storage

### Payment Processing:
- Admin approval required
- Payment verification workflow
- Transaction tracking
- Audit trail maintained

## 💰 Pricing & Billing

### Billing Cycles:
- **Monthly:** Pay monthly price
- **Yearly:** Pay yearly price (discounted)

### Renewal Pricing:
- Uses current plan pricing
- Same as original plan
- Discount shown for yearly

### Payment Flow:
1. Customer requests renewal
2. System generates payment link
3. Customer pays via link
4. Admin confirms payment
5. Service automatically extended

## 📊 Admin Dashboard Integration

### Renewal Statistics:
- Pending renewals count
- Completed renewals
- Revenue from renewals

### Quick Actions:
- Process pending renewals
- View renewal details
- Check payment status

## 🎨 UI Features

### User Dashboard:
- Payment history table
- Total spent statistic
- Quick access to payment methods
- Recent transactions

### Payment Methods Page:
- Card display with icons
- Default card indicator
- Easy add/delete actions
- Security notice

### Renewal Page:
- Service details summary
- Billing cycle selection
- Payment method dropdown
- Clear pricing display
- Process explanation

### Admin Renewals:
- Statistics cards
- Filterable table
- Status badges
- Quick process buttons
- Detail modals

## 🔧 Customization

### Adding New Card Types:
Edit the ENUM in `payment_methods` table:
```sql
ALTER TABLE payment_methods 
MODIFY card_type ENUM('visa', 'mastercard', 'amex', 'discover', 'new_type');
```

### Changing Renewal Workflow:
Modify `admin/renewals.php` to:
- Auto-approve renewals
- Add approval levels
- Integrate payment gateway
- Custom notifications

### Payment Gateway Integration:
Update `renew-service.php` to:
- Replace dummy payment links
- Add Stripe/PayPal integration
- Handle webhooks
- Process real payments

## 📝 Sample Data

### Demo Payment Methods:
- **user@example.com:** Visa •••• 4242
- **anudhmadawala@gmail.com:** Mastercard •••• 5555

### Test Workflow:
1. Login as user@example.com
2. Go to My Services
3. Click Renew on active service
4. Submit renewal request
5. Login as admin
6. Go to Renewals page
7. Process the renewal
8. Check user's payment history

## ⚠️ Important Notes

### For Development:
- Card encryption is basic (demo only)
- Payment links are dummy URLs
- Implement real payment gateway for production

### For Production:
- Use PCI-DSS compliant card storage
- Integrate real payment processor
- Enable SSL/HTTPS
- Add fraud detection
- Implement proper encryption
- Add payment webhooks
- Set up automated renewals

### Security Recommendations:
- Never store full card numbers unencrypted
- Use tokenization services
- Implement 3D Secure
- Add rate limiting
- Enable audit logging
- Regular security audits

## 🐛 Troubleshooting

### Payment History Not Showing:
- Run setup script again
- Check if payment_history table exists
- Verify orders have payment_status = 'paid'

### Can't Add Payment Method:
- Check payment_methods table exists
- Verify user is logged in
- Check card number length (13-19 digits)

### Renewal Not Processing:
- Verify service exists and is active
- Check renewal status is 'pending'
- Ensure admin is logged in
- Check service expiry_date field

### Email Not Sending:
- Configure SMTP in config.php
- Check send_email() function
- Verify email addresses
- Check spam folder

## 📞 Support

For issues or questions:
- Check TROUBLESHOOTING.md
- Review database schema
- Check error logs
- Contact support team

## 🎯 Future Enhancements

Potential additions:
- Automated renewal reminders
- Recurring payment setup
- Invoice generation
- Payment gateway integration
- Multi-currency support
- Subscription management
- Refund processing
- Payment analytics

---

**Version:** 1.0.0  
**Last Updated:** November 2024  
**Compatible with:** QuantumHost.cloud v1.0.0
