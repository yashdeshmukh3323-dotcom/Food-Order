<?php
/**
 * Admin Menu Management
 * Add, edit, and delete food items
 */

require_once '../includes/functions.php';
require_once '../includes/db.php';

// Require admin login
requireAdmin();

$conn = getDBConnection();

// Get categories for dropdown
$categories = getCategories();

// Handle delete
if (isset($_GET['delete'])) {
    $item_id = (int)$_GET['delete'];
    $conn->query("DELETE FROM food_items WHERE id = $item_id");
    header("Location: menu.php?deleted=1");
    exit();
}

// Handle add/edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitizeInput($_POST['name']);
    $description = sanitizeInput($_POST['description']);
    $price = (float)$_POST['price'];
    $category_id = (int)$_POST['category_id'];
    $is_available = isset($_POST['is_available']) ? 1 : 0;

    if (isset($_POST['item_id']) && !empty($_POST['item_id'])) {
        // Update
        $item_id = (int)$_POST['item_id'];
        $stmt = $conn->prepare("UPDATE food_items SET name = ?, description = ?, price = ?, category_id = ?, is_available = ? WHERE id = ?");
        $stmt->bind_param("ssdiii", $name, $description, $price, $category_id, $is_available, $item_id);
        $stmt->execute();
        $message = "Item updated successfully!";
    } else {
        // Add
        $stmt = $conn->prepare("INSERT INTO food_items (name, description, price, category_id, is_available) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssdii", $name, $description, $price, $category_id, $is_available);
        $stmt->execute();
        $message = "Item added successfully!";
    }

    header("Location: menu.php?success=1");
    exit();
}

// Get all food items
$items = $conn->query("SELECT f.*, c.name as category_name FROM food_items f LEFT JOIN categories c ON f.category_id = c.id ORDER BY f.name")->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Management - FoodieHub</title>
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
                <a href="menu.php" class="active">Menu</a>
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

    <!-- Menu Management -->
    <section class="section" style="margin-top: 80px;">
        <div class="container">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                <div>
                    <h2 class="section-title">Menu Management</h2>
                    <p class="section-subtitle">Manage your food items</p>
                </div>
                <button class="btn" onclick="openAddItemModal()">
                    <i class="fas fa-plus"></i> Add New Item
                </button>
            </div>

            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success" style="background: rgba(76, 198, 196, 0.1); border: 1px solid var(--secondary-color); color: var(--secondary-color); padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
                    <i class="fas fa-check-circle"></i> Operation completed successfully!
                </div>
            <?php endif; ?>

            <!-- Items Table -->
            <div class="glass-card">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Available</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $item): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($item['name']); ?></td>
                                <td><?php echo htmlspecialchars($item['category_name'] ?? 'Uncategorized'); ?></td>
                                <td>₹<?php echo number_format($item['price'], 2); ?></td>
                                <td>
                                    <?php if ($item['is_available']): ?>
                                        <span style="color: #26a69a;"><i class="fas fa-check-circle"></i> Available</span>
                                    <?php else: ?>
                                        <span style="color: #ef5350;"><i class="fas fa-times-circle"></i> Unavailable</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($item['created_at'])); ?></td>
                                <td>
                                    <button class="btn btn-sm" onclick="editItem(<?php echo htmlspecialchars(json_encode($item)); ?>)">
                                        <i class="fas fa-edit"></i> Edit
                                    </button>
                                    <a href="menu.php?delete=<?php echo $item['id']; ?>" class="btn btn-sm btn-outline" onclick="return confirm('Delete this item?')">
                                        <i class="fas fa-trash"></i> Delete
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- Add/Edit Item Modal -->
    <div id="itemModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 9999; align-items: center; justify-content: center; overflow-y: auto;">
        <div class="glass-card" style="max-width: 500px; margin: 2rem auto;">
            <h3 id="modalTitle" style="color: var(--white); margin-bottom: 1.5rem;">Add New Item</h3>

            <form id="itemForm" method="POST">
                <input type="hidden" id="itemId" name="item_id">

                <div class="form-group">
                    <label for="name" class="form-label">Item Name</label>
                    <input type="text" id="name" name="name" class="form-input" required>
                </div>

                <div class="form-group">
                    <label for="description" class="form-label">Description</label>
                    <textarea id="description" name="description" class="form-input form-textarea" rows="3"></textarea>
                </div>

                <div class="form-group">
                    <label for="price" class="form-label">Price (₹)</label>
                    <input type="number" id="price" name="price" class="form-input" step="0.01" required>
                </div>

                <div class="form-group">
                    <label for="category_id" class="form-label">Category</label>
                    <select id="category_id" name="category_id" class="form-input">
                        <option value="">Select Category</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label style="display: flex; align-items: center; gap: 0.5rem; font-size: 1rem;">
                        <input type="checkbox" id="is_available" name="is_available" checked style="margin: 0;">
                        Available
                    </label>
                </div>

                <div style="display: flex; gap: 1rem;">
                    <button type="submit" class="btn" style="flex: 1;">Save Item</button>
                    <button type="button" class="btn btn-outline" style="flex: 1;" onclick="closeItemModal()">Cancel</button>
                </div>
            </form>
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

        function openAddItemModal() {
            document.getElementById('itemId').value = '';
            document.getElementById('itemForm').reset();
            document.getElementById('modalTitle').textContent = 'Add New Item';
            document.getElementById('itemModal').style.display = 'flex';
        }

        function editItem(item) {
            document.getElementById('itemId').value = item.id;
            document.getElementById('name').value = item.name;
            document.getElementById('description').value = item.description || '';
            document.getElementById('price').value = item.price;
            document.getElementById('category_id').value = item.category_id || '';
            document.getElementById('is_available').checked = item.is_available === 1;
            document.getElementById('modalTitle').textContent = 'Edit Item';
            document.getElementById('itemModal').style.display = 'flex';
        }

        function closeItemModal() {
            document.getElementById('itemModal').style.display = 'none';
        }

        // Close modal when clicking outside
        document.getElementById('itemModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeItemModal();
            }
        });
    </script>
</body>
</html>