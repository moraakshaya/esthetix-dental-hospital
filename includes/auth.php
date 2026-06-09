<?php
/**
 * Authentication Functions for Esthetix Dental Admin
 * 
 * This file contains authentication-related functions
 */

// Include database configuration
require_once __DIR__ . '/../config/database.php';

/**
 * Check if admin is logged in
 * 
 * @return bool True if logged in, false otherwise
 */
function isAdminLoggedIn() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

/**
 * Require admin login - redirect to login page if not logged in
 * 
 * @param string $redirect_url Optional redirect URL after login
 */
function requireAdminLogin($redirect_url = '') {
    if (!isAdminLoggedIn()) {
        $redirect = $redirect_url ? '?redirect=' . urlencode($redirect_url) : '';
        
        // Check if we're already in the admin folder
        $current_dir = dirname($_SERVER['PHP_SELF']);
        if (strpos($current_dir, '/admin') !== false) {
            // We're in admin folder, use relative path
            header('Location: login.php' . $redirect);
        } else {
            // We're outside admin folder, use full path
            header('Location: admin/login.php' . $redirect);
        }
        exit();
    }
}

/**
 * Get current admin information
 * 
 * @return array|false Admin data or false if not logged in
 */
function getCurrentAdmin() {
    if (!isAdminLoggedIn()) {
        return false;
    }
    
    try {
        $sql = "SELECT admin_id, username, logo, status, created_at, updated_at FROM admin WHERE admin_id = ?";
        return fetchRow($sql, [$_SESSION['admin_id']]);
    } catch (PDOException $e) {
        error_log("Failed to get current admin: " . $e->getMessage());
        return false;
    }
}

/**
 * Update admin password
 * 
 * @param int $admin_id Admin ID
 * @param string $new_password New password (plain text)
 * @return bool True if successful, false otherwise
 */
function updateAdminPassword($admin_id, $new_password) {
    try {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $sql = "UPDATE admin SET password = ?, updated_at = CURRENT_TIMESTAMP WHERE admin_id = ?";
        $stmt = executeQuery($sql, [$hashed_password, $admin_id]);
        return $stmt !== false;
    } catch (PDOException $e) {
        error_log("Failed to update admin password: " . $e->getMessage());
        return false;
    }
}

/**
 * Create new admin user
 * 
 * @param string $username Username
 * @param string $password Password (plain text)
 * @param string $logo Optional logo path
 * @return int|false Admin ID if successful, false otherwise
 */
function createAdmin($username, $password, $logo = null) {
    try {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO admin (username, password, logo, status) VALUES (?, ?, ?, 'active')";
        $stmt = executeQuery($sql, [$username, $hashed_password, $logo]);
        
        if ($stmt) {
            return getLastInsertId();
        }
        return false;
    } catch (PDOException $e) {
        error_log("Failed to create admin: " . $e->getMessage());
        return false;
    }
}

/**
 * Update admin profile
 * 
 * @param int $admin_id Admin ID
 * @param array $data Data to update (username, logo, status)
 * @return bool True if successful, false otherwise
 */
function updateAdminProfile($admin_id, $data) {
    try {
        $fields = [];
        $values = [];
        
        if (isset($data['username'])) {
            $fields[] = "username = ?";
            $values[] = $data['username'];
        }
        
        if (isset($data['logo'])) {
            $fields[] = "logo = ?";
            $values[] = $data['logo'];
        }
        
        if (isset($data['status'])) {
            $fields[] = "status = ?";
            $values[] = $data['status'];
        }
        
        if (empty($fields)) {
            return false;
        }
        
        $fields[] = "updated_at = CURRENT_TIMESTAMP";
        $values[] = $admin_id;
        
        $sql = "UPDATE admin SET " . implode(', ', $fields) . " WHERE admin_id = ?";
        $stmt = executeQuery($sql, $values);
        return $stmt !== false;
    } catch (PDOException $e) {
        error_log("Failed to update admin profile: " . $e->getMessage());
        return false;
    }
}

/**
 * Get all admin users
 * 
 * @return array|false Array of admin users or false on error
 */
function getAllAdmins() {
    try {
        $sql = "SELECT admin_id, username, logo, status, created_at, updated_at FROM admin ORDER BY created_at DESC";
        return fetchAll($sql);
    } catch (PDOException $e) {
        error_log("Failed to get all admins: " . $e->getMessage());
        return false;
    }
}

/**
 * Delete admin user
 * 
 * @param int $admin_id Admin ID to delete
 * @return bool True if successful, false otherwise
 */
function deleteAdmin($admin_id) {
    try {
        // Prevent deleting the last admin
        $count_sql = "SELECT COUNT(*) as count FROM admin WHERE status = 'active'";
        $count_result = fetchRow($count_sql);
        
        if ($count_result && $count_result['count'] <= 1) {
            return false; // Cannot delete the last admin
        }
        
        $sql = "DELETE FROM admin WHERE admin_id = ?";
        $stmt = executeQuery($sql, [$admin_id]);
        return $stmt !== false;
    } catch (PDOException $e) {
        error_log("Failed to delete admin: " . $e->getMessage());
        return false;
    }
}

/**
 * Log admin activity (optional - for audit trail)
 * 
 * @param int $admin_id Admin ID
 * @param string $action Action performed
 * @param string $details Additional details
 * @return bool True if successful, false otherwise
 */
function logAdminActivity($admin_id, $action, $details = '') {
    // This is a placeholder for future implementation
    // You can create an admin_activity_log table if needed
    error_log("Admin Activity - ID: $admin_id, Action: $action, Details: $details");
    return true;
}

/**
 * Check if username exists
 * 
 * @param string $username Username to check
 * @param int $exclude_id Optional admin ID to exclude from check
 * @return bool True if username exists, false otherwise
 */
function usernameExists($username, $exclude_id = null) {
    try {
        $sql = "SELECT admin_id FROM admin WHERE username = ?";
        $params = [$username];
        
        if ($exclude_id) {
            $sql .= " AND admin_id != ?";
            $params[] = $exclude_id;
        }
        
        $result = fetchRow($sql, $params);
        return $result !== false;
    } catch (PDOException $e) {
        error_log("Failed to check username existence: " . $e->getMessage());
        return false;
    }
}
?>
