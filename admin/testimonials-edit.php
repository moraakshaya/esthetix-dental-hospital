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

$testimonial_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

try {
    $sql = "SELECT testimonial_id as id, patient_name, patient_age, treatment, rating, testimonial_text, image, status FROM testimonials WHERE testimonial_id = ?";
    $testimonial = fetchRow($sql, [$testimonial_id]);
    
    if (!$testimonial) {
        $_SESSION['error_message'] = 'Testimonial not found.';
        header('Location: testimonials.php');
        exit();
    }
} catch (Exception $e) {
    $_SESSION['error_message'] = 'Failed to load testimonial: ' . $e->getMessage();
    header('Location: testimonials.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $patient_name = trim($_POST['patient_name'] ?? '');
    $patient_age = intval($_POST['patient_age'] ?? 0);
    $treatment = trim($_POST['treatment'] ?? '');
    $rating = intval($_POST['rating'] ?? 5);
    $testimonial_text = $_POST['testimonial_text'] ?? '';
    $status = $_POST['status'] ?? 'active';
    
    if (empty($patient_name) || $patient_age < 1 || empty($treatment) || $rating < 1 || $rating > 5) {
        $error_message = 'Please fill in all required fields correctly.';
    } else {
        $db_image_path = $testimonial['image'];
        
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $image = $_FILES['image'];
            $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
            
            if (!in_array($image['type'], $allowed_types)) {
                $error_message = 'Invalid file type.';
            } elseif ($image['size'] > 5 * 1024 * 1024) {
                $error_message = 'File size too large. Maximum size is 5MB.';
            } else {
                $upload_dir = __DIR__ . '/../uploads/testimonials/';
                if (!file_exists($upload_dir)) mkdir($upload_dir, 0755, true);
                
                $new_filename = 'testimonial_' . time() . '_' . uniqid() . '.' . pathinfo($image['name'], PATHINFO_EXTENSION);
                $upload_path = $upload_dir . $new_filename;
                $new_db_image_path = 'uploads/testimonials/' . $new_filename;
                
                if (move_uploaded_file($image['tmp_name'], $upload_path)) {
                    if (!empty($testimonial['image']) && strpos($testimonial['image'], 'uploads/') === 0) {
                        $old_image = __DIR__ . '/../' . $testimonial['image'];
                        if (file_exists($old_image)) unlink($old_image);
                    }
                    $db_image_path = $new_db_image_path;
                }
            }
        }
        
        if (empty($error_message)) {
            try {
                $sql = "UPDATE testimonials SET patient_name = ?, patient_age = ?, treatment = ?, rating = ?, testimonial_text = ?, image = ?, status = ? WHERE testimonial_id = ?";
                $stmt = executeQuery($sql, [$patient_name, $patient_age, $treatment, $rating, $testimonial_text, $db_image_path, $status, $testimonial_id]);
                
                if ($stmt) {
                    $_SESSION['success_message'] = 'Testimonial updated successfully!';
                    header('Location: testimonials.php');
                    exit();
                } else {
                    $error_message = 'Failed to update testimonial.';
                }
            } catch (Exception $e) {
                $error_message = 'Database error: ' . $e->getMessage();
            }
        }
        
        $testimonial = ['id' => $testimonial_id, 'patient_name' => $patient_name, 'patient_age' => $patient_age, 'treatment' => $treatment, 'rating' => $rating, 'testimonial_text' => $testimonial_text, 'image' => $db_image_path, 'status' => $status];
    }
}

