<?php
session_start();
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';
requireAdminLogin();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $career_id = intval($_POST['id']);
    
    try {
        $sql = "DELETE FROM careers WHERE career_id = ?";
        $stmt = executeQuery($sql, [$career_id]);
        
        if ($stmt) {
            echo json_encode(['success' => true, 'message' => 'Job posting deleted successfully.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to delete job posting.']);
        }
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
}
?>

