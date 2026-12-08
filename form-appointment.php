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
$name      = trim(strip_tags($_POST['name'] ?? ''));
$phone     = trim(strip_tags($_POST['phone'] ?? ''));
$email     = trim(filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL));
$location  = trim(strip_tags($_POST['location'] ?? ''));
$treatment = trim(strip_tags($_POST['treatment'] ?? 'General Consultation'));
$message   = trim(strip_tags($_POST['message'] ?? ''));

// Validate inputs
$errors = [];
if (empty($name) || strlen($name) < 2) {
    $errors[] = "Please enter your full name (at least 2 characters)";
}
if (empty($phone) || !preg_match('/^[0-9+\-\s()]{10,15}$/', $phone)) {
    $errors[] = "Please enter a valid phone number (10 to 15 digits)";
}
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Please enter a valid email address";
}
if (empty($location)) {
    $errors[] = "Please select a preferred location";
}

if (!empty($errors)) {
    echo implode(', ', $errors);
    exit;
}

// Format message to include treatment choice if no dedicated column
$fullMessage = !empty($treatment) ? "Selected Treatment: " . $treatment . "\n\n" . $message : $message;

// 1. Save into MySQL Database
try {
    $insertSql = "INSERT INTO `appointments` (`name`, `phone`, `email`, `location`, `message`, `status`) 
                  VALUES (?, ?, ?, ?, ?, 'new')";
    executeQuery($insertSql, [$name, $phone, $email, $location, $fullMessage]);
} catch (Throwable $e) {
    error_log("Database error in form-appointment: " . $e->getMessage());
}

// 2. Send Email via Formspree (Test or Live)
if (function_exists('sendFormspreeNotification')) {
    $payload = [
        '_subject'   => 'New Appointment Request - ' . $name . ' (' . $treatment . ')',
        'name'       => $name,
        'email'      => $email,
        'phone'      => $phone,
        'location'   => ucfirst($location),
        'treatment'  => $treatment,
        'message'    => $message
    ];
    sendFormspreeNotification($payload);
}

echo "success";