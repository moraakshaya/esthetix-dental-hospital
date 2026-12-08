<?php
header('Content-Type: text/plain; charset=UTF-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo "Invalid request method.";
    exit;
}

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/formspree.php';

// Sanitize inputs
$fullname = trim(strip_tags($_POST['fullname'] ?? ''));
$email    = trim(filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL));
$phone    = trim(strip_tags($_POST['phone'] ?? ''));
$location = trim(strip_tags($_POST['location'] ?? ''));
$message  = trim(strip_tags($_POST['message'] ?? ''));

// Validate inputs
$errors = [];
if (empty($fullname) || strlen($fullname) < 2) {
    $errors[] = "Please enter your full name (at least 2 characters)";
}
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Please enter a valid email address";
}
if (empty($phone) || !preg_match('/^[0-9+\-\s()]{10,15}$/', $phone)) {
    $errors[] = "Please enter a valid phone number (10 to 15 digits)";
}
if (empty($location)) {
    $errors[] = "Please select your preferred location";
}
if (empty($message) || strlen($message) < 5) {
    $errors[] = "Please enter a message (at least 5 characters long)";
}

if (!empty($errors)) {
    echo implode(', ', $errors);
    exit;
}


// 1. Save into MySQL Database
try {
    $insertSql = "INSERT INTO `contact_inquiries` (`fullname`, `email`, `phone`, `location`, `message`, `status`) 
                  VALUES (?, ?, ?, ?, ?, 'unread')";
    executeQuery($insertSql, [$fullname, $email, $phone, $location, $message]);
} catch (Throwable $e) {
    error_log("Database error in form-process: " . $e->getMessage());
}

// 2. Send Email via Formspree (Test or Live)
if (function_exists('sendFormspreeNotification')) {
    $payload = [
        '_subject'  => 'New Contact Inquiry - ' . $fullname,
        'name'      => $fullname,
        'email'     => $email,
        'phone'     => $phone,
        'location'  => ucfirst($location),
        'message'   => $message
    ];
    sendFormspreeNotification($payload);
}

echo "success";