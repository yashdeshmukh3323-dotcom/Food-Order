<?php
/**
 * Place Order API Endpoint
 * Handles order placement with proper validation and security
 */

require_once '../includes/db.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');

// Check if user is logged in
if (!isLoggedIn()) {
    handleApiError("Please login to place an order", 401);
}

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

if (!$input || !isset($input['cart']) || empty($input['cart'])) {
    handleApiError("Invalid order data");
}

$cart = $input['cart'];
$delivery_address = isset($input['delivery_address']) ? sanitizeInput($input['delivery_address']) : '';
$payment_method = isset($input['payment_method']) ? sanitizeInput($input['payment_method']) : 'cash';

try {
    $conn = getDBConnection();
    $user_id = $_SESSION['user_id'];

    // Calculate total
    $total = 0;
    foreach ($cart as $item) {
        $total += (float)$item['price'] * (int)$item['quantity'];
    }

    // Start transaction
    $conn->begin_transaction();

    // Insert order
    $stmt = $conn->prepare("INSERT INTO orders (user_id, total, delivery_address, payment_method) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("idss", $user_id, $total, $delivery_address, $payment_method);

    if (!$stmt->execute()) {
        throw new Exception("Failed to create order");
    }

    $order_id = $conn->insert_id;

    // Insert order items
    $stmt = $conn->prepare("INSERT INTO order_items (order_id, food_id, quantity, unit_price) VALUES (?, ?, ?, ?)");
    foreach ($cart as $item) {
        $stmt->bind_param("iiid", $order_id, $item['id'], $item['quantity'], $item['price']);
        if (!$stmt->execute()) {
            throw new Exception("Failed to add order item");
        }
    }

    // Commit transaction
    $conn->commit();

    sendJsonResponse([
        'success' => true,
        'message' => 'Order placed successfully!',
        'order_id' => $order_id
    ]);

} catch (Exception $e) {
    // Rollback transaction on error
    if (isset($conn)) {
        $conn->rollback();
    }

    error_log("Place Order API Error: " . $e->getMessage());
    handleApiError("Failed to place order. Please try again.");
}
?>