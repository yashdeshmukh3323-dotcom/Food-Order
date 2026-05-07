<?php
/**
 * User Orders History Page
 * Display all user orders
 */

require_once '../includes/functions.php';
require_once '../includes/db.php';

// Require login
requireLogin();

$orders = getUserOrders($_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order History - FoodieHub</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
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
                <a href="../index.php">Home</a>
                <a href="dashboard.php">Dashboard</a>
                <a href="profile.php">Profile</a>
                <a href="../logout.php">Logout</a>
                <button id="theme-toggle" class="theme-toggle">
                    <i class="fas fa-moon"></i>
                </button>
            </div>
            <button id="mobile-menu-toggle" class="mobile-menu-toggle">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </nav>

    <!-- Orders History -->
    <section class="section" style="margin-top: 80px;">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Order History</h2>
                <p class="section-subtitle">View all your past orders</p>
            </div>

            <?php if (empty($orders)): ?>
                <div class="glass-card" style="text-align: center; padding: 3rem;">
                    <i class="fas fa-history" style="font-size: 3rem; color: var(--gray-500); margin-bottom: 1rem;"></i>
                    <h3 style="color: var(--white);">No Orders Yet</h3>
                    <p style="color: var(--gray-300); margin-bottom: 1rem;">You haven't placed any orders yet. Start ordering now!</p>
                    <a href="../index.php#menu" class="btn">
                        <i class="fas fa-shopping-cart"></i> Browse Menu
                    </a>
                </div>
            <?php else: ?>
                <div class="glass-card">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Date</th>
                                <th>Items</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Payment</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $order): ?>
                                <?php $order_details = getOrderDetails($order['id']); ?>
                                <tr>
                                    <td>#<?php echo str_pad($order['id'], 5, '0', STR_PAD_LEFT); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($order['order_date'])); ?></td>
                                    <td><?php echo count($order_details['items']); ?> item(s)</td>
                                    <td>₹<?php echo number_format($order['total'], 2); ?></td>
                                    <td>
                                        <span class="status-badge status-<?php echo $order['status']; ?>">
                                            <?php echo ucfirst($order['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="status-badge" style="background: <?php echo $order['payment_status'] === 'paid' ? '#26a69a' : '#ffa726'; ?>;">
                                            <?php echo ucfirst($order['payment_status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="order_tracking.php?order_id=<?php echo $order['id']; ?>" class="btn btn-sm">
                                            <i class="fas fa-eye"></i> Track
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Reorder Section -->
                <div style="margin-top: 2rem;">
                    <a href="../index.php#menu" class="btn">
                        <i class="fas fa-arrow-left"></i> Back to Menu
                    </a>
                </div>
            <?php endif; ?>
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
    <script src="../assets/js/app.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const theme = localStorage.getItem('theme') || 'light';
            document.documentElement.setAttribute('data-theme', theme);
            updateThemeIcon(theme);
        });
    </script>
</body>
</html>