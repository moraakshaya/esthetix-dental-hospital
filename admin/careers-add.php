<?php
session_start();
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';
requireAdminLogin();

$error_message = '';
$success_message = '';

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: login.php?logout=1');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $department = trim($_POST['department'] ?? 'General');
    $job_type = trim($_POST['job_type'] ?? 'Full-time');
    $location = trim($_POST['location'] ?? '');
    $experience = trim($_POST['experience'] ?? '');
    $salary = trim($_POST['salary'] ?? '');
    $description = $_POST['description'] ?? '';
    $status = $_POST['status'] ?? 'active';
    
    // Build short_desc from location and experience
    $short_desc = '';
    if (!empty($location)) {
        $short_desc .= 'Location: ' . $location;
    }
    if (!empty($experience)) {
        if (!empty($short_desc)) $short_desc .= ' | ';
        $short_desc .= 'Experience: ' . $experience;
    }
    
    // Validation
    if (empty($title) || empty($location)) {
        $error_message = 'Please fill in all required fields.';
    } else {
        // Insert into database
        try {
            $sql = "INSERT INTO careers (title, department, job_type, short_desc, location, experience, salary, description, status) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = executeQuery($sql, [
                $title,
                $department,
                $job_type,
                $short_desc,
                $location,
                $experience,
                $salary,
                $description,
                $status
            ]);
            
            if ($stmt) {
                $_SESSION['success_message'] = 'Job posting added successfully!';
                header('Location: careers.php');
                exit();
            } else {
                $error_message = 'Failed to add job posting. Please try again.';
            }
        } catch (Exception $e) {
            $error_message = 'Database error: ' . $e->getMessage();
        }
    }
}

