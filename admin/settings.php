<?php
/**
 * Admin Settings Page
 * Configure application settings
 */

require_once '../includes/functions.php';
require_once '../includes/db.php';

// Require admin login
requireAdmin();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - FoodieHub</title>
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
                <a href="settings.php" class="active">Settings</a>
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

    <!-- Settings Page -->
    <section class="section" style="margin-top: 80px;">
        <div class="container" style="max-width: 800px;">
            <div class="section-header">
                <h2 class="section-title">Settings</h2>
                <p class="section-subtitle">Configure application settings</p>
            </div>

            <!-- General Settings -->
            <div class="glass-card" style="margin-bottom: 2rem;">
                <h3 style="color: var(--white); margin-bottom: 1.5rem;">
                    <i class="fas fa-cog"></i> General Settings
                </h3>

                <form method="POST">
                    <div class="form-group">
                        <label for="app_name" class="form-label">Application Name</label>
                        <input type="text" id="app_name" class="form-input" value="FoodieHub" disabled>
                        <small style="color: var(--gray-500); display: block; margin-top: 0.5rem;">
                            Current app name
                        </small>
                    </div>

                    <div class="form-group">
                        <label for="currency" class="form-label">Currency</label>
                        <select id="currency" class="form-input">
                            <option>₹ Indian Rupee (INR)</option>
                            <option>$ US Dollar (USD)</option>
                            <option>€ Euro (EUR)</option>
                            <option>£ British Pound (GBP)</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="timezone" class="form-label">Timezone</label>
                        <select id="timezone" class="form-input">
                            <option>Asia/Kolkata (IST)</option>
                            <option>UTC</option>
                            <option>America/New_York</option>
                            <option>Europe/London</option>
                        </select>
                    </div>

                    <button type="submit" class="btn">
                        <i class="fas fa-save"></i> Save Settings
                    </button>
                </form>
            </div>

            <!-- Email Settings -->
            <div class="glass-card" style="margin-bottom: 2rem;">
                <h3 style="color: var(--white); margin-bottom: 1.5rem;">
                    <i class="fas fa-envelope"></i> Email Settings
                </h3>

                <form method="POST">
                    <div class="form-group">
                        <label for="smtp_host" class="form-label">SMTP Host</label>
                        <input type="text" id="smtp_host" class="form-input" placeholder="smtp.gmail.com">
                    </div>

                    <div class="form-group">
                        <label for="smtp_port" class="form-label">SMTP Port</label>
                        <input type="number" id="smtp_port" class="form-input" placeholder="587" value="587">
                    </div>

                    <div class="form-group">
                        <label for="smtp_user" class="form-label">SMTP Username</label>
                        <input type="email" id="smtp_user" class="form-input" placeholder="your-email@gmail.com">
                    </div>

                    <div class="form-group">
                        <label for="smtp_pass" class="form-label">SMTP Password</label>
                        <input type="password" id="smtp_pass" class="form-input" placeholder="••••••••">
                    </div>

                    <div class="form-group">
                        <label for="from_email" class="form-label">From Email Address</label>
                        <input type="email" id="from_email" class="form-input" placeholder="noreply@foodiehub.com">
                    </div>

                    <button type="submit" class="btn">
                        <i class="fas fa-save"></i> Save Email Settings
                    </button>
                </form>
            </div>

            <!-- Payment Settings -->
            <div class="glass-card" style="margin-bottom: 2rem;">
                <h3 style="color: var(--white); margin-bottom: 1.5rem;">
                    <i class="fas fa-credit-card"></i> Payment Settings
                </h3>

                <form method="POST">
                    <div class="form-group">
                        <label for="payment_methods" class="form-label">Enabled Payment Methods</label>
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-top: 1rem;">
                            <label style="display: flex; align-items: center; gap: 0.5rem;">
                                <input type="checkbox" checked> Cash on Delivery
                            </label>
                            <label style="display: flex; align-items: center; gap: 0.5rem;">
                                <input type="checkbox" checked> Credit/Debit Card
                            </label>
                            <label style="display: flex; align-items: center; gap: 0.5rem;">
                                <input type="checkbox" checked> UPI
                            </label>
                            <label style="display: flex; align-items: center; gap: 0.5rem;">
                                <input type="checkbox" checked> Digital Wallet
                            </label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="stripe_key" class="form-label">Stripe API Key (Optional)</label>
                        <input type="password" id="stripe_key" class="form-input" placeholder="sk_live_...">
                    </div>

                    <button type="submit" class="btn">
                        <i class="fas fa-save"></i> Save Payment Settings
                    </button>
                </form>
            </div>

            <!-- Delivery Settings -->
            <div class="glass-card" style="margin-bottom: 2rem;">
                <h3 style="color: var(--white); margin-bottom: 1.5rem;">
                    <i class="fas fa-truck"></i> Delivery Settings
                </h3>

                <form method="POST">
                    <div class="form-group">
                        <label for="delivery_time" class="form-label">Estimated Delivery Time (minutes)</label>
                        <input type="number" id="delivery_time" class="form-input" value="30" min="10" max="120">
                    </div>

                    <div class="form-group">
                        <label for="min_order" class="form-label">Minimum Order Amount (₹)</label>
                        <input type="number" id="min_order" class="form-input" value="100" step="10">
                    </div>

                    <div class="form-group">
                        <label for="delivery_fee" class="form-label">Delivery Fee (₹)</label>
                        <input type="number" id="delivery_fee" class="form-input" value="0" step="10">
                    </div>

                    <div class="form-group">
                        <label style="display: flex; align-items: center; gap: 0.5rem;">
                            <input type="checkbox" checked>
                            Free delivery on orders above minimum amount
                        </label>
                    </div>

                    <button type="submit" class="btn">
                        <i class="fas fa-save"></i> Save Delivery Settings
                    </button>
                </form>
            </div>

            <!-- System Settings -->
            <div class="glass-card" style="margin-bottom: 2rem;">
                <h3 style="color: var(--white); margin-bottom: 1.5rem;">
                    <i class="fas fa-sliders-h"></i> System Settings
                </h3>

                <div style="color: var(--gray-300);">
                    <p style="margin-bottom: 1rem;">
                        <strong style="color: var(--white);">PHP Version:</strong> <?php echo phpversion(); ?>
                    </p>
                    <p style="margin-bottom: 1rem;">
                        <strong style="color: var(--white);">MySQL Version:</strong> Server info
                    </p>
                    <p style="margin-bottom: 1rem;">
                        <strong style="color: var(--white);">Server:</strong> Apache/PHP
                    </p>
                    <p style="margin-bottom: 1rem;">
                        <strong style="color: var(--white);">Database:</strong> <?php echo DB_NAME ?? 'food_order'; ?>
                    </p>
                </div>

                <div style="margin-top: 2rem; padding-top: 2rem; border-top: 1px solid var(--glass-border);">
                    <h4 style="color: var(--white); margin-bottom: 1rem;">Maintenance</h4>
                    <button type="button" class="btn btn-outline" onclick="if(confirm('Clear all cache?')) { alert('Cache cleared'); }">
                        <i class="fas fa-trash"></i> Clear Cache
                    </button>
                    <button type="button" class="btn btn-outline" style="margin-left: 0.5rem;" onclick="alert('Database backup initiated')">
                        <i class="fas fa-database"></i> Backup Database
                    </button>
                </div>
            </div>

            <!-- Backup -->
            <div class="glass-card">
                <h3 style="color: var(--white); margin-bottom: 1.5rem;">
                    <i class="fas fa-shield-alt"></i> Backup & Recovery
                </h3>

                <p style="color: var(--gray-300); margin-bottom: 1rem;">Create and manage database backups</p>

                <div style="display: flex; gap: 1rem;">
                    <button class="btn" onclick="alert('Creating backup...')">
                        <i class="fas fa-download"></i> Create Backup
                    </button>
                    <button class="btn btn-outline" onclick="alert('Restore functionality')">
                        <i class="fas fa-upload"></i> Restore Backup
                    </button>
                </div>

                <div style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid var(--glass-border);">
                    <small style="color: var(--gray-500);">Last backup: Never</small>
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