<?php
session_start();
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';
requireAdminLogin();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $gallery_id = intval($_POST['id']);
    
    try {
        $sql = "SELECT gallery_path FROM gallery WHERE gallery_id = ?";
        $gallery = fetchRow($sql, [$gallery_id]);
        
        if ($gallery) {
            $sql = "DELETE FROM gallery WHERE gallery_id = ?";
            $stmt = executeQuery($sql, [$gallery_id]);
            
            if ($stmt) {
                if (!empty($gallery['gallery_path']) && strpos($gallery['gallery_path'], 'uploads/') === 0) {
                    $image_path = __DIR__ . '/../' . $gallery['gallery_path'];
                    if (file_exists($image_path)) {
                        unlink($image_path);
                    }
                }
                echo json_encode(['success' => true, 'message' => 'Gallery image deleted successfully.']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to delete gallery image.']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Gallery image not found.']);
        }
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
}
?>

