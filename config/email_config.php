<?php
/**
 * Email Configuration for Esthetix Dental
 * 
 * This file contains email settings for the website forms.
 * Update these settings according to your server configuration.
 */

// Email Settings
define('ADMIN_EMAIL', 'info@esthetixdental.in');
define('FROM_EMAIL', 'noreply@esthetixdental.in');
define('FROM_NAME', 'Esthetix Dental');

// SMTP Settings (Optional - for advanced email configuration)
// Uncomment and configure if you want to use SMTP instead of PHP's mail() function
/*
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'your-email@gmail.com');
define('SMTP_PASSWORD', 'your-app-password');
define('SMTP_ENCRYPTION', 'tls');
*/

// Email Templates Path
define('EMAIL_TEMPLATES_PATH', __DIR__ . '/../email_templates/');

// Contact Information
define('CONTACT_PHONE_SECUNDERABAD', '9581006663');
define('CONTACT_PHONE_JUBILEE_HILLS', '8341497999');
define('CONTACT_EMAIL', 'info@esthetixdental.in');

// Website Information
define('WEBSITE_NAME', 'Esthetix Dental');
define('WEBSITE_URL', 'https://esthetixdental.in');
?>
