<?php
/**
 * User Profile Page
 * Allows users to update their profile information
 */

require_once '../includes/functions.php';
require_once '../includes/db.php';

// Require login
requireLogin();

$user = getUserData();
$success = false;
$errors = [];

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitizeInput($_POST['name'] ?? '');
    $phone = sanitizeInput($_POST['phone'] ?? '');
    $address = sanitizeInput($_POST['address'] ?? '');
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Validate name
    if (empty($name) || strlen($name) < 2) {
        $errors[] = "Name must be at least 2 characters long";
    }

    // If changing password
    if (!empty($new_password) || !empty($confirm_password)) {
        // Verify current password
        if (empty($current_password)) {
            $errors[] = "Please enter your current password";
        } elseif (!password_verify($current_password, $user['password'])) {
            $errors[] = "Current password is incorrect";
        }

        if (strlen($new_password) < 6) {
            $errors[] = "New password must be at least 6 characters";
        }

        if ($new_password !== $confirm_password) {
            $errors[] = "Passwords do not match";
        }
    }

    // Update profile if no errors
    if (empty($errors)) {
        $conn = getDBConnection();

        if (!empty($new_password)) {
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE users SET name = ?, phone = ?, address = ?, password = ? WHERE id = ?");
            $stmt->bind_param("ssssi", $name, $phone, $address, $hashed_password, $_SESSION['user_id']);
        } else {
            $stmt = $conn->prepare("UPDATE users SET name = ?, phone = ?, address = ? WHERE id = ?");
            $stmt->bind_param("sssi", $name, $phone, $address, $_SESSION['user_id']);
        }

        if ($stmt->execute()) {
            $success = true;
            $_SESSION['user_name'] = $name;
            // Refresh user data
            $user = getUserData();
        } else {
            $errors[] = "Failed to update profile";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - FoodieHub</title>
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
                <a href="dashboard.php">Dashboard</a>
                <a href="profile.php" class="active">Profile</a>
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

    <!-- Profile Section -->
    <section class="section" style="margin-top: 80px;">
        <div class="profile-container">
            <!-- Profile Header -->
            <div class="profile-header">
                <div class="profile-avatar">
                    <i class="fas fa-user"></i>
                </div>
                <h2 style="color: var(--white); margin-bottom: 0.5rem;">My Profile</h2>
                <p style="color: var(--gray-300);">Manage your account information</p>
            </div>

            <!-- Messages -->
            <?php if (!empty($errors)): ?>
                <div class="alert alert-error" style="background: rgba(239, 83, 80, 0.1); border: 1px solid #ef5350; color: #ef5350; padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
                    <ul style="margin: 0; padding-left: 1rem;">
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo htmlspecialchars($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success" style="background: rgba(76, 198, 196, 0.1); border: 1px solid var(--secondary-color); color: var(--secondary-color); padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
                    <i class="fas fa-check-circle"></i> Profile updated successfully!
                </div>
            <?php endif; ?>

            <!-- Profile Form -->
            <form method="POST" class="glass-card" style="max-width: 600px; margin: 0 auto;">
                <!-- Basic Information -->
                <h3 style="color: var(--white); margin-bottom: 1.5rem;">
                    <i class="fas fa-user-circle"></i> Basic Information
                </h3>

                <div class="form-group">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email" id="email" class="form-input" value="<?php echo htmlspecialchars($user['email']); ?>" disabled>
                    <small style="color: var(--gray-500); display: block; margin-top: 0.5rem;">
                        <i class="fas fa-lock"></i> Email cannot be changed
                    </small>
                </div>

                <div class="form-group">
                    <label for="name" class="form-label">Full Name</label>
                    <input type="text" id="name" name="name" class="form-input"
                           placeholder="Enter your full name" required
                           value="<?php echo htmlspecialchars($user['name']); ?>">
                </div>

                <div class="form-group">
                    <label for="phone" class="form-label">Phone Number</label>
                    <input type="tel" id="phone" name="phone" class="form-input"
                           placeholder="Enter your phone number"
                           value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label for="address" class="form-label">Delivery Address</label>
                    <textarea id="address" name="address" class="form-input form-textarea" rows="4"
                              placeholder="Enter your delivery address"><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                </div>

                <!-- Change Password Section -->
                <hr style="border: 1px solid var(--glass-border); margin: 2rem 0;">

                <h3 style="color: var(--white); margin-bottom: 1.5rem;">
                    <i class="fas fa-lock"></i> Change Password
                </h3>

                <div class="form-group">
                    <label for="current_password" class="form-label">Current Password</label>
                    <input type="password" id="current_password" name="current_password" class="form-input"
                           placeholder="Enter your current password">
                    <small style="color: var(--gray-500); display: block; margin-top: 0.5rem;">
                        Only required if you want to change your password
                    </small>
                </div>

                <div class="form-group">
                    <label for="new_password" class="form-label">New Password</label>
                    <input type="password" id="new_password" name="new_password" class="form-input"
                           placeholder="Enter new password">
                </div>

                <div class="form-group">
                    <label for="confirm_password" class="form-label">Confirm Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" class="form-input"
                           placeholder="Confirm new password">
                </div>

                <!-- Buttons -->
                <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                    <button type="submit" class="btn" style="flex: 1;">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                    <a href="dashboard.php" class="btn btn-outline" style="flex: 1; text-align: center;">
                        <i class="fas fa-arrow-left"></i> Back to Dashboard
                    </a>
                </div>
            </form>

            <!-- Account Actions -->
            <div class="glass-card" style="max-width: 600px; margin: 2rem auto;">
                <h3 style="color: var(--white); margin-bottom: 1.5rem;">
                    <i class="fas fa-exclamation-circle"></i> Account Actions
                </h3>

                <button onclick="if(confirm('Are you sure? This action cannot be undone.')) { window.location='../api/delete_account.php'; }"
                        class="btn btn-outline" style="width: 100%;">
                    <i class="fas fa-trash"></i> Delete Account
                </button>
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