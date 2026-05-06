<?php
session_start();
include 'db.php';

// Check login
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please login first'); window.location='login.html';</script>";
    exit();
}

$user_id = $_SESSION['user_id'];

// Get JSON data
$data = json_decode(file_get_contents("php://input"), true);

$total = 0;

foreach ($data as $item) {
    $total += $item['price'] * $item['quantity'];
}

// Save order
$sql = "INSERT INTO orders (user_id, total) VALUES ('$user_id', '$total')";

if ($conn->query($sql)) {
    $order_id = $conn->insert_id;
    
    // Insert order items
    foreach ($data as $item) {
        $sql_item = "INSERT INTO order_items (order_id, food_id, quantity, unit_price) VALUES ('$order_id', '{$item['id']}', '{$item['quantity']}', '{$item['price']}')";
        $conn->query($sql_item);
    }
    
    echo "Order placed successfully";
} else {
    echo "Error placing order";
}
?>