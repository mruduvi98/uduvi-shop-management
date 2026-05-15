# Uduvi Shop Management System - Setup Guide

## 📋 Table of Contents
1. [Installation Steps](#installation-steps)
2. [Database Configuration](#database-configuration)
3. [Server Configuration](#server-configuration)
4. [Initial Setup](#initial-setup)
5. [Troubleshooting](#troubleshooting)

## 🚀 Installation Steps

### Step 1: Download Project Files

```bash
git clone https://github.com/mruduvi98/uduvi-shop-management.git
cd uduvi-shop-management
```

### Step 2: Install Database

#### Using Command Line:

```bash
# Connect to MySQL
mysql -u root -p

# Create database
CREATE DATABASE uduvi_shop_db;
USE uduvi_shop_db;

# Import schema
source /path/to/database/schema.sql;
```

#### Using phpMyAdmin:

1. Open phpMyAdmin (usually http://localhost/phpmyadmin)
2. Click "New" in left sidebar
3. Enter database name: `uduvi_shop_db`
4. Click "Create"
5. Select new database
6. Go to "Import" tab
7. Choose `database/schema.sql` file
8. Click "Import"

### Step 3: Configure Database Connection

Edit `config/database.php`:

```php
<?php
$servername = "localhost";    // Usually localhost
$username = "root";            // Your MySQL username
$password = "";                // Your MySQL password (empty by default)
$dbname = "uduvi_shop_db";     // Database name
```

### Step 4: File Permissions (Linux/Mac)

```bash
# Make writable (if needed for logging)
chmod 755 .
chmod 755 config/
chmod 755 database/
chmod 755 pages/
chmod 755 includes/
chmod 755 assets/
```

### Step 5: Run Application

#### Option A: PHP Built-in Server (Development)

```bash
php -S localhost:8000
```

Then visit: http://localhost:8000

#### Option B: Apache/Nginx (Production)

1. Copy all files to web root:
   - **Apache**: `/var/www/html/` or `C:\xampp\htdocs\`
   - **Nginx**: `/var/www/html/`

2. Access at: http://your-domain.com/uduvi-shop-management/

#### Option C: Using XAMPP

1. Copy project to `C:\xampp\htdocs\uduvi-shop-management\`
2. Start Apache and MySQL from XAMPP Control Panel
3. Visit: http://localhost/uduvi-shop-management/

#### Option D: Using WAMP

1. Copy project to `C:\wamp64\www\uduvi-shop-management\`
2. Start WAMP services
3. Visit: http://localhost/uduvi-shop-management/

---

## 🗄️ Database Configuration

### Database Details

```
Database Name: uduvi_shop_db
Host: localhost (or your server IP)
Username: root (or your MySQL username)
Password: (your MySQL password)
Port: 3306 (default)
Charset: utf8mb4
```

### Tables Created

1. **users** - User accounts and credentials
2. **sales** - Daily sales records
3. **purchases** - Stock purchase records
4. **stock_remains** - Weekly inventory tracking
5. **payments** - Manager payment records
6. **logs** - Audit trail

### Default User

- **Username**: `manager`
- **Password**: `123456`
- **Email**: `manager@uduvi.shop`

⚠️ **Change this immediately after first login!**

### Creating Additional Users (Advanced)

```sql
INSERT INTO users (username, password, email, phone) 
VALUES ('newuser', '$2y$10$hashed_password_here', 'email@example.com', '+1234567890');
```

**To generate a hashed password in PHP:**

```php
$password = 'your_password';
$hashed = password_hash($password, PASSWORD_BCRYPT);
echo $hashed;
```

---

## ⚙️ Server Configuration

### PHP Configuration (php.ini)

Ensure these settings are configured:

```ini
# Display errors (development only)
display_errors = On
error_reporting = E_ALL

# Session settings
session.save_path = /tmp
session.gc_maxlifetime = 1440

# Upload settings (if file uploads are added)
upload_max_filesize = 10M
post_max_size = 10M

# MySQL settings
mysqli.max_connections = 100
```

### Apache Configuration (httpd.conf)

For `uduvi-shop-management` directory:

```apache
<Directory "/var/www/html/uduvi-shop-management">
    Options Indexes FollowSymLinks
    AllowOverride All
    Require all granted
    
    # Enable mod_rewrite if needed
    <IfModule mod_rewrite.c>
        RewriteEngine On
    </IfModule>
</Directory>
```

### Nginx Configuration

```nginx
server {
    listen 80;
    server_name your-domain.com;
    
    root /var/www/html/uduvi-shop-management;
    index index.php;
    
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }
    
    location ~ /\. {
        deny all;
    }
}
```

---

## 🔧 Initial Setup

### First Time Login

1. Navigate to http://localhost:8000 (or your server URL)
2. Enter credentials:
   - Username: `manager`
   - Password: `123456`
3. Click "Sign In"

### First Steps After Login

1. **Go to Profile** (Top right menu)
2. **Change your password**:
   - Current Password: `123456`
   - New Password: (Choose strong password)
   - Confirm Password: (Repeat)
3. **Update profile information**:
   - Email address
   - Phone number
4. **Click "Update Profile"**

### Create Backups

```bash
# Backup database
mysqldump -u root -p uduvi_shop_db > backup_$(date +%Y%m%d).sql

# Restore from backup
mysql -u root -p uduvi_shop_db < backup_20260515.sql
```

---

## 🔍 Troubleshooting

### Issue: "Connection failed: No such file or directory"

**Cause**: MySQL socket issue or incorrect host

**Solution**:
```php
// In config/database.php, try:
$servername = "127.0.0.1";  // Instead of localhost
// OR
$servername = "/var/run/mysqld/mysqld.sock"; // Unix socket path
```

### Issue: "Access denied for user 'root'@'localhost'"

**Cause**: Wrong MySQL credentials

**Solution**:
1. Verify MySQL username and password
2. Check MySQL is running: `mysql -u root -p`
3. If password is empty, remove the -p flag

### Issue: Blank page or 500 error

**Cause**: PHP error or wrong configuration

**Solution**:
1. Enable error reporting in `config/database.php`
2. Check `/var/log/apache2/error.log` or similar
3. Verify all files are in correct directories
4. Check file permissions

### Issue: Database tables not created

**Cause**: Schema import failed

**Solution**:
1. Verify database exists: `SHOW DATABASES;`
2. Try importing schema again
3. Check for SQL errors during import
4. Manually create tables if needed

### Issue: Login works but pages redirect to login

**Cause**: Session issue or cookies disabled

**Solution**:
1. Enable cookies in browser
2. Check PHP session.save_path is writable
3. Verify session_start() is called in all pages
4. Clear browser cache and cookies

### Issue: Data not saving

**Cause**: Database write permissions or prepare statement issue

**Solution**:
1. Check database user has INSERT/UPDATE permissions
2. Verify form fields match database columns
3. Check browser console for JavaScript errors
4. Review server error logs

### Issue: Calculations showing 0 or wrong values

**Cause**: Invalid form input or JavaScript error

**Solution**:
1. Ensure inputs are numbers (not text)
2. Check JavaScript console for errors (F12)
3. Verify form IDs match JavaScript code
4. Test with sample data

### Issue: Can't access from another computer

**Cause**: Firewall or wrong IP address

**Solution**:
```bash
# Find your server IP
ipconfig           # Windows
ifconfig           # Linux/Mac

# Access using: http://your-ip:8000
# Make sure firewall allows port 8000
```

### Issue: Slow performance

**Cause**: Missing database indexes or too much data

**Solution**:
1. Ensure all indexes are created (check schema.sql)
2. Archive old data regularly
3. Optimize MySQL settings
4. Check server resources

---

## 📊 Sample Data Setup

### Add Sample Sales

```sql
INSERT INTO sales (item_description, quantity, unit_price, sale_date, created_by) VALUES
('Rice 25kg', 10, 500, CURDATE(), 1),
('Sugar 1kg', 50, 150, CURDATE(), 1),
('Cooking Oil 1L', 30, 200, CURDATE(), 1);
```

### Add Sample Purchases

```sql
INSERT INTO purchases (item_description, quantity, unit_cost, purchase_date, created_by) VALUES
('Rice 25kg', 20, 400, CURDATE(), 1),
('Sugar 1kg', 100, 100, CURDATE(), 1);
```

### Add Sample Payments

```sql
INSERT INTO payments (amount, payment_method, payment_date, payment_time, created_by) VALUES
(5000, 'Cash', CURDATE(), '15:30:00', 1),
(3000, 'GCash', CURDATE(), '16:00:00', 1);
```

---

## 🔐 Security Hardening

### Production Checklist

- [ ] Change default admin password
- [ ] Set proper file permissions (755 for directories, 644 for files)
- [ ] Enable HTTPS/SSL certificate
- [ ] Disable error display on production
- [ ] Use environment variables for credentials
- [ ] Set up regular backups
- [ ] Configure firewall rules
- [ ] Enable database user with limited permissions
- [ ] Remove sensitive files from web root
- [ ] Set up logging and monitoring

### Recommended Security Settings

```php
// In config/database.php - Production Only
error_reporting(0);
ini_set('display_errors', '0');
ini_set('log_errors', '1');
ini_set('error_log', '/var/log/php_errors.log');

// Use environment variables
$db_user = getenv('DB_USER');
$db_pass = getenv('DB_PASS');
```

### Database User with Limited Permissions

```sql
-- Create limited database user
CREATE USER 'shopuser'@'localhost' IDENTIFIED BY 'strong_password';
GRANT SELECT, INSERT, UPDATE, DELETE ON uduvi_shop_db.* TO 'shopuser'@'localhost';
FLUSH PRIVILEGES;
```

---

## 📞 Getting Help

### Enable Debug Mode

Create `debug.php`:

```php
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'config/database.php';

// Test database connection
if ($conn->connect_error) {
    die('DEBUG: ' . $conn->connect_error);
} else {
    echo 'DEBUG: Database connected successfully!';
}

// Check PHP version
echo 'PHP Version: ' . phpversion();

// Check MySQL version
$result = $conn->query('SELECT VERSION()');
$row = $result->fetch_row();
echo 'MySQL Version: ' . $row[0];
?>
```

Access at: http://localhost:8000/debug.php

---

## 📚 Additional Resources

- [PHP Documentation](https://www.php.net/docs.php)
- [MySQL Documentation](https://dev.mysql.com/doc/)
- [Apache Configuration](https://httpd.apache.org/docs/)
- [Nginx Configuration](https://nginx.org/en/docs/)

---

**Last Updated**: 2026-05-15
**System Version**: 1.0.0
