<?php
session_start();
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';
requireAdminLogin();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $slider_id = intval($_POST['id']);
    
    try {
        $sql = "SELECT image FROM sliders WHERE slider_id = ?";
        $slider = fetchRow($sql, [$slider_id]);
        
        if ($slider) {
            $sql = "DELETE FROM sliders WHERE slider_id = ?";
            $stmt = executeQuery($sql, [$slider_id]);
            
            if ($stmt) {
                if (!empty($slider['image']) && strpos($slider['image'], 'uploads/') === 0) {
                    $image_path = __DIR__ . '/../' . $slider['image'];
                    if (file_exists($image_path)) {
                        unlink($image_path);
                    }
                }
                echo json_encode(['success' => true, 'message' => 'Slider deleted successfully.']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to delete slider.']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Slider not found.']);
        }
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
}
?>

