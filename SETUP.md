# FoodieHub - Complete Setup Guide

## 🎯 Quick Start (5 Minutes)

### 1. Download & Install XAMPP
- Go to: https://www.apachefriends.org/
- Download XAMPP for your OS (Windows, Linux, or Mac)
- Install with default settings to `C:\xampp` (Windows)

### 2. Import Database
1. Start Apache and MySQL from XAMPP Control Panel
2. Open: `http://localhost/phpmyadmin`
3. Go to SQL tab
4. Open `setup.sql` file and copy all content
5. Paste in SQL tab and click Go
6. Database created! ✅

### 3. Move Project Folder
```
Copy: food-order folder
To: C:\xampp\htdocs\food-order
```

### 4. Start Using
- User Homepage: `http://localhost/food-order/index.php`
- Admin Login: `http://localhost/food-order/login.php`
  - Email: admin@foodapp.com
  - Password: admin123

---

## 📋 Detailed Installation

### Prerequisites
- PHP 7.4+
- MySQL 5.7+
- Apache Web Server
- 50MB free disk space

### Installation Steps

#### Step 1: Install XAMPP

**Windows:**
1. Download from https://www.apachefriends.org/
2. Run installer
3. Choose Installation folder (default: C:\xampp)
4. Complete setup
5. Open XAMPP Control Panel
6. Click "Start" for Apache and MySQL

**Linux:**
```bash
sudo apt-get update
sudo apt-get install xampp-linux-x64
cd /opt/lampp
sudo ./manager-linux-x64.run
```

**Mac:**
- Download XAMPP for macOS
- Open .dmg file and install to Applications
- Use XAMPP Manager-OSX to start services

#### Step 2: Create Database

**Method A: Using phpMyAdmin (GUI - Recommended)**
```
1. Start XAMPP Control Panel
2. Click "Admin" button next to MySQL
3. In phpMyAdmin, click "SQL" tab
4. Copy content of setup.sql file
5. Paste in text area
6. Click "Go" button
7. Success! ✅
```

**Method B: Using Command Line**
```bash
# Windows
mysql -u root < C:\xampp\htdocs\food-order\setup.sql

# Linux/Mac
mysql -u root < /opt/lampp/htdocs/food-order/setup.sql
```

**Method C: Using MySQL Workbench**
1. Open MySQL Workbench
2. Connect to localhost
3. File → Open SQL Script
4. Select setup.sql
5. Execute (Ctrl+Enter)

#### Step 3: Configure Project

**Windows (XAMPP htdocs):**
```
1. Copy food-order folder
2. Paste into: C:\xampp\htdocs\
3. Final path: C:\xampp\htdocs\food-order
```

**Linux (htdocs):**
```
1. Copy to: /opt/lampp/htdocs/food-order
```

**Mac (htdocs):**
```
1. Copy to: /Applications/XAMPP/htdocs/food-order
```

#### Step 4: Verify Installation

Open these URLs in browser:
- Homepage: `http://localhost/food-order/index.php`
- Admin: `http://localhost/food-order/login.php`
- phpMyAdmin: `http://localhost/phpmyadmin`

All should load without errors! ✅

---

## 🔐 First Time Login

### Default Admin Account
```
Email: admin@foodapp.com
Password: admin123
```

### Create User Account
1. Go to: `http://localhost/food-order/register.php`
2. Fill registration form
3. Submit
4. Login with new credentials
5. Start ordering!

### Change Admin Password
1. Login as admin
2. Go to: Admin → Settings (or Admin Dashboard)
3. Change password section
4. Update and save

---

## 📁 Project Structure Explained

```
food-order/
├── index.php                 ← Start here (Home page)
├── login.php                 ← User login
├── register.php              ← User registration
├── cart.php                  ← Shopping cart
├── logout.php                ← Logout handler
│
├── setup.sql                 ← Database schema (import this first!)
├── README.md                 ← Documentation
└── SETUP.md                  ← This file

admin/                         ← Admin panel (access after login as admin)
├── dashboard.php             ← Admin overview
├── orders.php                ← Manage orders
├── menu.php                  ← Manage food items
├── users.php                 ← Manage users
└── settings.php              ← Configure app

user/                          ← User pages (access after login)
├── dashboard.php             ← User dashboard
├── profile.php               ← Edit profile
├── orders.php                ← Order history
└── order_tracking.php        ← Track orders

api/                           ← API endpoints
├── menu.php                  ← Get menu items
├── categories.php            ← Get categories
├── place_order.php           ← Create order
└── contact.php               ← Contact form

includes/                      ← Backend code
├── db.php                    ← Database connection
└── functions.php             ← Common functions

assets/                        ← Frontend files
├── css/
│   ├── style.css             ← Main stylesheet
│   └── admin.css             ← Admin styles
├── js/
│   └── app.js                ← JavaScript code
└── images/                   ← Image storage
```

