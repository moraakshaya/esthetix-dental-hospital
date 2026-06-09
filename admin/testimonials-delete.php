<?php
session_start();
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';
requireAdminLogin();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $testimonial_id = intval($_POST['id']);
    
    try {
        $sql = "SELECT image FROM testimonials WHERE testimonial_id = ?";
        $testimonial = fetchRow($sql, [$testimonial_id]);
        
        if ($testimonial) {
            $sql = "DELETE FROM testimonials WHERE testimonial_id = ?";
            $stmt = executeQuery($sql, [$testimonial_id]);
            
            if ($stmt) {
                if (!empty($testimonial['image']) && strpos($testimonial['image'], 'uploads/') === 0) {
                    $image_path = __DIR__ . '/../' . $testimonial['image'];
                    if (file_exists($image_path)) {
                        unlink($image_path);
                    }
                }
                echo json_encode(['success' => true, 'message' => 'Testimonial deleted successfully.']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to delete testimonial.']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Testimonial not found.']);
        }
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
}
?>