$departments = ['Clinical', 'Administrative', 'Management', 'Support'];
$job_types = ['Full-time', 'Part-time', 'Contract', 'Internship'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Job Posting - Esthetix Dental</title>
    <link rel="shortcut icon" type="image/x-icon" href="../images/fav.png">
    <link href="https://fonts.googleapis.com/css2?family=Onest:wght@100..900&display=swap" rel="stylesheet">
    <link href="../css/all.css" rel="stylesheet">
        <script src="https://cdn.tiny.cloud/1/nsk204iwk4aj4rhj539u5vwgpcnhntwnsez546ndzplfmo4w/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>

    <style>
        :root {
            --primary-color: #3a3737;
            --accent-color: #fddb53;
            --white-color: #fff;
            --text-color: #527282;
            --sidebar-bg: #2a2727;
            --sidebar-hover: #3a3737;
            --border-color: #e0e0e0;
            --danger-color: #dc3545;
            --shadow: 0 2px 10px rgba(0, 0, 0, .1);
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Onest', sans-serif; background: #f8f9fa; color: var(--text-color); }
        .sidebar { position: fixed; top: 0; left: 0; height: 100vh; width: 280px; background: var(--sidebar-bg); transition: all .3s ease; z-index: 1000; box-shadow: 2px 0 10px rgba(0, 0, 0, .1); }
        .sidebar.collapsed { width: 70px; }
        .sidebar-header { padding: 20px; border-bottom: 1px solid rgba(255, 255, 255, .1); display: flex; align-items: center; gap: 15px; }
        .sidebar.collapsed .sidebar-header { justify-content: center; padding: 20px 10px; }
        .logo { width: 40px; height: 40px; background: var(--accent-color); border-radius: 10px; display: flex; align-items: center; justify-content: center; }
        .logo i { font-size: 20px; color: var(--primary-color); }
        .sidebar-title { color: var(--white-color); font-size: 18px; font-weight: 600; white-space: nowrap; transition: opacity .3s ease; }
        .sidebar.collapsed .sidebar-title { opacity: 0; width: 0; }
        .sidebar-toggle { position: absolute; top: 20px; right: -15px; width: 30px; height: 30px; background: var(--accent-color); border: none; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all .3s ease; z-index: 1001; }
        .sidebar-toggle:hover { transform: scale(1.1); }
        .sidebar-toggle i { color: var(--primary-color); font-size: 14px; transition: transform .3s ease; }
        .sidebar.collapsed .sidebar-toggle i { transform: rotate(180deg); }
        .sidebar-menu { padding: 20px 0; }
        .menu-item { display: flex; align-items: center; gap: 15px; padding: 15px 20px; color: rgba(255, 255, 255, .8); text-decoration: none; transition: all .3s ease; border-left: 3px solid transparent; position: relative; }
        .sidebar.collapsed .menu-item { padding: 15px 10px; justify-content: center; }
        .menu-item:hover { background: var(--sidebar-hover); color: var(--white-color); border-left-color: var(--accent-color); }
        .menu-item.active { background: var(--sidebar-hover); color: var(--accent-color); border-left-color: var(--accent-color); }
        .menu-item i { font-size: 18px; width: 20px; text-align: center; }
        .menu-item span { white-space: nowrap; transition: opacity .3s ease; }
        .sidebar.collapsed .menu-item span { opacity: 0; width: 0; }
        .menu-item .tooltip { position: absolute; left: 70px; background: var(--primary-color); color: var(--white-color); padding: 8px 12px; border-radius: 6px; font-size: 14px; white-space: nowrap; opacity: 0; visibility: hidden; transition: all .3s ease; z-index: 1002; }
        .sidebar.collapsed .menu-item:hover .tooltip { opacity: 1; visibility: visible; }
        .main-content { margin-left: 280px; transition: margin-left .3s ease; min-height: 100vh; }
        .sidebar.collapsed + .main-content { margin-left: 70px; }
        .top-bar { background: var(--white-color); padding: 20px 30px; box-shadow: var(--shadow); display: flex; justify-content: space-between; align-items: center; position: sticky; top: 0; z-index: 100; }
        .page-title { font-size: 24px; font-weight: 600; color: var(--primary-color); }
        .user-info { display: flex; align-items: center; gap: 15px; }
        .user-avatar { width: 40px; height: 40px; background: var(--accent-color); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--primary-color); font-weight: 600; }
        .user-details { display: flex; flex-direction: column; }
        .user-name { font-weight: 600; color: var(--primary-color); font-size: 14px; }
        .user-role { font-size: 12px; color: var(--text-color); }
        .logout-btn { background: var(--danger-color); color: var(--white-color); border: none; padding: 8px 16px; border-radius: 6px; cursor: pointer; font-size: 14px; transition: all .3s ease; text-decoration: none; }
        .logout-btn:hover { background: #c82333; transform: translateY(-1px); }
        .content-area { padding: 30px; }
        .content-card { background: var(--white-color); border-radius: 12px; box-shadow: var(--shadow); padding: 30px; margin-bottom: 30px; }
        .card-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; padding-bottom: 15px; border-bottom: 1px solid var(--border-color); }
        .card-title { font-size: 20px; font-weight: 600; color: var(--primary-color); }
        .btn { padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; font-size: 14px; font-weight: 500; transition: all .3s ease; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; }
        .btn-primary { background: var(--accent-color); color: var(--primary-color); }
        .btn-primary:hover { background: #f4c430; transform: translateY(-1px); }
        .btn-secondary { background: #6c757d; color: var(--white-color); }
        .btn-secondary:hover { background: #5a6268; transform: translateY(-1px); }
        .form-group { margin-bottom: 20px; }
        .form-label { display: block; font-weight: 600; color: var(--primary-color); margin-bottom: 8px; font-size: 14px; }
        .form-input { width: 100%; padding: 12px 15px; border: 2px solid var(--border-color); border-radius: 8px; font-size: 14px; font-family: 'Onest', sans-serif; transition: border-color .3s ease; }
        .form-input:focus { outline: none; border-color: var(--accent-color); }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .form-actions { display: flex; gap: 15px; margin-top: 30px; padding-top: 20px; border-top: 1px solid var(--border-color); }
        @media (max-width: 768px) { .sidebar { transform: translateX(-100%); } .main-content { margin-left: 0; } .form-row { grid-template-columns: 1fr; } .user-details { display: none; } }
    </style>
</head>
<body>
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="logo"><i class="fas fa-tooth"></i></div>
            <h2 class="sidebar-title">Esthetix Admin</h2>
        </div>
        <button class="sidebar-toggle" onclick="toggleSidebar()"><i class="fas fa-chevron-left"></i></button>
        <nav class="sidebar-menu">
            <a href="dashboard.php?page=services" class="menu-item"><i class="fas fa-concierge-bell"></i><span>Services</span><div class="tooltip">Services</div></a>
            <a href="team.php" class="menu-item"><i class="fas fa-users"></i><span>Team</span><div class="tooltip">Team</div></a>
            <a href="sliders.php" class="menu-item"><i class="fas fa-images"></i><span>Sliders</span><div class="tooltip">Sliders</div></a>
            <a href="gallery.php" class="menu-item"><i class="fas fa-photo-video"></i><span>Gallery</span><div class="tooltip">Gallery</div></a>
            <a href="careers.php" class="menu-item active"><i class="fas fa-briefcase"></i><span>Careers</span><div class="tooltip">Careers</div></a>
            <a href="testimonials.php" class="menu-item"><i class="fas fa-quote-left"></i><span>Testimonials</span><div class="tooltip">Testimonials</div></a>
        </nav>
    </div>
    <div class="main-content">
        <div class="top-bar">
            <h1 class="page-title">Add Job Posting</h1>
            <div class="user-info">
                <div class="user-avatar"><?php echo strtoupper(substr($_SESSION['admin_username'], 0, 1)); ?></div>
                <div class="user-details">
                    <div class="user-name"><?php echo htmlspecialchars($_SESSION['admin_username']); ?></div>
                    <div class="user-role">Administrator</div>
                </div>
                <a href="?logout=1" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
        <div class="content-area">
            <div class="content-card">
                <div class="card-header">
                    <h2 class="card-title">Job Details</h2>
                    <a href="careers.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back to Careers</a>
                </div>
                <form method="POST" enctype="multipart/form-data">
                    <?php if (!empty($error_message)): ?>
                        <div style="background:#f8d7da;color:#721c24;padding:15px;border-radius:8px;margin-bottom:20px;border:1px solid #f5c6cb">
                            <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error_message); ?>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($success_message)): ?>
                        <div style="background:#d4edda;color:#155724;padding:15px;border-radius:8px;margin-bottom:20px;border:1px solid #c3e6cb">
                            <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success_message); ?>
                        </div>
                    <?php endif; ?>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Job Title <span style="color:red">*</span></label>
                            <input type="text" class="form-input" name="title" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Department <span style="color:red">*</span></label>
                            <select class="form-input" name="department" required>
                                <?php foreach ($departments as $dept): ?>
                                    <option value="<?php echo htmlspecialchars($dept); ?>"><?php echo htmlspecialchars($dept); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Job Type <span style="color:red">*</span></label>
                            <select class="form-input" name="job_type" required>
                                <?php foreach ($job_types as $type): ?>
                                    <option value="<?php echo htmlspecialchars($type); ?>"><?php echo htmlspecialchars($type); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Location <span style="color:red">*</span></label>
                            <input type="text" class="form-input" name="location" required placeholder="e.g., New York, NY">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Experience Required</label>
                            <input type="text" class="form-input" name="experience" placeholder="e.g., 3-5 years">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Salary Range</label>
                            <input type="text" class="form-input" name="salary" placeholder="e.g., $50,000 - $60,000">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Status <span style="color:red">*</span></label>
                        <select class="form-input" name="status" required>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Job Description</label>
                        <textarea id="description" name="description" class="form-input"></textarea>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Job</button>
                        <a href="careers.php" class="btn btn-secondary"><i class="fas fa-times"></i> Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script>
        tinymce.init({
            selector: '#description',
            height: 300,
            menubar: false,
            plugins: ['advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview', 'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen', 'insertdatetime', 'media', 'table', 'code', 'help', 'wordcount'],
            toolbar: 'undo redo | blocks | bold italic forecolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | removeformat | help',
            content_style: 'body { font-family: Onest, sans-serif; font-size: 14px }'
        });
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('collapsed');
            localStorage.setItem('sidebarCollapsed', sidebar.classList.contains('collapsed'));
        }
        document.addEventListener('DOMContentLoaded', function() {
            const isCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
            if (isCollapsed) {
                document.getElementById('sidebar').classList.add('collapsed');
            }
        });
    </script>
</body>
</html>
