<?php
session_start();

// Include authentication functions
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';

// Check if user is logged in
requireAdminLogin();

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: login.php?logout=1');
    exit();
}

// Initialize messages
$success_message = isset($_SESSION['success_message']) ? $_SESSION['success_message'] : '';
$error_message = isset($_SESSION['error_message']) ? $_SESSION['error_message'] : '';
unset($_SESSION['success_message']);
unset($_SESSION['error_message']);

// Fetch blogs from database
try {
    $sql = "SELECT blog_id as id, title, slug, short_desc, author, category, status, created_at, updated_at
            FROM blog 
            ORDER BY created_at DESC";
    $blogs = fetchAll($sql);
    
    if (!$blogs) {
        $blogs = [];
    }
} catch (Exception $e) {
    $error_message = 'Failed to load blog posts: ' . $e->getMessage();
    $blogs = [];
}

$categories = ['Dental Care', 'Dental Procedures', 'Cosmetic Dentistry', 'Oral Health', 'General'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog Management - Esthetix Dental</title>
    <link rel="shortcut icon" type="image/x-icon" href="../images/fav.png">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Onest:wght@100..900&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="../css/all.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #3a3737;
            --accent-color: #fddb53;
            --white-color: #ffffff;
            --text-color: #527282;
            --sidebar-bg: #2a2727;
            --sidebar-hover: #3a3737;
            --border-color: #e0e0e0;
            --success-color: #28a745;
            --warning-color: #ffc107;
            --danger-color: #dc3545;
            --info-color: #17a2b8;
            --shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 10px 30px rgba(0, 0, 0, 0.15);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Onest', sans-serif;
            background: #f8f9fa;
            color: var(--text-color);
            overflow-x: hidden;
        }

        .top-bar {
            background: var(--white-color);
            padding: 20px 30px;
            box-shadow: var(--shadow);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .page-title {
            font-size: 24px;
            font-weight: 600;
            color: var(--primary-color);
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            background: var(--accent-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-color);
            font-weight: 600;
        }

        .user-details {
            display: flex;
            flex-direction: column;
        }

        .user-name {
            font-weight: 600;
            color: var(--primary-color);
            font-size: 14px;
        }

        .user-role {
            font-size: 12px;
            color: var(--text-color);
        }

        .logout-btn {
            background: var(--danger-color);
            color: var(--white-color);
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .logout-btn:hover {
            background: #c82333;
            transform: translateY(-1px);
        }

        /* Content Area */
        .content-area {
            padding: 30px;
        }

        .content-card {
            background: var(--white-color);
            border-radius: 12px;
            box-shadow: var(--shadow);
            padding: 30px;
            margin-bottom: 30px;
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--border-color);
        }

        .card-title {
            font-size: 20px;
            font-weight: 600;
            color: var(--primary-color);
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary {
            background: var(--accent-color);
            color: var(--primary-color);
        }

        .btn-primary:hover {
            background: #f4c430;
            transform: translateY(-1px);
        }

        .btn-success {
            background: var(--success-color);
            color: var(--white-color);
        }

        .btn-warning {
            background: var(--warning-color);
            color: var(--primary-color);
        }

        .btn-danger {
            background: var(--danger-color);
            color: var(--white-color);
        }

        .btn-info {
            background: var(--info-color);
            color: var(--white-color);
        }

        /* Blogs Table */
        .blogs-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .blogs-table th,
        .blogs-table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
        }

        .blogs-table th {
            background: #f8f9fa;
            font-weight: 600;
            color: var(--primary-color);
        }

        .blogs-table tr:hover {
            background: #f8f9fa;
        }

        .blog-title {
            font-weight: 600;
            color: var(--primary-color);
            max-width: 300px;
        }

        .blog-meta {
            font-size: 12px;
            color: var(--text-color);
            margin-top: 5px;
        }

        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }

        .status-active {
            background: rgba(40, 167, 69, 0.1);
            color: var(--success-color);
        }

        .status-inactive {
            background: rgba(220, 53, 69, 0.1);
            color: var(--danger-color);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.mobile-open {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .top-bar {
                padding: 15px 20px;
            }

            .content-area {
                padding: 20px;
            }

            .user-details {
                display: none;
            }

            .blogs-table {
                font-size: 14px;
            }

            .blogs-table th,
            .blogs-table td {
                padding: 10px;
            }
        }
    </style>
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Bar -->
        <div class="top-bar">
            <h1 class="page-title">Blog Management</h1>
            
            <div class="user-info">
                <div class="user-avatar">
                    <?php echo strtoupper(substr($_SESSION['admin_username'], 0, 1)); ?>
                </div>
                <div class="user-details">
                    <div class="user-name"><?php echo htmlspecialchars($_SESSION['admin_username']); ?></div>
                    <div class="user-role">Administrator</div>
                </div>
                <a href="?logout=1" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i>
                    Logout
                </a>
            </div>
        </div>

        <!-- Content Area -->
        <div class="content-area">
            <div class="content-card">
                <div class="card-header">
                    <h2 class="card-title">Blog Posts</h2>
                    <a href="blog-add.php" class="btn btn-primary">
                        <i class="fas fa-plus"></i>
                        Add New Blog Post
                    </a>
                </div>
                
                <?php if (!empty($success_message)): ?>
                    <div style="background:#d4edda;color:#155724;padding:15px;border-radius:8px;margin-bottom:20px;border:1px solid #c3e6cb">
                        <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success_message); ?>
                    </div>
                <?php endif; ?>
                <?php if (!empty($error_message)): ?>
                    <div style="background:#f8d7da;color:#721c24;padding:15px;border-radius:8px;margin-bottom:20px;border:1px solid #f5c6cb">
                        <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error_message); ?>
                    </div>
                <?php endif; ?>
                
                <?php if (empty($blogs)): ?>
                    <div style="text-align:center;padding:40px;color:var(--text-color)">
                        <i class="fas fa-blog" style="font-size:64px;color:#ddd;margin-bottom:20px"></i>
                        <p>No blog posts found. Click "Add New Blog Post" to create your first blog post.</p>
                    </div>
                <?php else: ?>
                <table class="blogs-table">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Author</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($blogs as $blog): ?>
                        <tr id="blog-<?php echo $blog['id']; ?>">
                            <td>
                                <div class="blog-title"><?php echo htmlspecialchars($blog['title']); ?></div>
                                <?php if (!empty($blog['short_desc'])): ?>
                                    <div class="blog-meta"><?php echo htmlspecialchars(substr($blog['short_desc'], 0, 80)) . '...'; ?></div>
                                <?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($blog['category'] ?? 'General'); ?></td>
                            <td><?php echo htmlspecialchars($blog['author'] ?? 'Admin'); ?></td>
                            <td><span class="status-badge status-<?php echo $blog['status']; ?>"><?php echo ucfirst($blog['status']); ?></span></td>
                            <td><?php echo date('M d, Y', strtotime($blog['created_at'])); ?></td>
                            <td>
                                <a href="blog-edit.php?id=<?php echo $blog['id']; ?>" class="btn btn-warning" style="padding: 5px 10px; font-size: 12px;">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button class="btn btn-danger" onclick="deleteBlog(<?php echo $blog['id']; ?>)" style="padding: 5px 10px; font-size: 12px;">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        function deleteBlog(id) {
            if (confirm('Are you sure you want to delete this blog post? This action cannot be undone.')) {
                // Create form data
                const formData = new FormData();
                formData.append('id', id);
                
                // Send AJAX request to delete
                fetch('blog-delete.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Remove the blog row from DOM
                        const blogRow = document.getElementById('blog-' + id);
                        if (blogRow) {
                            blogRow.style.transition = 'all 0.3s ease';
                            blogRow.style.opacity = '0';
                            setTimeout(() => {
                                blogRow.remove();
                                // Check if no more blogs
                                const tableBody = document.querySelector('.blogs-table tbody');
                                if (tableBody && tableBody.children.length === 0) {
                                    location.reload();
                                }
                            }, 300);
                        }
                        alert(data.message || 'Blog post deleted successfully!');
                    } else {
                        alert('Error: ' + (data.message || 'Failed to delete blog post.'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred while deleting the blog post. Please try again.');
                });
            }
        }
    </script>
</body>
</html>