---

## ⚙️ Configuration

### Change Database Credentials
Edit: `includes/db.php`
```php
define('DB_HOST', 'localhost');  // Server name
define('DB_USER', 'root');       // Username
define('DB_PASS', '');           // Password
define('DB_NAME', 'food_order'); // Database name
```

### Change App Name
Search and replace "FoodieHub" with your name in:
- `index.php`
- `login.php`
- `register.php`
- `admin/dashboard.php`
- `user/dashboard.php`

### Change Colors
Edit: `assets/css/style.css` (top of file)
```css
:root {
    --primary-color: #ff6b6b;      /* Change this */
    --secondary-color: #4ecdc4;    /* Change this */
    /* ... more colors ... */
}
```

### Enable Dark Mode by Default
In `assets/js/app.js`, change:
```javascript
const theme = localStorage.getItem('theme') || 'dark'; // Change 'light' to 'dark'
```

---

## 🧪 Testing the Application

### Test User Registration
1. Go to: `/register.php`
2. Fill form with test data
3. Submit
4. Check "Email already exists" error (duplicate email)
5. Use different email, submit again
6. Success message ✅

### Test User Login
1. Go to: `/login.php`
2. Email: admin@foodapp.com
3. Password: admin123
4. Click "Sign In"
5. Redirected to admin dashboard ✅

### Test Food Ordering
1. Login as regular user (create account first)
2. Browse food items on home page
3. Click "+" to add items to cart
4. Go to cart (/cart.php)
5. Adjust quantities
6. Enter delivery address
7. Select payment method
8. Click "Place Order"
9. See order tracking page ✅

### Test Admin Features
1. Login as admin (admin@foodapp.com / admin123)
2. Go to Orders → Update status to "confirmed"
3. Go to Menu → Add new food item
4. Go to Users → View registered users
5. Go to Settings → Check system info

---

## 🐛 Troubleshooting

### Problem: "Database Connection Failed"

**Solution 1:** Check MySQL is running
- Open XAMPP Control Panel
- Click "Start" for MySQL
- Wait for "Running" status

**Solution 2:** Verify credentials in `includes/db.php`
```php
define('DB_USER', 'root');  // Make sure this matches
define('DB_PASS', '');      // Default is empty
```

**Solution 3:** Check database exists
- Open phpMyAdmin: `http://localhost/phpmyadmin`
- Look for "food_order" database
- If not there, import setup.sql again

### Problem: "Page Not Found" (404 Error)

**Solution 1:** Check project location
```
Should be: C:\xampp\htdocs\food-order
Not: C:\xampp\food-order (wrong!)
```

**Solution 2:** Check URL
```
Correct: http://localhost/food-order/index.php
Wrong:   http://localhost/food_order/  (underscore)
```

**Solution 3:** Restart Apache
- XAMPP Control Panel
- Click "Stop" for Apache
- Click "Start" again
- Refresh browser page

### Problem: "CSS/JS Not Loading"

**Solution 1:** Clear browser cache
- Press: Ctrl + F5 (hard refresh)
- Or: Ctrl + Shift + Delete → Clear cache

**Solution 2:** Check file paths
- Open Developer Tools: F12
- Check "Console" tab for errors
- File paths are case-sensitive on Linux!

**Solution 3:** Check htdocs permissions
```bash
# Linux/Mac: Make sure readable
sudo chmod -R 755 /opt/lampp/htdocs/food-order
```

### Problem: "Cannot Upload Images"

**Solution 1:** Create images folder
```bash
mkdir -p assets/images
chmod 755 assets/images
```

**Solution 2:** Check PHP settings in `php.ini`
- Find: `upload_max_filesize = 2M`
- Change to: `upload_max_filesize = 50M`
- Restart Apache

### Problem: "Email Not Sending"

**Solution 1:** Configure SMTP in `admin/settings.php`
- Add your SMTP details
- Or use a service like SendGrid/Mailgun

