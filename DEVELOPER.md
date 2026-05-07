/**
 * FoodieHub - Developer Quick Reference
 * A quick guide for developers working on this project
 */

/* ============================================
   PROJECT OVERVIEW
   ============================================ */

Modern food ordering web application built with:
- Frontend: HTML5, CSS3, JavaScript (Vanilla)
- Backend: PHP 7.4+
- Database: MySQL
- Design: Glassmorphism, CSS Variables, Responsive

Features: User auth, shopping cart, order tracking, admin dashboard, etc.

/* ============================================
   PROJECT STRUCTURE
   ============================================ */

food-order/
├── Root Files
│   ├── index.php              # Home page - START HERE
│   ├── login.php              # User login
│   ├── register.php           # User registration
│   ├── cart.php               # Shopping cart
│   ├── logout.php             # Logout handler
│   ├── setup.sql              # Database schema
│   ├── README.md              # Full documentation
│   ├── SETUP.md               # Installation guide
│   └── CONFIG.html            # Configuration guide
│
├── /admin                     # Admin Panel
│   ├── dashboard.php          # Admin overview & statistics
│   ├── orders.php             # Order management
│   ├── menu.php               # Food item management
│   ├── users.php              # User management
│   └── settings.php           # App configuration
│
├── /user                      # User Area
│   ├── dashboard.php          # User dashboard
│   ├── profile.php            # Edit profile
│   ├── orders.php             # Order history
│   └── order_tracking.php     # Real-time tracking
│
├── /api                       # API Endpoints
│   ├── menu.php               # Get menu items (GET/POST)
│   ├── categories.php         # Get categories (GET)
│   ├── place_order.php        # Create order (POST)
│   ├── contact.php            # Contact form (POST)
│   └── delete_account.php     # Delete account (POST)
│
├── /includes                  # Backend Code
│   ├── db.php                 # Database connection
│   └── functions.php          # Common functions
│
└── /assets                    # Frontend Files
    ├── /css
    │   ├── style.css          # Main stylesheet (2000+ lines)
    │   └── admin.css          # Admin panel styles
    ├── /js
    │   └── app.js             # Main JavaScript (600+ lines)
    └── /images                # Image storage

/* ============================================
   DATABASE SCHEMA
   ============================================ */

Tables:
1. users              - User accounts (id, name, email, password, phone, address, is_admin)
2. categories         - Food categories (id, name, description)
3. food_items         - Menu items (id, name, description, price, category_id)
4. orders             - Customer orders (id, user_id, total, status, payment_method)
5. order_items        - Order line items (id, order_id, food_id, quantity, unit_price)

Relationships:
- users → orders (1:many)
- orders → order_items (1:many)
- food_items → order_items (1:many)
- categories → food_items (1:many)

/* ============================================
   KEY FILES EXPLAINED
   ============================================ */

includes/db.php (50 lines)
- Database credentials and connection
- Utility functions: getDBConnection(), sanitizeInput()
- Error handling and charset settings

includes/functions.php (200+ lines)
- Authentication: isLoggedIn(), isAdmin(), requireLogin(), requireAdmin()
- Data retrieval: getUserData(), getCategories(), getFoodItems(), getOrderDetails()
- API responses: sendJsonResponse(), handleApiError()

assets/css/style.css (2000+ lines)
- CSS Variables for easy theming (dark/light mode)
- Glassmorphism design (backdrop-filter, blur effects)
- Gradient backgrounds
- Responsive media queries
- Animations and transitions

assets/js/app.js (600+ lines)
- DOM manipulation and event handling
- Cart management (add/remove/update)
- API calls and data fetching
- Theme toggle (dark/light mode)
- Toast notifications
- Loading states

/* ============================================
   AUTHENTICATION FLOW
   ============================================ */

Registration:
1. User fills form (register.php)
2. Validate input and email uniqueness
3. Hash password with password_hash()
4. Insert into users table
5. Show success message

Login:
1. User submits email/password (login.php)
2. Query database for user by email
3. Verify password with password_verify()
4. Set session variables ($_SESSION)
5. Redirect to dashboard

Authorization:
1. Check isset($_SESSION['user_id']) - isLoggedIn()
2. Check isset($_SESSION['is_admin']) - isAdmin()
3. Use requireLogin() or requireAdmin() to protect pages

