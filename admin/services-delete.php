<?php
session_start();
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';
requireAdminLogin();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $service_id = intval($_POST['id']);
    
    try {
        $sql = "SELECT image FROM services WHERE services_id = ?";
        $service = fetchRow($sql, [$service_id]);
        
        if ($service) {
            $sql = "DELETE FROM services WHERE services_id = ?";
            $stmt = executeQuery($sql, [$service_id]);
            
            if ($stmt) {
                if (!empty($service['image']) && strpos($service['image'], 'uploads/') === 0) {
                    $image_path = __DIR__ . '/../' . $service['image'];
                    if (file_exists($image_path)) {
                        unlink($image_path);
                    }
                }
                echo json_encode(['success' => true, 'message' => 'Service deleted successfully.']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to delete service.']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Service not found.']);
        }
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
}
?>

