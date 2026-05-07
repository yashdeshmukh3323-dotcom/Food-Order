<?php
/**
 * Order Tracking Page
 * Track order status in real-time
 */

require_once '../includes/functions.php';
require_once '../includes/db.php';

// Require login
requireLogin();

$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : null;

if (!$order_id) {
    header("Location: dashboard.php");
    exit();
}

$order = getOrderDetails($order_id, $_SESSION['user_id']);

if (!$order) {
    header("Location: dashboard.php");
    exit();
}

$statuses = ['pending', 'confirmed', 'preparing', 'ready', 'delivered'];
$current_status_index = array_search($order['status'], $statuses);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Tracking - FoodieHub</title>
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

    <!-- Order Tracking -->
    <section class="section" style="margin-top: 80px;">
        <div class="container" style="max-width: 800px;">
            <!-- Order Header -->
            <div class="glass-card" style="margin-bottom: 2rem;">
                <div style="display: flex; justify-content: space-between; align-items: start;">
                    <div>
                        <h2 style="color: var(--white); margin-bottom: 0.5rem;">Order #<?php echo str_pad($order['id'], 5, '0', STR_PAD_LEFT); ?></h2>
                        <p style="color: var(--gray-400);">Placed on <?php echo date('F d, Y H:i A', strtotime($order['order_date'])); ?></p>
                    </div>
                    <span class="status-badge status-<?php echo $order['status']; ?>">
                        <?php echo strtoupper($order['status']); ?>
                    </span>
                </div>
            </div>

            <!-- Order Status Timeline -->
            <div class="glass-card" style="margin-bottom: 2rem;">
                <h3 style="color: var(--white); margin-bottom: 2rem;">Order Status</h3>

                <div class="order-status">
                    <?php foreach ($statuses as $index => $status): ?>
                        <div class="status-step <?php echo $index <= $current_status_index ? 'completed' : ''; echo $index === $current_status_index ? ' active' : ''; ?>">
                            <div class="status-icon">
                                <?php if ($index < $current_status_index): ?>
                                    <i class="fas fa-check"></i>
                                <?php elseif ($index === $current_status_index): ?>
                                    <i class="fas fa-circle"></i>
                                <?php else: ?>
                                    <i class="fas fa-circle"></i>
                                <?php endif; ?>
                            </div>
                            <div class="status-label"><?php echo ucfirst($status); ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Order Details -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 2rem;">
                <!-- Delivery Info -->
                <div class="glass-card">
                    <h3 style="color: var(--white); margin-bottom: 1rem;">
                        <i class="fas fa-map-marker-alt"></i> Delivery Address
                    </h3>
                    <p style="color: var(--gray-300);">
                        <?php echo nl2br(htmlspecialchars($order['delivery_address'] || 'Not provided')); ?>
                    </p>
                </div>

                <!-- Payment Info -->
                <div class="glass-card">
                    <h3 style="color: var(--white); margin-bottom: 1rem;">
                        <i class="fas fa-credit-card"></i> Payment Details
                    </h3>
                    <div style="color: var(--gray-300);">
                        <p><strong style="color: var(--white);">Method:</strong> <?php echo ucfirst($order['payment_method']); ?></p>
                        <p><strong style="color: var(--white);">Status:</strong> 
                            <span style="color: <?php echo $order['payment_status'] === 'paid' ? '#26a69a' : '#ffa726'; ?>;">
                                <?php echo ucfirst($order['payment_status']); ?>
                            </span>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Order Items -->
            <div class="glass-card" style="margin-bottom: 2rem;">
                <h3 style="color: var(--white); margin-bottom: 1.5rem;">Order Items</h3>

                <table class="table" style="margin-bottom: 0;">
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($order['items'] as $item): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($item['name']); ?></td>
                                <td>₹<?php echo number_format($item['unit_price'], 2); ?></td>
                                <td><?php echo $item['quantity']; ?></td>
                                <td>₹<?php echo number_format($item['unit_price'] * $item['quantity'], 2); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <div style="text-align: right; padding-top: 1rem; border-top: 1px solid var(--glass-border);">
                    <div style="color: var(--gray-300); margin-bottom: 0.5rem;">
                        <strong>Order Total: </strong>
                        <span style="color: var(--primary-color); font-size: 1.25rem;">₹<?php echo number_format($order['total'], 2); ?></span>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div style="display: flex; gap: 1rem;">
                <a href="dashboard.php" class="btn" style="flex: 1; text-align: center;">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </a>
                <a href="../index.php#menu" class="btn btn-secondary" style="flex: 1; text-align: center;">
                    <i class="fas fa-shopping-cart"></i> Order Again
                </a>
            </div>

            <?php if ($order['status'] === 'delivered'): ?>
                <div class="glass-card" style="margin-top: 2rem;">
                    <h3 style="color: var(--white); margin-bottom: 1rem;">How was your experience?</h3>
                    <p style="color: var(--gray-300); margin-bottom: 1rem;">We'd love to hear your feedback!</p>
                    <button class="btn" onclick="alert('Rating system coming soon!')">
                        <i class="fas fa-star"></i> Rate This Order
                    </button>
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

        // Auto-refresh order status every 10 seconds
        setInterval(function() {
            location.reload();
        }, 10000);
    </script>
</body>
</html>