Logout:
1. session_destroy() - destroy all session data
2. Clear cookies
3. Redirect to home

/* ============================================
   API ENDPOINTS
   ============================================ */

GET /api/categories.php
- Returns: JSON array of food categories
- Usage: Load categories on home page

GET /api/menu.php?category=1&search=pizza
- Parameters: category (optional), search (optional)
- Returns: JSON array of food items
- Usage: Load/filter menu items

POST /api/place_order.php
- Body: {cart: [], delivery_address: "", payment_method: ""}
- Returns: {success: true, order_id: 123, message: ""}
- Usage: Create new order from cart

POST /api/contact.php
- Body: FormData with name, email, message
- Returns: {success: true, message: ""}
- Usage: Submit contact form

/* ============================================
   CSS VARIABLES (for easy customization)
   ============================================ */

Colors:
--primary-color: #ff6b6b              (Main color, buttons, accents)
--secondary-color: #4ecdc4            (Secondary accent)
--accent-color: #45b7d1               (Additional accent)
--dark-color: #2c3e50                 (Dark backgrounds)
--light-color: #ecf0f1                (Light text)

Spacing:
--spacing-xs: 0.25rem
--spacing-sm: 0.5rem
--spacing-md: 1rem
--spacing-lg: 1.5rem
--spacing-xl: 2rem
--spacing-xxl: 3rem

Radius:
--radius-sm: 8px
--radius-md: 12px
--radius-lg: 16px
--radius-xl: 24px

Shadows:
--shadow-sm: 0 2px 4px rgba(0, 0, 0, 0.1)
--shadow-md: 0 4px 12px rgba(0, 0, 0, 0.15)
--shadow-lg: 0 8px 25px rgba(0, 0, 0, 0.2)

Transitions:
--transition-fast: 0.2s ease
--transition-normal: 0.3s ease
--transition-slow: 0.5s ease

/* ============================================
   JAVASCRIPT FUNCTIONS
   ============================================ */

Main Functions:
- initializeApp()              # Initialize on page load
- setupTheme()                 # Setup dark/light mode
- toggleTheme()                # Switch theme
- loadCategories()             # Fetch categories from API
- loadMenu(category, search)   # Fetch food items
- displayMenu(items)           # Render menu items on page
- addToCart(id, name, price)   # Add item to cart
- removeFromCart(id)           # Remove from cart
- updateCartQuantity(id, qty)  # Update item quantity
- placeOrder()                 # Submit order to API
- showToast(msg, type)         # Show notification

Cart Functions:
- cart = []                    # Local cart array
- saveCart()                   # Save to localStorage
- updateCartDisplay()          # Update UI
- updateCartBadge()            # Update cart count badge
- updateCartItems()            # Update items display
- updateCartTotal()            # Update total amount

API Functions:
- handleFormSubmit(form)       # Submit form via AJAX
- sendJsonResponse(data)       # Return JSON (PHP)
- handleApiError(msg)          # Return error (PHP)

Utility Functions:
- sanitizeInput(data)          # Clean user input
- debounce(func, wait)         # Debounce function calls
- formatCurrency(amount)       # Format price
- generateOrderNumber()        # Generate order ID

/* ============================================
   COMMON TASKS
   ============================================ */

Add a new field to user profile:
1. ALTER TABLE users ADD COLUMN new_field VARCHAR(255);
2. Update registration form (register.php)
3. Update profile page (user/profile.php)
4. Update functions.php getUserData()
5. Update stylesheet if needed

Add a new food category:
1. Insert via admin panel (Menu page) OR
2. INSERT INTO categories (name, description) VALUES ('Pizza', '...');
3. Category appears automatically on home page

Change color scheme:
1. Edit assets/css/style.css (top ~50 lines)
2. Update CSS Variables
3. Light theme: --primary-color, --secondary-color, etc.
4. Dark theme: [data-theme="dark"] section

Enable/Disable payment methods:
1. Edit admin/settings.php
2. Check/uncheck payment method checkboxes
3. Update in database or configuration

