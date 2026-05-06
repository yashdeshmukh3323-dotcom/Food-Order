<?php
include 'db.php';

$result = $conn->query("SELECT * FROM food_items");

$data = [];

while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

header('Content-Type: application/json');
echo json_encode($data);
?>