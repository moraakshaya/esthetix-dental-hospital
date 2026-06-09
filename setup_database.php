<?php
/**
 * Database Setup Script for Esthetix Dental
 * 
 * This script helps set up the database and create initial data
 * Run this script once after creating the database
 */

// Include database configuration
require_once 'config/database.php';

// Set content type to HTML for better display
header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Setup - Esthetix Dental</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .success { color: #28a745; }
        .error { color: #dc3545; }
        .warning { color: #ffc107; }
        .info { color: #17a2b8; }
        pre {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            overflow-x: auto;
        }
        .step {
            margin: 20px 0;
            padding: 15px;
            border-left: 4px solid #007bff;
            background: #f8f9fa;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Esthetix Dental Database Setup</h1>
        
        <?php
        $setup_complete = false;
        $errors = [];
        $success_messages = [];
        
        // Check if database connection works
        echo "<div class='step'>";
        echo "<h3>Step 1: Testing Database Connection</h3>";
        
        try {
            $pdo = getDBConnection();
            echo "<p class='success'>✓ Database connection successful!</p>";
            $success_messages[] = "Database connection established";
        } catch (PDOException $e) {
            echo "<p class='error'>✗ Database connection failed: " . htmlspecialchars($e->getMessage()) . "</p>";
            $errors[] = "Database connection failed";
            echo "<p class='warning'>Please check your database configuration in config/database.php</p>";
        }
        echo "</div>";
        
        if (empty($errors)) {
            // Check if tables exist
            echo "<div class='step'>";
            echo "<h3>Step 2: Checking Database Tables</h3>";
            
            $required_tables = ['admin', 'services', 'team', 'sliders', 'gallery', 'careers'];
            $existing_tables = [];
            $missing_tables = [];
            
            foreach ($required_tables as $table) {
                try {
                    $sql = "SHOW TABLES LIKE ?";
                    $result = fetchRow($sql, [$table]);
                    if ($result) {
                        $existing_tables[] = $table;
                        echo "<p class='success'>✓ Table '$table' exists</p>";
                    } else {
                        $missing_tables[] = $table;
                        echo "<p class='error'>✗ Table '$table' is missing</p>";
                    }
                } catch (PDOException $e) {
                    echo "<p class='error'>✗ Error checking table '$table': " . htmlspecialchars($e->getMessage()) . "</p>";
                    $missing_tables[] = $table;
                }
            }
            echo "</div>";
            
            // Create missing tables
            if (!empty($missing_tables)) {
                echo "<div class='step'>";
                echo "<h3>Step 3: Creating Missing Tables</h3>";
                echo "<p class='info'>Please run the SQL commands from database_schema.sql to create the missing tables:</p>";
                echo "<pre>";
                echo "-- Missing tables: " . implode(', ', $missing_tables) . "\n";
                echo "-- Please execute the CREATE TABLE statements from database_schema.sql";
                echo "</pre>";
                echo "</div>";
            } else {
                echo "<div class='step'>";
                echo "<h3>Step 3: All Tables Present</h3>";
                echo "<p class='success'>✓ All required tables are present!</p>";
                $success_messages[] = "All database tables exist";
                echo "</div>";
                
                // Check for sample data
                echo "<div class='step'>";
                echo "<h3>Step 4: Checking Sample Data</h3>";
                
                // Check admin users
                try {
                    $admin_count = fetchRow("SELECT COUNT(*) as count FROM admin");
                    if ($admin_count && $admin_count['count'] > 0) {
                        echo "<p class='success'>✓ Admin users found (" . $admin_count['count'] . " users)</p>";
                    } else {
                        echo "<p class='warning'>⚠ No admin users found. Creating default admin...</p>";
                        
                        // Create default admin
                        $default_password = 'password';
                        $hashed_password = password_hash($default_password, PASSWORD_DEFAULT);
                        $sql = "INSERT INTO admin (username, password, status) VALUES (?, ?, 'active')";
                        $stmt = executeQuery($sql, ['admin', $hashed_password]);
                        
                        if ($stmt) {
                            echo "<p class='success'>✓ Default admin created (username: admin, password: password)</p>";
                            $success_messages[] = "Default admin user created";
                        } else {
                            echo "<p class='error'>✗ Failed to create default admin</p>";
                            $errors[] = "Failed to create default admin";
                        }
                    }
                } catch (PDOException $e) {
                    echo "<p class='error'>✗ Error checking admin users: " . htmlspecialchars($e->getMessage()) . "</p>";
                    $errors[] = "Error checking admin users";
                }
                
                // Check other tables for sample data
                $tables_to_check = [
                    'services' => 'Services',
                    'team' => 'Team members',
                    'sliders' => 'Sliders',
                    'gallery' => 'Gallery items',
                    'careers' => 'Career listings'
                ];
                
                foreach ($tables_to_check as $table => $description) {
                    try {
                        $count = fetchRow("SELECT COUNT(*) as count FROM $table");
                        if ($count && $count['count'] > 0) {
                            echo "<p class='success'>✓ $description found (" . $count['count'] . " items)</p>";
                        } else {
                            echo "<p class='info'>ℹ No $description found (this is normal for a new installation)</p>";
                        }
                    } catch (PDOException $e) {
                        echo "<p class='error'>✗ Error checking $description: " . htmlspecialchars($e->getMessage()) . "</p>";
                    }
                }
                echo "</div>";
                
                $setup_complete = empty($errors);
            }
        }
        
        // Final status
        echo "<div class='step'>";
        echo "<h3>Setup Status</h3>";
        
        if ($setup_complete) {
            echo "<p class='success'><strong>✓ Database setup completed successfully!</strong></p>";
            echo "<p>You can now:</p>";
            echo "<ul>";
            echo "<li><a href='admin/login.php'>Login to Admin Panel</a> (username: admin, password: password)</li>";
            echo "<li>Start using the Esthetix Dental Management System</li>";
            echo "</ul>";
        } else {
            echo "<p class='error'><strong>✗ Setup incomplete. Please resolve the following issues:</strong></p>";
            echo "<ul>";
            foreach ($errors as $error) {
                echo "<li class='error'>$error</li>";
            }
            echo "</ul>";
        }
        
        if (!empty($success_messages)) {
            echo "<p class='success'><strong>Completed successfully:</strong></p>";
            echo "<ul>";
            foreach ($success_messages as $message) {
                echo "<li class='success'>$message</li>";
            }
            echo "</ul>";
        }
        echo "</div>";
        
        // Security notice
        echo "<div class='step'>";
        echo "<h3>Security Notice</h3>";
        echo "<p class='warning'><strong>Important:</strong></p>";
        echo "<ul>";
        echo "<li>Change the default admin password after first login</li>";
        echo "<li>Delete this setup file (setup_database.php) after setup is complete</li>";
        echo "<li>Ensure your database credentials are secure</li>";
        echo "<li>Consider using environment variables for sensitive configuration</li>";
        echo "</ul>";
        echo "</div>";
        ?>
        
        <div class="step">
            <h3>Next Steps</h3>
            <ol>
                <li>If setup is complete, <a href="admin/login.php">login to the admin panel</a></li>
                <li>Change the default admin password</li>
                <li>Add your content (services, team members, etc.)</li>
                <li>Delete this setup file for security</li>
            </ol>
        </div>
    </div>
</body>
</html>
