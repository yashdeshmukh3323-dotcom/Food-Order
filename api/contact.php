<?php
/**
 * Contact Form API Endpoint
 * Handles contact form submissions
 */

require_once '../includes/db.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    handleApiError("Invalid request method");
}

$name = sanitizeInput($_POST['name'] ?? '');
$email = sanitizeInput($_POST['email'] ?? '');
$message = sanitizeInput($_POST['message'] ?? '');

// Validation
if (empty($name) || empty($email) || empty($message)) {
    handleApiError("All fields are required");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    handleApiError("Invalid email address");
}

if (strlen($message) < 10) {
    handleApiError("Message must be at least 10 characters long");
}

try {
    // Log the message (in production, implement proper email sending)
    error_log("Contact Form Submission - Name: $name, Email: $email, Message: $message");

    // Send email (requires SMTP configuration)
    // $to = "admin@foodiehub.com";
    // $subject = "New Contact Form Submission from $name";
    // $body = "Name: $name\nEmail: $email\n\nMessage:\n$message";
    // mail($to, $subject, $body);

    sendJsonResponse([
        'success' => true,
        'message' => 'Thank you! Your message has been sent. We will contact you soon.'
    ]);

} catch (Exception $e) {
    error_log("Contact API Error: " . $e->getMessage());
    handleApiError("Failed to send message. Please try again later.");
}
?>