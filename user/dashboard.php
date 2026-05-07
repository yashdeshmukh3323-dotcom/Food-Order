<?php
/**
 * User Dashboard
 * Displays user's orders and quick actions
 */

require_once '../includes/functions.php';
require_once '../includes/db.php';

// Require login
requireLogin();

$user = getUserData();
$orders = getUserOrders($_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - FoodieHub</title>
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
                <a href="../index.php#menu">Menu</a>
                <a href="dashboard.php" class="active">Dashboard</a>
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

    <!-- Dashboard -->
    <section class="section" style="margin-top: 80px;">
        <div class="container">
            <!-- Welcome Section -->
            <div class="glass-card" style="margin-bottom: 2rem;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <h2 style="color: var(--white); margin-bottom: 0.5rem;">Welcome back, <?php echo htmlspecialchars($user['name']); ?>! 👋</h2>
                        <p style="color: var(--gray-300);">Ready to order some delicious food?</p>
                    </div>
                    <a href="../index.php#menu" class="btn">
                        <i class="fas fa-shopping-cart"></i> Order Now
                    </a>
                </div>
            </div>

            <!-- Stats -->
            <div class="dashboard-grid" style="margin-bottom: 2rem;">
                <div class="dashboard-card">
                    <div class="dashboard-icon">
                        <i class="fas fa-boxes"></i>
                    </div>
                    <h3 class="dashboard-title">Total Orders</h3>
                    <div class="dashboard-value"><?php echo count($orders); ?></div>
                </div>

                <div class="dashboard-card">
                    <div class="dashboard-icon">
                        <i class="fas fa-truck"></i>
                    </div>
                    <h3 class="dashboard-title">Pending Orders</h3>
                    <div class="dashboard-value">
                        <?php echo count(array_filter($orders, fn($o) => $o['status'] === 'pending')); ?>
                    </div>
                </div>

                <div class="dashboard-card">
                    <div class="dashboard-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h3 class="dashboard-title">Delivered</h3>
                    <div class="dashboard-value">
                        <?php echo count(array_filter($orders, fn($o) => $o['status'] === 'delivered')); ?>
                    </div>
                </div>

                <div class="dashboard-card">
                    <div class="dashboard-icon">
                        <i class="fas fa-rupiah"></i>
                    </div>
                    <h3 class="dashboard-title">Total Spent</h3>
                    <div class="dashboard-value">₹<?php echo number_format(array_sum(array_map(fn($o) => $o['total'], $orders)), 0); ?></div>
                </div>
            </div>

            <!-- Recent Orders -->
            <div class="glass-card">
                <h3 style="color: var(--white); margin-bottom: 1.5rem;">
                    <i class="fas fa-history"></i> Recent Orders
                </h3>

                <?php if (empty($orders)): ?>
                    <div style="text-align: center; padding: 2rem;">
                        <p style="color: var(--gray-400); margin-bottom: 1rem;">No orders yet. Start ordering now!</p>
                        <a href="../index.php#menu" class="btn">
                            <i class="fas fa-shopping-cart"></i> Browse Menu
                        </a>
                    </div>
                <?php else: ?>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Date</th>
                                <th>Items</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach (array_slice($orders, 0, 5) as $order): ?>
                                <tr>
                                    <td>#<?php echo str_pad($order['id'], 5, '0', STR_PAD_LEFT); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($order['order_date'])); ?></td>
                                    <td>
                                        <?php
                                        $order_details = getOrderDetails($order['id']);
                                        echo count($order_details['items']) . ' item(s)';
                                        ?>
                                    </td>
                                    <td>₹<?php echo number_format($order['total'], 2); ?></td>
                                    <td>
                                        <span class="status-badge status-<?php echo $order['status']; ?>">
                                            <?php echo ucfirst($order['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="order_tracking.php?order_id=<?php echo $order['id']; ?>" class="btn btn-sm">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>

                    <?php if (count($orders) > 5): ?>
                        <div style="text-align: center; margin-top: 1rem;">
                            <a href="orders.php" class="btn btn-outline">View All Orders</a>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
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