<?php
/**
 * Cart Page
 * Display shopping cart with order placement functionality
 */

require_once 'includes/functions.php';
require_once 'includes/db.php';

// Require user to be logged in
requireLogin();

$user = getUserData();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - FoodieHub</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="navbar-content">
            <div class="navbar-brand">
                <i class="fas fa-utensils"></i>
                FoodieHub
            </div>
            <div class="navbar-links">
                <a href="index.php">Home</a>
                <a href="index.php#menu">Menu</a>
                <a href="user/dashboard.php">Dashboard</a>
                <a href="user/profile.php">Profile</a>
                <a href="logout.php">Logout</a>
                <button id="theme-toggle" class="theme-toggle">
                    <i class="fas fa-moon"></i>
                </button>
            </div>
            <button id="mobile-menu-toggle" class="mobile-menu-toggle">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </nav>

    <!-- Cart Section -->
    <section class="section" style="margin-top: 80px;">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Shopping Cart</h2>
                <p class="section-subtitle">Review your order before checkout</p>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 350px; gap: 2rem;">
                <!-- Cart Items -->
                <div class="cart-container">
                    <div id="cart-items">
                        <!-- Cart items will be loaded here -->
                    </div>
                </div>

                <!-- Cart Summary -->
                <div class="glass-card">
                    <h3 style="color: var(--white); margin-bottom: 1rem;">Order Summary</h3>

                    <form id="order-form" method="POST">
                        <div class="form-group">
                            <label class="form-label">Delivery Address</label>
                            <textarea id="delivery-address" name="delivery_address" class="form-input form-textarea"
                                      rows="3" placeholder="Enter your delivery address"><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                        </div>

                        <div class="form-group">
                            <label for="payment-method" class="form-label">Payment Method</label>
                            <select id="payment-method" name="payment_method" class="form-input">
                                <option value="cash">Cash on Delivery</option>
                                <option value="card">Debit/Credit Card</option>
                                <option value="upi">UPI</option>
                                <option value="wallet">Digital Wallet</option>
                            </select>
                        </div>

                        <div id="cart-total">
                            <!-- Total will be displayed here -->
                        </div>

                        <button type="button" onclick="placeOrder()" class="btn btn-lg" style="width: 100%; margin-top: 1rem;">
                            <span class="loading" style="display: none;"></span>
                            <i class="fas fa-credit-card"></i> Place Order
                        </button>

                        <a href="index.php#menu" class="btn btn-outline" style="width: 100%; text-align: center; margin-top: 0.5rem;">
                            <i class="fas fa-arrow-left"></i> Continue Shopping
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-bottom">
                <p>&copy; 2024 FoodieHub. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Toast Container -->
    <div id="toast-container" class="toast-container"></div>

    <!-- Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
    <script src="assets/js/app.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const theme = localStorage.getItem('theme') || 'light';
            document.documentElement.setAttribute('data-theme', theme);
            updateThemeIcon(theme);
            initializeCart();
        });
    </script>
</body>
</html>