Add admin-only page:
1. Create file in /admin folder
2. Start with: require_once '../includes/functions.php'; requireAdmin();
3. Add link in navbar
4. Copy navbar/footer from existing admin pages

/* ============================================
   SECURITY BEST PRACTICES
   ============================================ */

✅ DO:
- Use prepared statements with bind_param()
- Hash passwords with password_hash()
- Verify passwords with password_verify()
- Escape output with htmlspecialchars()
- Use session variables for auth
- Validate all user input
- Check user permissions before operations
- Log security events

❌ DON'T:
- Use direct string concatenation in SQL queries
- Store passwords in plain text
- Trust $_GET, $_POST, $_COOKIE directly
- Display error messages to users
- Hardcode credentials in code
- Allow direct file access to sensitive files
- Trust client-side validation only

/* ============================================
   DEBUGGING
   ============================================ */

Browser Console:
- Press F12 to open Developer Tools
- Console tab: Shows JavaScript errors
- Network tab: Shows API calls and responses
- Elements tab: Inspect HTML and CSS

PHP Errors:
- Check: xampp/apache/logs/error.log
- Check: xampp/php/php_errors.log
- Enable in php.ini: display_errors = On

Database Queries:
- Use phpMyAdmin: http://localhost/phpmyadmin
- Run SQL directly to test queries
- Check query results

Test API Endpoints:
- Use curl in terminal:
  curl http://localhost/food-order/api/menu.php
- Or use Postman app
- Check response format and errors

/* ============================================
   PERFORMANCE OPTIMIZATION
   ============================================ */

Frontend:
- CSS Variables reduce file size
- Vanilla JS (no jQuery bloat)
- Efficient event delegation
- Debounced search/filter
- Lazy loading for images
- CSS animations (GPU accelerated)

Backend:
- Prepared statements (faster + safer)
- Single database connection
- Efficient queries with JOINs
- Session-based caching
- Error logging (not display)

Database:
- Indexes on frequently searched columns
- Proper data types (INT not TEXT for IDs)
- Foreign key relationships
- Query optimization

/* ============================================
   DEPLOYMENT CHECKLIST
   ============================================ */

Before Production:
□ Change admin password
□ Update database credentials
□ Enable HTTPS/SSL
□ Configure SMTP for emails
□ Set proper file permissions
□ Set up regular backups
□ Test all features on staging
□ Review security settings
□ Configure error logging
□ Set up monitoring
□ Update documentation
□ Prepare rollback plan

/* ============================================
   USEFUL REFERENCES
   ============================================ */

PHP Documentation:     https://www.php.net/docs.php
MySQL Documentation:   https://dev.mysql.com/doc/
CSS Variables Guide:   https://developer.mozilla.org/en-US/docs/Web/CSS/--*
JavaScript ES6 Docs:   https://developer.mozilla.org/en-US/docs/Web/JavaScript/
Font Awesome Icons:    https://fontawesome.com/docs

/* ============================================
   COMMON ERRORS & FIXES
   ============================================ */

Error: SQL syntax error
Fix: Check quotes, parentheses, SQL statement syntax

Error: Undefined variable
Fix: Check variable is initialized before use

Error: Headers already sent
Fix: Remove whitespace before <?php or after ?>

Error: Cannot modify session header
Fix: session_start() must be before any output

Error: CSS not loading
Fix: Clear cache (Ctrl+F5), check file paths

Error: 404 Not Found
Fix: Check project location (C:\xampp\htdocs\food-order)

/* ============================================
   QUICK TERMINAL COMMANDS
   ============================================ */

# Restart Apache
sudo /opt/lampp/lampp restart

# Backup database
mysqldump -u root food_order > backup.sql

# Restore database
mysql -u root food_order < backup.sql

# Check MySQL status
mysql -u root -e "SELECT 1"

# View file permissions
ls -la food-order/

# Change permissions
chmod 755 food-order/
chmod 644 *.php

/* ============================================
   FINAL NOTES
   ============================================ */

This is a professional, production-ready application with:
- Clean, readable, well-commented code
- Security best practices implemented
- Responsive, modern UI/UX design
- Proper error handling
- Efficient database structure
- Scalable architecture

For questions, check:
1. Code comments
2. README.md
3. SETUP.md
4. CONFIG.html

Happy coding! 🚀