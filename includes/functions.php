<?php
/**
 * Common Functions for Food Ordering Application
 */

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Check if user is admin
function isAdmin() {
    return isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == true;
}

// Redirect if not logged in
function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit();
    }
}

// Redirect if not admin
function requireAdmin() {
    if (!isAdmin()) {
        header("Location: index.php");
        exit();
    }
}

// Get user data
function getUserData($user_id = null) {
    if ($user_id === null) {
        $user_id = $_SESSION['user_id'];
    }

    $conn = getDBConnection();
    $stmt = $conn->prepare("SELECT id, name, email, phone, address, is_admin FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

// Get categories
function getCategories() {
    $conn = getDBConnection();
    $result = $conn->query("SELECT * FROM categories ORDER BY name");
    return $result->fetch_all(MYSQLI_ASSOC);
}

// Get food items by category
function getFoodItems($category_id = null, $search = null) {
    $conn = getDBConnection();
    $sql = "SELECT f.*, c.name as category_name FROM food_items f
            LEFT JOIN categories c ON f.category_id = c.id
            WHERE f.is_available = 1";

    $params = [];
    $types = "";

    if ($category_id) {
        $sql .= " AND f.category_id = ?";
        $params[] = $category_id;
        $types .= "i";
    }

    if ($search) {
        $sql .= " AND f.name LIKE ?";
        $params[] = "%$search%";
        $types .= "s";
    }

    $sql .= " ORDER BY f.name";

    $stmt = $conn->prepare($sql);
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_all(MYSQLI_ASSOC);
}

// Get order details
function getOrderDetails($order_id, $user_id = null) {
    $conn = getDBConnection();
    $sql = "SELECT o.*, u.name as user_name, u.email
            FROM orders o
            JOIN users u ON o.user_id = u.id
            WHERE o.id = ?";

    $params = [$order_id];
    $types = "i";

    if ($user_id) {
        $sql .= " AND o.user_id = ?";
        $params[] = $user_id;
        $types .= "i";
    }

    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $order = $stmt->get_result()->fetch_assoc();

    if ($order) {
        // Get order items
        $stmt = $conn->prepare("SELECT oi.*, f.name, f.image
                               FROM order_items oi
                               JOIN food_items f ON oi.food_id = f.id
                               WHERE oi.order_id = ?");
        $stmt->bind_param("i", $order_id);
        $stmt->execute();
        $order['items'] = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    return $order;
}

// Get user orders
function getUserOrders($user_id) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY order_date DESC");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_all(MYSQLI_ASSOC);
}

// Format currency
function formatCurrency($amount) {
    return '₹' . number_format($amount, 2);
}

// Generate order number
function generateOrderNumber() {
    return 'ORD' . date('Ymd') . rand(1000, 9999);
}

// Send JSON response
function sendJsonResponse($data, $status_code = 200) {
    http_response_code($status_code);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit();
}

// Handle API errors
function handleApiError($message, $status_code = 400) {
    sendJsonResponse(['error' => $message], $status_code);
}
?>