**Solution 2:** For development, check logs
- Check: `php_errors.log` in xampp folder

### Problem: "Login Loop"

**Solution 1:** Clear cookies
```bash
# Delete browser cookies for localhost
# Or open in private/incognito mode
```

**Solution 2:** Check session permissions
```bash
# Linux/Mac: session folder writable
sudo chmod 755 /tmp/
sudo chmod 755 /var/lib/php/sessions/
```

---

## 🔐 Security Checklist

Before going live:
- [ ] Change admin password from default
- [ ] Update database password
- [ ] Enable HTTPS/SSL
- [ ] Remove database credentials from code
- [ ] Set proper file permissions (755 for folders, 644 for files)
- [ ] Configure firewall to allow only port 80/443
- [ ] Set up regular database backups
- [ ] Enable error logging (not display errors to users)
- [ ] Use environment variables for sensitive data
- [ ] Keep PHP and MySQL updated

---

## 📊 Database Schema

### Users Table
```
id (INT PRIMARY KEY)
name (VARCHAR 100)
email (VARCHAR 100 UNIQUE)
password (VARCHAR 255 - hashed)
phone (VARCHAR 15)
address (TEXT)
created_at (TIMESTAMP)
is_admin (BOOLEAN)
```

### Food Items Table
```
id (INT PRIMARY KEY)
name (VARCHAR 100)
description (TEXT)
price (DECIMAL 10,2)
image (VARCHAR 255)
category_id (INT)
is_available (BOOLEAN)
created_at (TIMESTAMP)
```

### Orders Table
```
id (INT PRIMARY KEY)
user_id (INT FOREIGN KEY)
total (DECIMAL 10,2)
status (ENUM: pending, confirmed, preparing, ready, delivered, cancelled)
payment_method (VARCHAR 50)
payment_status (ENUM: pending, paid, failed)
delivery_address (TEXT)
order_date (TIMESTAMP)
```

### Order Items Table
```
id (INT PRIMARY KEY)
order_id (INT FOREIGN KEY)
food_id (INT FOREIGN KEY)
quantity (INT)
unit_price (DECIMAL 10,2)
```

---

## 📚 Common Commands

### Restart Services
```bash
# Windows (in XAMPP Control Panel):
# Click Stop → Click Start

# Linux:
sudo /opt/lampp/lampp restart

# Mac:
/Applications/XAMPP/xamppfiles/bin/apachectl restart
```

### Backup Database
```bash
# Windows:
mysqldump -u root food_order > backup.sql

# Linux/Mac:
mysqldump -u root food_order > backup.sql
```

### Restore Database
```bash
mysql -u root food_order < backup.sql
```

### Reset Database (Delete all data)
```bash
mysql -u root -e "DROP DATABASE food_order; CREATE DATABASE food_order;"
# Then reimport setup.sql
```

---

## 📞 Getting Help

1. **Check Browser Console** (F12 key)
   - Look for error messages
   - Check Network tab for failed requests

2. **Check PHP Errors**
   - Apache error log: `xampp\apache\logs\error.log`
   - PHP errors: `xampp\php\php_errors.log`

3. **Test Database Connection**
   ```php
   // Create test.php in root folder:
   <?php
   $conn = mysqli_connect("localhost", "root", "", "food_order");
   if ($conn) {
       echo "Database connected!";
   } else {
       echo "Connection failed: " . mysqli_connect_error();
   }
   ?>
   // Visit: http://localhost/food-order/test.php
   ```

4. **Check File Permissions**
   - All folders should be 755
   - All files should be 644

---

## 🎓 Learning Resources

- PHP Documentation: https://www.php.net/docs.php
- MySQL Documentation: https://dev.mysql.com/doc/
- CSS Variables: https://developer.mozilla.org/en-US/docs/Web/CSS/--*
- JavaScript ES6: https://developer.mozilla.org/en-US/docs/Web/JavaScript/Guide
- Web Accessibility: https://www.w3.org/WAI/

---

## ✅ Installation Complete!

You now have a fully functional food ordering application!

**Next Steps:**
1. ✅ Install XAMPP
2. ✅ Import database
3. ✅ Move project folder
4. ✅ Test application
5. 🎯 Customize (colors, name, add items)
6. 🚀 Deploy to server (optional)

---

**Need Help?**
- Check the README.md for features documentation
- Review code comments in each file
- Check browser console (F12) for errors
- Verify all files are in correct locations

**Happy Coding! 🚀**