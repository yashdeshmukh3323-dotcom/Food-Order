<?php
/**
 * Admin Users Management
 * View and manage users
 */

require_once '../includes/functions.php';
require_once '../includes/db.php';

// Require admin login
requireAdmin();

$conn = getDBConnection();

// Handle user deletion
if (isset($_GET['delete'])) {
    $user_id = (int)$_GET['delete'];
    
    // Don't allow deleting the admin user
    $user = $conn->query("SELECT is_admin FROM users WHERE id = $user_id")->fetch_assoc();
    if (!$user['is_admin']) {
        $conn->query("DELETE FROM users WHERE id = $user_id");
        header("Location: users.php?deleted=1");
        exit();
    }
}

// Get all users
$users = $conn->query("SELECT * FROM users ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users Management - FoodieHub</title>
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
                <a href="users.php" class="active">Users</a>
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

    <!-- Users Management -->
    <section class="section" style="margin-top: 80px;">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Users Management</h2>
                <p class="section-subtitle">Manage registered users</p>
            </div>

            <?php if (isset($_GET['deleted'])): ?>
                <div class="alert alert-success" style="background: rgba(76, 198, 196, 0.1); border: 1px solid var(--secondary-color); color: var(--secondary-color); padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
                    <i class="fas fa-check-circle"></i> User deleted successfully!
                </div>
            <?php endif; ?>

            <!-- Users Table -->
            <div class="glass-card">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Role</th>
                            <th>Registered</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($user['name']); ?></td>
                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                <td><?php echo htmlspecialchars($user['phone'] ?? 'N/A'); ?></td>
                                <td>
                                    <?php if ($user['is_admin']): ?>
                                        <span style="background: #ff6b6b; color: white; padding: 0.25rem 0.75rem; border-radius: 4px; font-size: 0.75rem;">ADMIN</span>
                                    <?php else: ?>
                                        <span style="background: #4ecdc4; color: white; padding: 0.25rem 0.75rem; border-radius: 4px; font-size: 0.75rem;">USER</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                                <td>
                                    <button class="btn btn-sm" onclick="viewUser(<?php echo htmlspecialchars(json_encode($user)); ?>)">
                                        <i class="fas fa-eye"></i> View
                                    </button>
                                    <?php if (!$user['is_admin']): ?>
                                        <a href="users.php?delete=<?php echo $user['id']; ?>" class="btn btn-sm btn-outline" onclick="return confirm('Delete this user?')">
                                            <i class="fas fa-trash"></i> Delete
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- User Details Modal -->
    <div id="userModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 9999; align-items: center; justify-content: center;">
        <div class="glass-card" style="max-width: 500px;">
            <h3 style="color: var(--white); margin-bottom: 1.5rem;">User Details</h3>

            <div style="color: var(--gray-300);">
                <p><strong style="color: var(--white);">Name:</strong> <span id="modalName"></span></p>
                <p><strong style="color: var(--white);">Email:</strong> <span id="modalEmail"></span></p>
                <p><strong style="color: var(--white);">Phone:</strong> <span id="modalPhone"></span></p>
                <p><strong style="color: var(--white);">Address:</strong> <span id="modalAddress"></span></p>
                <p><strong style="color: var(--white);">Registered:</strong> <span id="modalCreated"></span></p>
            </div>

            <button class="btn" style="width: 100%; margin-top: 1rem;" onclick="closeUserModal()">Close</button>
        </div>
    </div>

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

        function viewUser(user) {
            document.getElementById('modalName').textContent = user.name;
            document.getElementById('modalEmail').textContent = user.email;
            document.getElementById('modalPhone').textContent = user.phone || 'Not provided';
            document.getElementById('modalAddress').textContent = user.address || 'Not provided';
            document.getElementById('modalCreated').textContent = new Date(user.created_at).toLocaleDateString();
            document.getElementById('userModal').style.display = 'flex';
        }

        function closeUserModal() {
            document.getElementById('userModal').style.display = 'none';
        }

        // Close modal when clicking outside
        document.getElementById('userModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeUserModal();
            }
        });
    </script>
</body>
</html>