<?php
/**
 * Menu API Endpoint
 * Returns food items with optional filtering
 */

require_once '../includes/db.php';
require_once '../includes/functions.php';

try {
    $category_id = isset($_GET['category']) ? (int)$_GET['category'] : null;
    $search = isset($_GET['search']) ? sanitizeInput($_GET['search']) : null;

    $items = getFoodItems($category_id, $search);
    sendJsonResponse($items);
} catch (Exception $e) {
    error_log("Menu API Error: " . $e->getMessage());
    handleApiError("Failed to load menu items");
}
?>