$treatments = ['Teeth Whitening', 'Dental Implants', 'Orthodontics', 'Root Canal', 'Cosmetic Dentistry', 'Periodontal Treatment', 'General Dentistry'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Testimonial - Esthetix Dental</title>
    <link rel="shortcut icon" type="image/x-icon" href="../images/fav.png">
    <link href="https://fonts.googleapis.com/css2?family=Onest:wght@100..900&display=swap" rel="stylesheet">
    <link href="../css/all.css" rel="stylesheet">
        <script src="https://cdn.tiny.cloud/1/nsk204iwk4aj4rhj539u5vwgpcnhntwnsez546ndzplfmo4w/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>

    <style>:root{--primary-color:#3a3737;--accent-color:#fddb53;--white-color:#fff;--text-color:#527282;--sidebar-bg:#2a2727;--sidebar-hover:#3a3737;--border-color:#e0e0e0;--danger-color:#dc3545;--shadow:0 2px 10px rgba(0,0,0,.1)}*{margin:0;padding:0;box-sizing:border-box}body{font-family:'Onest',sans-serif;background:#f8f9fa;color:var(--text-color)}.sidebar{position:fixed;top:0;left:0;height:100vh;width:280px;background:var(--sidebar-bg);transition:all .3s ease;z-index:1000;box-shadow:2px 0 10px rgba(0,0,0,.1)}.sidebar.collapsed{width:70px}.sidebar-header{padding:20px;border-bottom:1px solid rgba(255,255,255,.1);display:flex;align-items:center;gap:15px}.sidebar.collapsed .sidebar-header{justify-content:center;padding:20px 10px}.logo{width:40px;height:40px;background:var(--accent-color);border-radius:10px;display:flex;align-items:center;justify-content:center}.logo i{font-size:20px;color:var(--primary-color)}.sidebar-title{color:var(--white-color);font-size:18px;font-weight:600;white-space:nowrap;transition:opacity .3s ease}.sidebar.collapsed .sidebar-title{opacity:0;width:0}.sidebar-toggle{position:absolute;top:20px;right:-15px;width:30px;height:30px;background:var(--accent-color);border:none;border-radius:50%;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:all .3s ease;z-index:1001}.sidebar-toggle:hover{transform:scale(1.1)}.sidebar-toggle i{color:var(--primary-color);font-size:14px;transition:transform .3s ease}.sidebar.collapsed .sidebar-toggle i{transform:rotate(180deg)}.sidebar-menu{padding:20px 0}.menu-item{display:flex;align-items:center;gap:15px;padding:15px 20px;color:rgba(255,255,255,.8);text-decoration:none;transition:all .3s ease;border-left:3px solid transparent;position:relative}.sidebar.collapsed .menu-item{padding:15px 10px;justify-content:center}.menu-item:hover{background:var(--sidebar-hover);color:var(--white-color);border-left-color:var(--accent-color)}.menu-item.active{background:var(--sidebar-hover);color:var(--accent-color);border-left-color:var(--accent-color)}.menu-item i{font-size:18px;width:20px;text-align:center}.menu-item span{white-space:nowrap;transition:opacity .3s ease}.sidebar.collapsed .menu-item span{opacity:0;width:0}.menu-item .tooltip{position:absolute;left:70px;background:var(--primary-color);color:var(--white-color);padding:8px 12px;border-radius:6px;font-size:14px;white-space:nowrap;opacity:0;visibility:hidden;transition:all .3s ease;z-index:1002}.sidebar.collapsed .menu-item:hover .tooltip{opacity:1;visibility:visible}.main-content{margin-left:280px;transition:margin-left .3s ease;min-height:100vh}.sidebar.collapsed+.main-content{margin-left:70px}.top-bar{background:var(--white-color);padding:20px 30px;box-shadow:var(--shadow);display:flex;justify-content:space-between;align-items:center;position:sticky;top:0;z-index:100}.page-title{font-size:24px;font-weight:600;color:var(--primary-color)}.user-info{display:flex;align-items:center;gap:15px}.user-avatar{width:40px;height:40px;background:var(--accent-color);border-radius:50%;display:flex;align-items:center;justify-content:center;color:var(--primary-color);font-weight:600}.user-details{display:flex;flex-direction:column}.user-name{font-weight:600;color:var(--primary-color);font-size:14px}.user-role{font-size:12px;color:var(--text-color)}.logout-btn{background:var(--danger-color);color:var(--white-color);border:none;padding:8px 16px;border-radius:6px;cursor:pointer;font-size:14px;transition:all .3s ease;text-decoration:none}.logout-btn:hover{background:#c82333;transform:translateY(-1px)}.content-area{padding:30px}.content-card{background:var(--white-color);border-radius:12px;box-shadow:var(--shadow);padding:30px;margin-bottom:30px}.card-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:25px;padding-bottom:15px;border-bottom:1px solid var(--border-color)}.card-title{font-size:20px;font-weight:600;color:var(--primary-color)}.btn{padding:10px 20px;border:none;border-radius:6px;cursor:pointer;font-size:14px;font-weight:500;transition:all .3s ease;text-decoration:none;display:inline-flex;align-items:center;gap:8px}.btn-primary{background:var(--accent-color);color:var(--primary-color)}.btn-primary:hover{background:#f4c430;transform:translateY(-1px)}.btn-secondary{background:#6c757d;color:var(--white-color)}.btn-secondary:hover{background:#5a6268;transform:translateY(-1px)}.form-group{margin-bottom:20px}.form-label{display:block;font-weight:600;color:var(--primary-color);margin-bottom:8px;font-size:14px}.form-input{width:100%;padding:12px 15px;border:2px solid var(--border-color);border-radius:8px;font-size:14px;font-family:'Onest',sans-serif;transition:border-color .3s ease}.form-input:focus{outline:none;border-color:var(--accent-color)}.form-row{display:grid;grid-template-columns:1fr 1fr;gap:20px}.image-preview{width:100%;max-width:400px;height:200px;border:2px dashed var(--border-color);border-radius:8px;display:flex;align-items:center;justify-content:center;background:#f8f9fa;margin-top:10px;overflow:hidden}.image-preview img{max-width:100%;max-height:100%;object-fit:cover}.current-image{margin-top:10px;font-size:12px;color:var(--text-color)}.form-actions{display:flex;gap:15px;margin-top:30px;padding-top:20px;border-top:1px solid var(--border-color)}.rating-input{display:flex;gap:5px;margin-top:10px;flex-direction:row-reverse;justify-content:flex-end}.rating-input input[type="radio"]{display:none}.rating-input label{font-size:24px;color:#ddd;cursor:pointer;transition:color .3s ease}.rating-input input:checked~label,.rating-input label:hover,.rating-input label:hover~label{color:var(--accent-color)}@media (max-width:768px){.sidebar{transform:translateX(-100%)}.main-content{margin-left:0}.form-row{grid-template-columns:1fr}.user-details{display:none}}</style>
</head>
<body>
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header"><div class="logo"><i class="fas fa-tooth"></i></div><h2 class="sidebar-title">Esthetix Admin</h2></div>
        <button class="sidebar-toggle" onclick="toggleSidebar()"><i class="fas fa-chevron-left"></i></button>
        <nav class="sidebar-menu">
            <a href="dashboard.php?page=services" class="menu-item"><i class="fas fa-concierge-bell"></i><span>Services</span><div class="tooltip">Services</div></a>
            <a href="team.php" class="menu-item"><i class="fas fa-users"></i><span>Team</span><div class="tooltip">Team</div></a>
            <a href="sliders.php" class="menu-item"><i class="fas fa-images"></i><span>Sliders</span><div class="tooltip">Sliders</div></a>
            <a href="gallery.php" class="menu-item"><i class="fas fa-photo-video"></i><span>Gallery</span><div class="tooltip">Gallery</div></a>
            <a href="careers.php" class="menu-item"><i class="fas fa-briefcase"></i><span>Careers</span><div class="tooltip">Careers</div></a>
            <a href="testimonials.php" class="menu-item active"><i class="fas fa-quote-left"></i><span>Testimonials</span><div class="tooltip">Testimonials</div></a>
        </nav>
    </div>
    <div class="main-content">
        <div class="top-bar">
            <h1 class="page-title">Edit Testimonial</h1>
            <div class="user-info">
                <div class="user-avatar"><?php echo strtoupper(substr($_SESSION['admin_username'],0,1));?></div>
                <div class="user-details"><div class="user-name"><?php echo htmlspecialchars($_SESSION['admin_username']);?></div><div class="user-role">Administrator</div></div>
                <a href="?logout=1" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
        <div class="content-area">
            <div class="content-card">
                <div class="card-header">
                    <h2 class="card-title">Testimonial Details</h2>
                    <a href="testimonials.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back to Testimonials</a>
                </div>
                <form method="POST" enctype="multipart/form-data">
                    <?php if (!empty($error_message)): ?>
                        <div style="background:#f8d7da;color:#721c24;padding:15px;border-radius:8px;margin-bottom:20px;border:1px solid #f5c6cb">
                            <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error_message); ?>
                        </div>
                    <?php endif; ?>
                    <div class="form-row">
                        <div class="form-group"><label class="form-label">Patient Name <span style="color:red">*</span></label><input type="text" class="form-input" name="patient_name" value="<?php echo htmlspecialchars($testimonial['patient_name']);?>" required></div>
                        <div class="form-group"><label class="form-label">Patient Age <span style="color:red">*</span></label><input type="number" class="form-input" name="patient_age" min="1" max="120" value="<?php echo $testimonial['patient_age'];?>" required></div>
                    </div>
                    <div class="form-row">
                        <div class="form-group"><label class="form-label">Treatment <span style="color:red">*</span></label><select class="form-input" name="treatment" required><option value="">Select Treatment</option><?php foreach($treatments as$t):?><option value="<?php echo htmlspecialchars($t);?>"<?php echo$testimonial['treatment']===$t?' selected':'';?>><?php echo htmlspecialchars($t);?></option><?php endforeach;?></select></div>
                        <div class="form-group"><label class="form-label">Rating <span style="color:red">*</span></label><div class="rating-input"><?php for($i=5;$i>=1;$i--):?><input type="radio" name="rating" value="<?php echo$i;?>" id="star<?php echo$i;?>"<?php echo$testimonial['rating']===$i?' checked':'';?>><label for="star<?php echo$i;?>">★</label><?php endfor;?></div></div>
                    </div>
                    <div class="form-group"><label class="form-label">Testimonial Text</label><textarea id="testimonial" name="testimonial_text" class="form-input"><?php echo htmlspecialchars($testimonial['testimonial_text']);?></textarea></div>
                    <div class="form-row">
                        <div class="form-group"><label class="form-label">Patient Photo</label><input type="file" class="form-input" name="image" accept="image/*" onchange="previewImage(this)"><?php if(!empty($testimonial['image'])):?><div class="current-image">Current: <?php echo basename($testimonial['image']);?></div><?php endif;?></div>
                        <div class="form-group"><label class="form-label">Status <span style="color:red">*</span></label><select class="form-input" name="status" required><option value="active"<?php echo$testimonial['status']==='active'?' selected':'';?>>Active</option><option value="inactive"<?php echo$testimonial['status']==='inactive'?' selected':'';?>>Inactive</option></select></div>
                    </div>
                    <?php if(!empty($testimonial['image'])):?><div class="image-preview" id="imagePreview"><img src="<?php echo htmlspecialchars('../'.$testimonial['image']);?>" alt="Current" onerror="this.src='../images/author-1.jpg'"></div><?php else:?><div class="image-preview" id="imagePreview"><div style="text-align:center;color:#999"><i class="fas fa-image" style="font-size:48px"></i><p>No image</p></div></div><?php endif;?>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update Testimonial</button>
                        <a href="testimonials.php" class="btn btn-secondary"><i class="fas fa-times"></i> Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script>
        tinymce.init({selector:'#testimonial',height:300,menubar:false,plugins:['advlist','autolink','lists','link','image','charmap','preview','anchor','searchreplace','visualblocks','code','fullscreen','insertdatetime','media','table','code','help','wordcount'],toolbar:'undo redo | blocks | bold italic forecolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | removeformat | help',content_style:'body { font-family: Onest, sans-serif; font-size: 14px }'});
        function toggleSidebar(){const sidebar=document.getElementById('sidebar');sidebar.classList.toggle('collapsed');localStorage.setItem('sidebarCollapsed',sidebar.classList.contains('collapsed'))}
        document.addEventListener('DOMContentLoaded',function(){const isCollapsed=localStorage.getItem('sidebarCollapsed')==='true';if(isCollapsed){document.getElementById('sidebar').classList.add('collapsed')}});
        function previewImage(input){const preview=document.getElementById('imagePreview');const file=input.files[0];if(file){const reader=new FileReader();reader.onload=function(e){preview.innerHTML=`<img src="${e.target.result}" alt="Preview">`};reader.readAsDataURL(file)}}
    </script>
</body>
</html>
