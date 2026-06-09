<?php
/**
 * Admin Index - Default routing for admin area
 * 
 * This file handles the default routing when accessing /admin
 * - If user is not logged in: redirect to login
 * - If user is logged in: redirect to dashboard
 */

// Start session
session_start();

// Include authentication functions
require_once __DIR__ . '/../includes/auth.php';

// Check if admin is logged in
if (isAdminLoggedIn()) {
    // User is logged in, redirect to dashboard
    header('Location: dashboard.php');
    exit();
} else {
    // User is not logged in, redirect to login
    header('Location: login.php');
    exit();
}
?>
