<?php
/**
 * Admin Dashboard
 * Displays admin statistics and management options
 */

require_once '../includes/functions.php';
require_once '../includes/db.php';

// Require admin login
requireAdmin();

$conn = getDBConnection();

// Get statistics
$total_orders = $conn->query("SELECT COUNT(*) as count FROM orders")->fetch_assoc()['count'];
$total_users = $conn->query("SELECT COUNT(*) as count FROM users WHERE is_admin = 0")->fetch_assoc()['count'];
$total_revenue = $conn->query("SELECT SUM(total) as total FROM orders WHERE status = 'delivered'")->fetch_assoc()['total'] ?? 0;
$pending_orders = $conn->query("SELECT COUNT(*) as count FROM orders WHERE status = 'pending'")->fetch_assoc()['count'];

// Get recent orders
$recent_orders = $conn->query("SELECT o.*, u.name as user_name FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.order_date DESC LIMIT 10")->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - FoodieHub</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="navbar-content">
            <div class="navbar-brand">
                <i class="fas fa-utensils"></i>
                FoodieHub Admin
            </div>
            <div class="navbar-links">
                <a href="dashboard.php">Dashboard</a>
                <a href="orders.php">Orders</a>
                <a href="menu.php">Menu</a>
                <a href="users.php">Users</a>
                <a href="settings.php">Settings</a>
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

    <!-- Admin Dashboard -->
    <section class="section" style="margin-top: 80px;">
        <div class="container">
            <!-- Welcome Section -->
            <div class="glass-card" style="margin-bottom: 2rem;">
                <h2 style="color: var(--white); margin-bottom: 0.5rem;">Admin Dashboard</h2>
                <p style="color: var(--gray-300);">Manage your restaurant operations</p>
            </div>

            <!-- Statistics -->
            <div class="dashboard-grid" style="margin-bottom: 2rem;">
                <div class="dashboard-card">
                    <div class="dashboard-icon">
                        <i class="fas fa-boxes"></i>
                    </div>
                    <h3 class="dashboard-title">Total Orders</h3>
                    <div class="dashboard-value"><?php echo $total_orders; ?></div>
                </div>

                <div class="dashboard-card">
                    <div class="dashboard-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3 class="dashboard-title">Total Users</h3>
                    <div class="dashboard-value"><?php echo $total_users; ?></div>
                </div>

                <div class="dashboard-card">
                    <div class="dashboard-icon">
                        <i class="fas fa-rupiah"></i>
                    </div>
                    <h3 class="dashboard-title">Total Revenue</h3>
                    <div class="dashboard-value">₹<?php echo number_format($total_revenue, 0); ?></div>
                </div>

                <div class="dashboard-card">
                    <div class="dashboard-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h3 class="dashboard-title">Pending Orders</h3>
                    <div class="dashboard-value"><?php echo $pending_orders; ?></div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="dashboard-grid" style="margin-bottom: 2rem;">
                <div class="glass-card" style="text-align: center;">
                    <div class="dashboard-icon">
                        <i class="fas fa-plus-circle"></i>
                    </div>
                    <h3 class="dashboard-title">Add Food Item</h3>
                    <a href="menu.php?action=add" class="btn">Add Item</a>
                </div>

                <div class="glass-card" style="text-align: center;">
                    <div class="dashboard-icon">
                        <i class="fas fa-list"></i>
                    </div>
                    <h3 class="dashboard-title">Manage Orders</h3>
                    <a href="orders.php" class="btn">View Orders</a>
                </div>

                <div class="glass-card" style="text-align: center;">
                    <div class="dashboard-icon">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <h3 class="dashboard-title">Manage Users</h3>
                    <a href="users.php" class="btn">View Users</a>
                </div>

                <div class="glass-card" style="text-align: center;">
                    <div class="dashboard-icon">
                        <i class="fas fa-cog"></i>
                    </div>
                    <h3 class="dashboard-title">Settings</h3>
                    <a href="settings.php" class="btn">Configure</a>
                </div>
            </div>

            <!-- Recent Orders -->
            <div class="glass-card">
                <h3 style="color: var(--white); margin-bottom: 1.5rem;">
                    <i class="fas fa-history"></i> Recent Orders
                </h3>

                <table class="table">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent_orders as $order): ?>
                            <tr>
                                <td>#<?php echo str_pad($order['id'], 5, '0', STR_PAD_LEFT); ?></td>
                                <td><?php echo htmlspecialchars($order['user_name']); ?></td>
                                <td>₹<?php echo number_format($order['total'], 2); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo $order['status']; ?>">
                                        <?php echo ucfirst($order['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('M d, Y H:i', strtotime($order['order_date'])); ?></td>
                                <td>
                                    <a href="orders.php?id=<?php echo $order['id']; ?>" class="btn btn-sm">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <div style="text-align: center; margin-top: 1rem;">
                    <a href="orders.php" class="btn btn-outline">View All Orders</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-bottom">
                <p>&copy; 2024 FoodieHub Admin Panel</p>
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