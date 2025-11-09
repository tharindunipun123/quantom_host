# QuantumHost.cloud - Professional VPS Hosting Platform

A complete, production-ready VPS hosting website built with simple PHP and MySQL.

## 🚀 Features

### Customer Features
- **User Registration & Login** - Secure authentication system
- **VPS Plans Browsing** - View and compare different hosting plans
- **Shopping Cart** - Add multiple plans with different billing cycles
- **Checkout System** - Complete order placement with payment link generation
- **User Dashboard** - Overview of services, orders, and account statistics
- **Service Management** - View active services with server credentials
- **Service Details** - Access VPS login information and expiry dates
- **Contact Form** - Get in touch with support team

### Admin Features
- **Admin Dashboard** - Complete overview with statistics
- **VPS Plans Management** - Add, edit, delete hosting plans
- **Orders Management** - View all orders and mark as paid
- **Services Management** - View all services and their status
- **Service Activation** - Manually activate VPS with credentials
- **User Management** - View all users and their statistics
- **Email Notifications** - Automatic emails for orders and activations

## 📋 Requirements

- PHP 8.0 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- XAMPP/WAMP (for local development)

## 🛠️ Installation

### Step 1: Database Setup

1. Open phpMyAdmin or MySQL command line
2. Import the database schema:
   ```sql
   mysql -u root -p < database.sql
   ```
   Or manually run the SQL file in phpMyAdmin

### Step 2: Configuration

1. Open `config.php`
2. Update database credentials if needed:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('DB_NAME', 'quantumhost');
   ```

3. Update site URL:
   ```php
   define('SITE_URL', 'http://localhost/webhost');
   ```

4. Configure email settings (optional):
   ```php
   define('SMTP_HOST', 'smtp.gmail.com');
   define('SMTP_USER', 'your-email@gmail.com');
   define('SMTP_PASS', 'your-app-password');
   ```

### Step 3: Fix Passwords (Important!)

After importing the database, run the password fix script:

1. Open in browser: `http://localhost/webhost/fix_passwords.php`
2. This will update the admin and user passwords to work correctly
3. **Delete the file** `fix_passwords.php` after running it for security

### Step 4: Access the Website

1. **Customer Portal**: `http://localhost/webhost/`
2. **Admin Panel**: `http://localhost/webhost/admin/`

## 🔐 Default Credentials

### Customer Account
- **Email**: user@example.com
- **Password**: password123

### Admin Account
- **Username**: admin
- **Password**: admin123

## 📁 Project Structure

```
webhost/
├── admin/                      # Admin panel
│   ├── includes/              # Admin header/footer
│   ├── dashboard.php          # Admin dashboard
│   ├── plans.php              # Manage VPS plans
│   ├── orders.php             # Manage orders
│   ├── services.php           # Manage services
│   ├── activate-service.php   # Activate VPS
│   ├── users.php              # Manage users
│   ├── login.php              # Admin login
│   └── logout.php             # Admin logout
├── includes/                   # Shared includes
│   ├── header.php             # Main header
│   └── footer.php             # Main footer
├── config.php                 # Configuration file
├── database.sql               # Database schema
├── index.php                  # Homepage
├── vps-plans.php              # VPS plans page
├── about.php                  # About us page
├── contact.php                # Contact page
├── login.php                  # User login
├── register.php               # User registration
├── logout.php                 # User logout
├── dashboard.php              # User dashboard
├── my-services.php            # User services list
├── service-view.php           # Service details
├── cart.php                   # Shopping cart
├── checkout.php               # Checkout page
├── order-success.php          # Order confirmation
└── README.md                  # This file
```

## 🎨 Design

- **Color Scheme**: 
  - Primary Blue: #0057FF
  - Primary Orange: #FF7A00
  - White Background
- **Framework**: Bootstrap 5
- **Icons**: Bootstrap Icons
- **Style**: Professional, enterprise-grade design

## 💡 Usage Guide

### For Customers

1. **Register** - Create a new account
2. **Browse Plans** - View available VPS plans
3. **Add to Cart** - Select billing cycle and add plans
4. **Checkout** - Complete order and receive payment link
5. **Payment** - Pay using the provided link
6. **Activation** - Wait for admin to activate service
7. **Access** - Get server credentials from dashboard

### For Admins

1. **Login** - Access admin panel
2. **Monitor** - View dashboard statistics
3. **Manage Plans** - Add/edit/delete VPS plans
4. **Process Orders** - Mark orders as paid
5. **Activate Services** - Provide server credentials
6. **Support** - View user information and services

## 🔧 Customization

### Adding New VPS Plans

1. Login to admin panel
2. Go to "VPS Plans"
3. Fill in plan details (CPU, RAM, Storage, etc.)
4. Set monthly and yearly pricing
5. Save the plan

### Activating a Service

1. Go to "Services" in admin panel
2. Click "Activate" on pending service
3. Enter server username, password, and region
4. Submit - customer receives email with credentials

### Email Configuration

For production, configure SMTP settings in `config.php`:
- Use Gmail, SendGrid, or other SMTP service
- Enable "Less secure app access" for Gmail
- Or use App Passwords for better security

## 🔒 Security Features

- Password hashing using `password_hash()`
- SQL injection prevention with `mysqli_real_escape_string()`
- Session management
- Input validation and sanitization
- CSRF protection ready
- Secure admin authentication

## 📧 Email Notifications

The system sends automatic emails for:
- Order confirmation with payment link
- Service activation with server credentials
- Contact form submissions

## 🌐 Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers

## 📝 Database Tables

1. **users** - Customer accounts
2. **vps_plans** - Hosting plans
3. **cart** - Shopping cart items
4. **orders** - Customer orders
5. **order_items** - Order line items
6. **services** - VPS services
7. **admin** - Admin accounts

## 🚀 Production Deployment

1. Upload files to web server
2. Import database
3. Update `config.php` with production settings
4. Set proper file permissions
5. Enable HTTPS/SSL
6. Configure email properly
7. Test all functionality

## 📞 Support

For issues or questions:
- Email: support@quantumhost.cloud
- WhatsApp: +94 77 123 4567

## 📄 License

This project is created for QuantumHost.cloud.

## 🎯 Future Enhancements

- Payment gateway integration (Stripe, PayPal)
- Automated server provisioning
- Support ticket system
- Invoice generation
- Renewal reminders
- API integration
- Multi-currency support

---

**Version**: 1.0.0  
**Last Updated**: November 2024  
**Built with**: PHP 8, MySQL, Bootstrap 5
