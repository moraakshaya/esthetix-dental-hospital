<?php
session_start();
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';
requireAdminLogin();

$error_message = '';

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: login.php?logout=1');
    exit();
}

// Function to generate slug from title
function generateSlug($title) {
    $slug = strtolower(trim($title));
    $slug = preg_replace('/[^a-z0-9-]+/', '-', $slug);
    $slug = preg_replace('/-+/', '-', $slug);
    $slug = trim($slug, '-');
    return $slug;
}

$blog_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

try {
    $sql = "SELECT blog_id as id, title, slug, short_desc, content, featured_image, author, category, status FROM blog WHERE blog_id = ?";
    $blog = fetchRow($sql, [$blog_id]);
    
    if (!$blog) {
        $_SESSION['error_message'] = 'Blog post not found.';
        header('Location: blog.php');
        exit();
    }
} catch (Exception $e) {
    $_SESSION['error_message'] = 'Failed to load blog post: ' . $e->getMessage();
    header('Location: blog.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $slug = trim($_POST['slug'] ?? '');
    $short_desc = trim($_POST['short_desc'] ?? '');
    $content = $_POST['content'] ?? '';
    $author = trim($_POST['author'] ?? 'Admin');
    $category = trim($_POST['category'] ?? 'General');
    $status = $_POST['status'] ?? 'active';
    
    // Generate slug if not provided
    if (empty($slug) && !empty($title)) {
        $slug = generateSlug($title);
    }
    
    // Ensure slug is unique (excluding current blog)
    if (!empty($slug)) {
        $check_sql = "SELECT blog_id FROM blog WHERE slug = ? AND blog_id != ?";
        $existing = fetchRow($check_sql, [$slug, $blog_id]);
        if ($existing) {
            $slug = $slug . '-' . time();
        }
    }
    
    $featured_image = $blog['featured_image']; // Keep existing image
    
    // Handle file upload if new image provided
    if (isset($_FILES['featured_image']) && $_FILES['featured_image']['error'] === UPLOAD_ERR_OK) {
        $image = $_FILES['featured_image'];
        $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
        $max_size = 5 * 1024 * 1024; // 5MB
        
        if (!in_array($image['type'], $allowed_types)) {
            $error_message = 'Invalid file type. Please upload a JPEG, PNG, GIF, or WebP image.';
        } elseif ($image['size'] > $max_size) {
            $error_message = 'File size too large. Maximum size is 5MB.';
        } else {
            // Create upload directory if it doesn't exist
            $upload_dir = __DIR__ . '/../uploads/blog/';
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            
            // Delete old image if exists
            if ($featured_image && file_exists(__DIR__ . '/../' . $featured_image)) {
                unlink(__DIR__ . '/../' . $featured_image);
            }
            
            // Generate unique filename
            $file_extension = pathinfo($image['name'], PATHINFO_EXTENSION);
            $new_filename = 'blog_' . time() . '_' . uniqid() . '.' . $file_extension;
            $upload_path = $upload_dir . $new_filename;
            $db_image_path = 'uploads/blog/' . $new_filename;
            
            // Move uploaded file
            if (move_uploaded_file($image['tmp_name'], $upload_path)) {
                $featured_image = $db_image_path;
            } else {
                $error_message = 'Failed to upload image. Please try again.';
            }
        }
    }
    
    if (empty($title)) {
        $error_message = 'Please fill in all required fields.';
    } else {
        try {
            $sql = "UPDATE blog SET title = ?, slug = ?, short_desc = ?, content = ?, featured_image = ?, author = ?, category = ?, status = ? WHERE blog_id = ?";
            $stmt = executeQuery($sql, [$title, $slug, $short_desc, $content, $featured_image, $author, $category, $status, $blog_id]);
            
            if ($stmt) {
                $_SESSION['success_message'] = 'Blog post updated successfully!';
                header('Location: blog.php');
                exit();
            } else {
                $error_message = 'Failed to update blog post.';
            }
        } catch (Exception $e) {
            $error_message = 'Database error: ' . $e->getMessage();
        }
        
        // Update local $blog array for form display
        $blog = [
            'id' => $blog_id, 
            'title' => $title, 
            'slug' => $slug,
            'short_desc' => $short_desc,
            'content' => $content,
            'featured_image' => $featured_image,
            'author' => $author,
            'category' => $category,
            'status' => $status
        ];
    }
}

$categories = ['Dental Care', 'Dental Procedures', 'Cosmetic Dentistry', 'Oral Health', 'General'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Blog Post - Esthetix Dental</title>
    <link rel="shortcut icon" type="image/x-icon" href="../images/fav.png">
    <link href="https://fonts.googleapis.com/css2?family=Onest:wght@100..900&display=swap" rel="stylesheet">
    <link href="../css/all.css" rel="stylesheet">
     <script src="https://cdn.tiny.cloud/1/nsk204iwk4aj4rhj539u5vwgpcnhntwnsez546ndzplfmo4w/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
    <style>:root{--primary-color:#3a3737;--accent-color:#fddb53;--white-color:#fff;--text-color:#527282;--sidebar-bg:#2a2727;--sidebar-hover:#3a3737;--border-color:#e0e0e0;--danger-color:#dc3545;--shadow:0 2px 10px rgba(0,0,0,.1)}*{margin:0;padding:0;box-sizing:border-box}body{font-family:'Onest',sans-serif;background:#f8f9fa;color:var(--text-color)}.sidebar{position:fixed;top:0;left:0;height:100vh;width:280px;background:var(--sidebar-bg);transition:all .3s ease;z-index:1000;box-shadow:2px 0 10px rgba(0,0,0,.1)}.sidebar.collapsed{width:70px}.sidebar-header{padding:20px;border-bottom:1px solid rgba(255,255,255,.1);display:flex;align-items:center;gap:15px}.sidebar.collapsed .sidebar-header{justify-content:center;padding:20px 10px}.logo{width:40px;height:40px;background:var(--accent-color);border-radius:10px;display:flex;align-items:center;justify-content:center}.logo i{font-size:20px;color:var(--primary-color)}.sidebar-title{color:var(--white-color);font-size:18px;font-weight:600;white-space:nowrap;transition:opacity .3s ease}.sidebar.collapsed .sidebar-title{opacity:0;width:0}.sidebar-toggle{position:absolute;top:20px;right:-15px;width:30px;height:30px;background:var(--accent-color);border:none;border-radius:50%;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:all .3s ease;z-index:1001}.sidebar-toggle:hover{transform:scale(1.1)}.sidebar-toggle i{color:var(--primary-color);font-size:14px;transition:transform .3s ease}.sidebar.collapsed .sidebar-toggle i{transform:rotate(180deg)}.sidebar-menu{padding:20px 0}.menu-item{display:flex;align-items:center;gap:15px;padding:15px 20px;color:rgba(255,255,255,.8);text-decoration:none;transition:all .3s ease;border-left:3px solid transparent;position:relative}.sidebar.collapsed .menu-item{padding:15px 10px;justify-content:center}.menu-item:hover{background:var(--sidebar-hover);color:var(--white-color);border-left-color:var(--accent-color)}.menu-item.active{background:var(--sidebar-hover);color:var(--accent-color);border-left-color:var(--accent-color)}.menu-item i{font-size:18px;width:20px;text-align:center}.menu-item span{white-space:nowrap;transition:opacity .3s ease}.sidebar.collapsed .menu-item span{opacity:0;width:0}.menu-item .tooltip{position:absolute;left:70px;background:var(--primary-color);color:var(--white-color);padding:8px 12px;border-radius:6px;font-size:14px;white-space:nowrap;opacity:0;visibility:hidden;transition:all .3s ease;z-index:1002}.sidebar.collapsed .menu-item:hover .tooltip{opacity:1;visibility:visible}.main-content{margin-left:280px;transition:margin-left .3s ease;min-height:100vh}.sidebar.collapsed+.main-content{margin-left:70px}.top-bar{background:var(--white-color);padding:20px 30px;box-shadow:var(--shadow);display:flex;justify-content:space-between;align-items:center;position:sticky;top:0;z-index:100}.page-title{font-size:24px;font-weight:600;color:var(--primary-color)}.user-info{display:flex;align-items:center;gap:15px}.user-avatar{width:40px;height:40px;background:var(--accent-color);border-radius:50%;display:flex;align-items:center;justify-content:center;color:var(--primary-color);font-weight:600}.user-details{display:flex;flex-direction:column}.user-name{font-weight:600;color:var(--primary-color);font-size:14px}.user-role{font-size:12px;color:var(--text-color)}.logout-btn{background:var(--danger-color);color:var(--white-color);border:none;padding:8px 16px;border-radius:6px;cursor:pointer;font-size:14px;transition:all .3s ease;text-decoration:none}.logout-btn:hover{background:#c82333;transform:translateY(-1px)}.content-area{padding:30px}.content-card{background:var(--white-color);border-radius:12px;box-shadow:var(--shadow);padding:30px;margin-bottom:30px}.card-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:25px;padding-bottom:15px;border-bottom:1px solid var(--border-color)}.card-title{font-size:20px;font-weight:600;color:var(--primary-color)}.btn{padding:10px 20px;border:none;border-radius:6px;cursor:pointer;font-size:14px;font-weight:500;transition:all .3s ease;text-decoration:none;display:inline-flex;align-items:center;gap:8px}.btn-primary{background:var(--accent-color);color:var(--primary-color)}.btn-primary:hover{background:#f4c430;transform:translateY(-1px)}.btn-secondary{background:#6c757d;color:var(--white-color)}.btn-secondary:hover{background:#5a6268;transform:translateY(-1px)}.form-group{margin-bottom:20px}.form-label{display:block;font-weight:600;color:var(--primary-color);margin-bottom:8px;font-size:14px}.form-input{width:100%;padding:12px 15px;border:2px solid var(--border-color);border-radius:8px;font-size:14px;font-family:'Onest',sans-serif;transition:border-color .3s ease}.form-input:focus{outline:none;border-color:var(--accent-color)}.form-row{display:grid;grid-template-columns:1fr 1fr;gap:20px}.image-preview{width:100%;max-width:400px;height:200px;border:2px dashed var(--border-color);border-radius:8px;display:flex;align-items:center;justify-content:center;background:#f8f9fa;margin-top:10px;overflow:hidden}.image-preview img{max-width:100%;max-height:100%;object-fit:cover}.image-preview-placeholder{color:var(--text-color);text-align:center}.form-actions{display:flex;gap:15px;margin-top:30px;padding-top:20px;border-top:1px solid var(--border-color)}@media (max-width:768px){.sidebar{transform:translateX(-100%)}.main-content{margin-left:0}.form-row{grid-template-columns:1fr}.user-details{display:none}}</style>
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>
    <div class="main-content">
        <div class="top-bar">
            <h1 class="page-title">Edit Blog Post</h1>
            <div class="user-info">
                <div class="user-avatar"><?php echo strtoupper(substr($_SESSION['admin_username'],0,1));?></div>
                <div class="user-details"><div class="user-name"><?php echo htmlspecialchars($_SESSION['admin_username']);?></div><div class="user-role">Administrator</div></div>
                <a href="?logout=1" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
        <div class="content-area">
            <div class="content-card">
                <div class="card-header">
                    <h2 class="card-title">Blog Post Details</h2>
                    <a href="blog.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back to Blog</a>
                </div>
                <form method="POST" enctype="multipart/form-data">
                    <?php if (!empty($error_message)): ?>
                        <div style="background:#f8d7da;color:#721c24;padding:15px;border-radius:8px;margin-bottom:20px;border:1px solid #f5c6cb">
                            <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error_message); ?>
                        </div>
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label class="form-label">Title <span style="color:red">*</span></label>
                        <input type="text" class="form-input" name="title" id="title" value="<?php echo htmlspecialchars($blog['title']); ?>" required onkeyup="generateSlug()">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Slug (URL-friendly)</label>
                        <input type="text" class="form-input" name="slug" id="slug" value="<?php echo htmlspecialchars($blog['slug'] ?? ''); ?>">
                        <small style="color: var(--text-color); font-size: 12px;">Leave empty to auto-generate from title</small>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Category <span style="color:red">*</span></label>
                            <select class="form-input" name="category" required>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo htmlspecialchars($cat); ?>"<?php echo ($blog['category'] ?? 'General') === $cat ? ' selected' : ''; ?>>
                                        <?php echo htmlspecialchars($cat); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Author</label>
                            <input type="text" class="form-input" name="author" value="<?php echo htmlspecialchars($blog['author'] ?? 'Admin'); ?>">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Short Description (Excerpt)</label>
                        <textarea class="form-input" name="short_desc" rows="3" placeholder="Brief summary of the blog post"><?php echo htmlspecialchars($blog['short_desc'] ?? ''); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Content <span style="color:red">*</span></label>
                        <textarea id="content" name="content" class="form-input"><?php echo htmlspecialchars($blog['content'] ?? ''); ?></textarea>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Featured Image</label>
                            <?php if (!empty($blog['featured_image'])): ?>
                                <div style="margin-bottom: 10px;">
                                    <img src="../<?php echo htmlspecialchars($blog['featured_image']); ?>" alt="Current image" style="max-width: 200px; height: auto; border-radius: 8px;">
                                    <p style="font-size: 12px; color: var(--text-color); margin-top: 5px;">Current image</p>
                                </div>
                            <?php endif; ?>
                            <input type="file" class="form-input" name="featured_image" accept="image/*" onchange="previewImage(this)">
                            <div class="image-preview" id="imagePreview">
                                <?php if (empty($blog['featured_image'])): ?>
                                    <div class="image-preview-placeholder">
                                        <i class="fas fa-image" style="font-size: 48px; color: #ccc;"></i>
                                        <p>No image selected</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Status <span style="color:red">*</span></label>
                            <select class="form-input" name="status" required>
                                <option value="active"<?php echo $blog['status'] === 'active' ? ' selected' : ''; ?>>Active</option>
                                <option value="inactive"<?php echo $blog['status'] === 'inactive' ? ' selected' : ''; ?>>Inactive</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update Blog Post</button>
                        <a href="blog.php" class="btn btn-secondary"><i class="fas fa-times"></i> Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script>
        tinymce.init({selector:'#content',height:400,menubar:false,plugins:['advlist','autolink','lists','link','image','charmap','preview','anchor','searchreplace','visualblocks','code','fullscreen','insertdatetime','media','table','code','help','wordcount'],toolbar:'undo redo | blocks | bold italic forecolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | removeformat | help',content_style:'body { font-family: Onest, sans-serif; font-size: 14px }'});
        function toggleSidebar(){const sidebar=document.getElementById('sidebar');sidebar.classList.toggle('collapsed');localStorage.setItem('sidebarCollapsed',sidebar.classList.contains('collapsed'))}
        document.addEventListener('DOMContentLoaded',function(){const isCollapsed=localStorage.getItem('sidebarCollapsed')==='true';if(isCollapsed){document.getElementById('sidebar').classList.add('collapsed')}});
        function generateSlug() {
            const title = document.getElementById('title').value;
            const slugInput = document.getElementById('slug');
            if (slugInput.value === '' || slugInput.value === '<?php echo htmlspecialchars($blog['slug'] ?? ''); ?>') {
                const slug = title.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
                slugInput.value = slug;
            }
        }
        function previewImage(input) {
            const preview = document.getElementById('imagePreview');
            const file = input.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.innerHTML = `<img src="${e.target.result}" alt="Preview">`;
                };
                reader.readAsDataURL(file);
            } else {
                preview.innerHTML = '<div class="image-preview-placeholder"><i class="fas fa-image" style="font-size: 48px; color: #ccc;"></i><p>No image selected</p></div>';
            }
        }
    </script>
</body>
</html>

