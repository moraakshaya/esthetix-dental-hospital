<?php
session_start();
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';
requireAdminLogin();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $blog_id = intval($_POST['id']);
    
    try {
        // Get blog post to delete featured image if exists
        $sql = "SELECT featured_image FROM blog WHERE blog_id = ?";
        $blog = fetchRow($sql, [$blog_id]);
        
        if ($blog && !empty($blog['featured_image'])) {
            $image_path = __DIR__ . '/../' . $blog['featured_image'];
            if (file_exists($image_path)) {
                unlink($image_path);
            }
        }
        
        // Delete blog post
        $sql = "DELETE FROM blog WHERE blog_id = ?";
        $stmt = executeQuery($sql, [$blog_id]);
        
        if ($stmt) {
            echo json_encode(['success' => true, 'message' => 'Blog post deleted successfully.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to delete blog post.']);
        }
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
}
?>

