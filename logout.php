<?php
/**
 * Logout Handler
 * Destroy session and redirect to home
 */

session_start();
session_destroy();

// Clear any cookies
if (isset($_COOKIE['PHPSESSID'])) {
    setcookie('PHPSESSID', '', time() - 3600, '/');
}

// Redirect to home with success message
header("Location: index.php?logout=success");
exit();
?>