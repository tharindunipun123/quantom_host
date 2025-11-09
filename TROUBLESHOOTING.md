# Troubleshooting Guide - QuantumHost.cloud

## 🔐 Admin Can't Login Issue

### Problem
Admin login fails with "Invalid username or password" error.

### Cause
The password hashes in the database don't match the actual passwords due to how `password_hash()` works in PHP.

### Solution

**Option 1: Use the Fix Script (Recommended)**

1. Open your browser and go to: `http://localhost/webhost/fix_passwords.php`
2. The script will automatically update both admin and user passwords
3. You'll see success messages confirming the updates
4. **Important:** Delete `fix_passwords.php` after running it
5. Try logging in again with:
   - Username: `admin`
   - Password: `admin123`

**Option 2: Manual Database Update**

Run these SQL queries in phpMyAdmin:

```sql
-- For admin (password: admin123)
UPDATE admin SET password = '$2y$10$YourNewHashHere' WHERE username = 'admin';

-- For user (password: password123)  
UPDATE users SET password = '$2y$10$YourNewHashHere' WHERE email = 'user@example.com';
```

To generate new hashes, use `generate_password.php` or run this PHP code:
```php
echo password_hash('admin123', PASSWORD_DEFAULT);
```

**Option 3: Create New Admin**

If the above doesn't work, create a new admin account:

```sql
-- Delete old admin
DELETE FROM admin WHERE username = 'admin';

-- Create new admin with password 'admin123'
INSERT INTO admin (username, password) VALUES 
('admin', '$2y$10$[run password_hash in PHP to get this]');
```

## 🗄️ Database Connection Issues

### Problem
"Database connection failed" error

### Solutions

1. **Check MySQL is running**
   - Open XAMPP Control Panel
   - Make sure MySQL is started (green indicator)

2. **Verify database exists**
   - Open phpMyAdmin: `http://localhost/phpmyadmin`
   - Check if `quantumhost` database exists
   - If not, import `database.sql` again

3. **Check config.php settings**
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');  // Usually empty for XAMPP
   define('DB_NAME', 'quantumhost');
   ```

## 🔄 Session Issues

### Problem
Getting logged out immediately or session not working

### Solutions

1. **Check session settings in config.php**
   - Sessions are started automatically in config.php
   
2. **Clear browser cookies**
   - Clear cookies for localhost
   - Try in incognito/private mode

3. **Check PHP session directory**
   - Make sure PHP has write permissions to session directory

## 📧 Email Not Sending

### Problem
Emails not being sent (order confirmations, activations)

### Solutions

1. **For Development/Testing**
   - Emails use PHP's `mail()` function
   - May not work on localhost without mail server
   - Check error logs for details

2. **For Production**
   - Configure SMTP settings in `config.php`:
   ```php
   define('SMTP_HOST', 'smtp.gmail.com');
   define('SMTP_PORT', 587);
   define('SMTP_USER', 'your-email@gmail.com');
   define('SMTP_PASS', 'your-app-password');
   ```
   
3. **Use PHPMailer (Recommended)**
   - Install PHPMailer for better email handling
   - Update `send_email()` function in config.php

## 🚫 404 Errors / Page Not Found

### Problem
Pages showing 404 errors

### Solutions

1. **Check SITE_URL in config.php**
   ```php
   define('SITE_URL', 'http://localhost/webhost');
   ```
   - Make sure this matches your actual URL
   - No trailing slash

2. **Check .htaccess (if using)**
   - Apache mod_rewrite must be enabled
   - Check AllowOverride settings

3. **Verify file paths**
   - All files should be in `c:/xampp/htdocs/webhost/`
   - Check file names match exactly (case-sensitive on Linux)

## 💾 Database Import Errors

### Problem
Errors when importing database.sql

### Solutions

1. **Check MySQL version**
   - Requires MySQL 5.7 or higher
   - Check version: `SELECT VERSION();`

2. **Import via phpMyAdmin**
   - Go to phpMyAdmin
   - Create database `quantumhost` first
   - Then import the SQL file

3. **Import via command line**
   ```bash
   mysql -u root -p quantumhost < database.sql
   ```

## 🎨 CSS/Styling Issues

### Problem
Website looks broken or unstyled

### Solutions

1. **Check internet connection**
   - Bootstrap 5 and icons load from CDN
   - Need internet for CDN resources

2. **Check browser console**
   - Press F12 to open developer tools
   - Look for CSS loading errors

3. **Clear browser cache**
   - Hard refresh: Ctrl+F5 (Windows) or Cmd+Shift+R (Mac)

## 🔧 General Debugging

### Enable Error Reporting

Add to top of config.php for debugging:
```php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

**Remember to disable in production!**

### Check PHP Version

Requires PHP 8.0+. Check version:
```php
echo phpversion();
```

### Check Apache Error Logs

- XAMPP: `C:\xampp\apache\logs\error.log`
- Look for PHP errors and warnings

## 📞 Still Having Issues?

1. Check all files are uploaded correctly
2. Verify database is imported completely
3. Run `fix_passwords.php` if login issues persist
4. Check Apache and MySQL are running
5. Review error logs for specific errors

## ✅ Quick Checklist

- [ ] XAMPP Apache is running
- [ ] XAMPP MySQL is running  
- [ ] Database `quantumhost` exists
- [ ] Database has all tables and data
- [ ] Ran `fix_passwords.php` script
- [ ] config.php has correct settings
- [ ] SITE_URL matches your setup
- [ ] Can access http://localhost/webhost/

---

**Last Updated:** November 2024  
**Version:** 1.0.0
