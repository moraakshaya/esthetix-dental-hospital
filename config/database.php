<?php
/**
 * Database Configuration for Esthetix Dental
 * 
 * This file contains the database connection settings
 * Update these values according to your database setup
 */

// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'esthetix-dental');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// PDO options
$pdo_options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

/**
 * Get database connection
 * 
 * @return PDO Database connection object
 * @throws PDOException If connection fails
 */
function getDBConnection() {
    global $pdo_options;
    
    try {
        $dsn = "mysql:host=" . DB_HOST . ";port=3306;dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $pdo_options);
        return $pdo;
    } catch (PDOException $e) {
        error_log("Database connection failed: " . $e->getMessage());
        throw new PDOException("Database connection failed. Please check your configuration.");
    }
}

/**
 * Test database connection
 * 
 * @return bool True if connection successful, false otherwise
 */
function testDBConnection() {
    try {
        $pdo = getDBConnection();
        return true;
    } catch (PDOException $e) {
        return false;
    }
}

/**
 * Execute a prepared statement
 * 
 * @param string $sql SQL query with placeholders
 * @param array $params Parameters to bind
 * @return PDOStatement|false
 */
function executeQuery($sql, $params = []) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    } catch (PDOException $e) {
        error_log("Query execution failed: " . $e->getMessage());
        return false;
    }
}

/**
 * Get a single row from database
 * 
 * @param string $sql SQL query
 * @param array $params Parameters to bind
 * @return array|false
 */
function fetchRow($sql, $params = []) {
    $stmt = executeQuery($sql, $params);
    return $stmt ? $stmt->fetch() : false;
}

/**
 * Get multiple rows from database
 * 
 * @param string $sql SQL query
 * @param array $params Parameters to bind
 * @return array|false
 */
function fetchAll($sql, $params = []) {
    $stmt = executeQuery($sql, $params);
    return $stmt ? $stmt->fetchAll() : false;
}

/**
 * Get the last inserted ID
 * 
 * @return string|false
 */
function getLastInsertId() {
    try {
        $pdo = getDBConnection();
        return $pdo->lastInsertId();
    } catch (PDOException $e) {
        error_log("Failed to get last insert ID: " . $e->getMessage());
        return false;
    }
}

/**
 * Begin database transaction
 * 
 * @return bool
 */
function beginTransaction() {
    try {
        $pdo = getDBConnection();
        return $pdo->beginTransaction();
    } catch (PDOException $e) {
        error_log("Failed to begin transaction: " . $e->getMessage());
        return false;
    }
}

/**
 * Commit database transaction
 * 
 * @return bool
 */
function commitTransaction() {
    try {
        $pdo = getDBConnection();
        return $pdo->commit();
    } catch (PDOException $e) {
        error_log("Failed to commit transaction: " . $e->getMessage());
        return false;
    }
}

/**
 * Rollback database transaction
 * 
 * @return bool
 */
function rollbackTransaction() {
    try {
        $pdo = getDBConnection();
        return $pdo->rollBack();
    } catch (PDOException $e) {
        error_log("Failed to rollback transaction: " . $e->getMessage());
        return false;
    }
}


// In config/database.php (after connection code)
function fetchOne($sql, $params = [])
{
    $pdo = getDBConnection();   // correct way
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

?>
