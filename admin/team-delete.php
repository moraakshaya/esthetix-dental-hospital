<?php
session_start();
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';
requireAdminLogin();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $team_id = intval($_POST['id']);
    
    try {
        // Get the image path before deleting
        $sql = "SELECT image FROM team WHERE team_id = ?";
        $member = fetchRow($sql, [$team_id]);
        
        if ($member) {
            // Delete from database
            $sql = "DELETE FROM team WHERE team_id = ?";
            $stmt = executeQuery($sql, [$team_id]);
            
            if ($stmt) {
                // Delete image file if it exists in uploads folder
                if (!empty($member['image']) && strpos($member['image'], 'uploads/') === 0) {
                    $image_path = __DIR__ . '/../' . $member['image'];
                    if (file_exists($image_path)) {
                        unlink($image_path);
                    }
                }
                
                echo json_encode(['success' => true, 'message' => 'Team member deleted successfully.']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to delete team member.']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Team member not found.']);
        }
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
}
?>

