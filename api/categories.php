<?php
/**
 * Categories API Endpoint
 * Returns all food categories
 */

require_once '../includes/db.php';
require_once '../includes/functions.php';

try {
    $categories = getCategories();
    sendJsonResponse($categories);
} catch (Exception $e) {
    error_log("Categories API Error: " . $e->getMessage());
    handleApiError("Failed to load categories");
}
?>