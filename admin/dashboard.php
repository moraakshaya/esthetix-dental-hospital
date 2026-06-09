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

// Fetch dashboard statistics
try {
    // Count services
    $services_count = fetchRow("SELECT COUNT(*) as count FROM services")['count'] ?? 0;
    $services_active = fetchRow("SELECT COUNT(*) as count FROM services WHERE status = 'active'")['count'] ?? 0;
    
    // Count team members
    $team_count = fetchRow("SELECT COUNT(*) as count FROM team")['count'] ?? 0;
    $team_active = fetchRow("SELECT COUNT(*) as count FROM team WHERE status = 'active'")['count'] ?? 0;
    
    // Count gallery items
    $gallery_count = fetchRow("SELECT COUNT(*) as count FROM gallery")['count'] ?? 0;
    $gallery_active = fetchRow("SELECT COUNT(*) as count FROM gallery WHERE status = 'active'")['count'] ?? 0;
    
    // Count testimonials
    $testimonials_count = fetchRow("SELECT COUNT(*) as count FROM testimonials")['count'] ?? 0;
    $testimonials_active = fetchRow("SELECT COUNT(*) as count FROM testimonials WHERE status = 'active'")['count'] ?? 0;
    
    // Count sliders
    $sliders_count = fetchRow("SELECT COUNT(*) as count FROM sliders")['count'] ?? 0;
    $sliders_active = fetchRow("SELECT COUNT(*) as count FROM sliders WHERE status = 'active'")['count'] ?? 0;
    
    // Count careers
    $careers_count = fetchRow("SELECT COUNT(*) as count FROM careers")['count'] ?? 0;
    $careers_active = fetchRow("SELECT COUNT(*) as count FROM careers WHERE status = 'active'")['count'] ?? 0;
    
    // Fetch recent items for quick overview
    $recent_services = fetchAll("SELECT services_id as id, service_name, short_desc, status, created_at FROM services ORDER BY created_at DESC LIMIT 5");
    $recent_testimonials = fetchAll("SELECT testimonial_id as id, patient_name, rating, status, created_at FROM testimonials ORDER BY created_at DESC LIMIT 5");
    
} catch (Exception $e) {
    // Set defaults if database error
    $services_count = $team_count = $gallery_count = $testimonials_count = $sliders_count = $careers_count = 0;
    $services_active = $team_active = $gallery_active = $testimonials_active = $sliders_active = $careers_active = 0;
    $recent_services = $recent_testimonials = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Esthetix Dental</title>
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

        /* Sidebar Styles */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: 280px;
            background: var(--sidebar-bg);
            transition: all 0.3s ease;
            z-index: 1000;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
        }

        .sidebar.collapsed {
            width: 70px;
        }

        .sidebar-header {
            padding: 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .sidebar.collapsed .sidebar-header {
            justify-content: center;
            padding: 20px 10px;
        }

        .logo {
            width: 40px;
            height: 40px;
            background: var(--accent-color);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .logo i {
            font-size: 20px;
            color: var(--primary-color);
        }

        .sidebar-title {
            color: var(--white-color);
            font-size: 18px;
            font-weight: 600;
            white-space: nowrap;
            transition: opacity 0.3s ease;
        }

        .sidebar.collapsed .sidebar-title {
            opacity: 0;
            width: 0;
        }

        .sidebar-toggle {
            position: absolute;
            top: 20px;
            right: -15px;
            width: 30px;
            height: 30px;
            background: var(--accent-color);
            border: none;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            z-index: 1001;
        }

        .sidebar-toggle:hover {
            transform: scale(1.1);
        }

        .sidebar-toggle i {
            color: var(--primary-color);
            font-size: 14px;
            transition: transform 0.3s ease;
        }

        .sidebar.collapsed .sidebar-toggle i {
            transform: rotate(180deg);
        }

        .sidebar-menu {
            padding: 20px 0;
        }

        .menu-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px 20px;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
            position: relative;
        }

        .sidebar.collapsed .menu-item {
            padding: 15px 10px;
            justify-content: center;
        }

        .menu-item:hover {
            background: var(--sidebar-hover);
            color: var(--white-color);
            border-left-color: var(--accent-color);
        }

        .menu-item.active {
            background: var(--sidebar-hover);
            color: var(--accent-color);
            border-left-color: var(--accent-color);
        }

        .menu-item i {
            font-size: 18px;
            width: 20px;
            text-align: center;
            flex-shrink: 0;
        }

        .menu-item span {
            white-space: nowrap;
            transition: opacity 0.3s ease;
        }

        .sidebar.collapsed .menu-item span {
            opacity: 0;
            width: 0;
        }

        .menu-item .tooltip {
            position: absolute;
            left: 70px;
            background: var(--primary-color);
            color: var(--white-color);
            padding: 8px 12px;
            border-radius: 6px;
            font-size: 14px;
            white-space: nowrap;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            z-index: 1002;
        }

        .sidebar.collapsed .menu-item:hover .tooltip {
            opacity: 1;
            visibility: visible;
        }

        /* Main Content */
        .main-content {
            margin-left: 280px;
            transition: margin-left 0.3s ease;
            min-height: 100vh;
        }

        .sidebar.collapsed + .main-content {
            margin-left: 70px;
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

        /* Services Table */
        .services-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .services-table th,
        .services-table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
        }

        .services-table th {
            background: #f8f9fa;
            font-weight: 600;
            color: var(--primary-color);
        }

        .services-table tr:hover {
            background: #f8f9fa;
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

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: var(--white-color);
            padding: 25px;
            border-radius: 12px;
            box-shadow: var(--shadow);
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .stat-icon.services {
            background: rgba(253, 219, 83, 0.1);
            color: var(--accent-color);
        }

        .stat-icon.team {
            background: rgba(23, 162, 184, 0.1);
            color: var(--info-color);
        }

        .stat-icon.gallery {
            background: rgba(40, 167, 69, 0.1);
            color: var(--success-color);
        }

        .stat-icon.testimonials {
            background: rgba(255, 193, 7, 0.1);
            color: var(--warning-color);
        }

        .stat-content h3 {
            font-size: 28px;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 5px;
        }

        .stat-content p {
            color: var(--text-color);
            font-size: 14px;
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

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .user-details {
                display: none;
            }
        }

        /* Loading Animation */
        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 2px solid transparent;
            border-top: 2px solid var(--accent-color);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--text-color);
        }

        .empty-state i {
            font-size: 64px;
            color: var(--border-color);
            margin-bottom: 20px;
        }

        .empty-state h3 {
            font-size: 20px;
            margin-bottom: 10px;
            color: var(--primary-color);
        }

        .empty-state p {
            font-size: 14px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="logo">
                <i class="fas fa-tooth"></i>
            </div>
            <h2 class="sidebar-title">Esthetix Admin</h2>
        </div>
        
        <button class="sidebar-toggle" onclick="toggleSidebar()">
            <i class="fas fa-chevron-left"></i>
        </button>

        <nav class="sidebar-menu">
            <a href="dashboard.php" class="menu-item active">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
                <div class="tooltip">Dashboard</div>
            </a>
            <a href="services.php" class="menu-item">
                <i class="fas fa-concierge-bell"></i>
                <span>Services</span>
                <div class="tooltip">Services</div>
            </a>
            <a href="team.php" class="menu-item">
                <i class="fas fa-users"></i>
                <span>Team</span>
                <div class="tooltip">Team</div>
            </a>
            <a href="sliders.php" class="menu-item">
                <i class="fas fa-images"></i>
                <span>Sliders</span>
                <div class="tooltip">Sliders</div>
            </a>
            <a href="gallery.php" class="menu-item">
                <i class="fas fa-photo-video"></i>
                <span>Gallery</span>
                <div class="tooltip">Gallery</div>
            </a>
            <a href="careers.php" class="menu-item">
                <i class="fas fa-briefcase"></i>
                <span>Careers</span>
                <div class="tooltip">Careers</div>
            </a>
            <a href="testimonials.php" class="menu-item">
                <i class="fas fa-quote-left"></i>
                <span>Testimonials</span>
                <div class="tooltip">Testimonials</div>
            </a>
            <a href="blog.php" class="menu-item <?php echo ($current_page === 'blog.php' || $current_page === 'blog-add.php' || $current_page === 'blog-edit.php') ? 'active' : ''; ?>">
            <i class="fas fa-blog"></i>
            <span>Blog</span>
            <div class="tooltip">Blog</div>
        </a>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Bar -->
        <div class="top-bar">
            <h1 class="page-title">Admin Dashboard</h1>
            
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
            <!-- Dashboard Statistics -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon services">
                        <i class="fas fa-concierge-bell"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo $services_count; ?></h3>
                        <p>Total Services</p>
                        <small style="color: var(--success-color); font-size: 12px;"><?php echo $services_active; ?> Active</small>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon team">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo $team_count; ?></h3>
                        <p>Team Members</p>
                        <small style="color: var(--success-color); font-size: 12px;"><?php echo $team_active; ?> Active</small>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon gallery">
                        <i class="fas fa-photo-video"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo $gallery_count; ?></h3>
                        <p>Gallery Items</p>
                        <small style="color: var(--success-color); font-size: 12px;"><?php echo $gallery_active; ?> Active</small>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon testimonials">
                        <i class="fas fa-quote-left"></i>
                        </div>
                    <div class="stat-content">
                        <h3><?php echo $testimonials_count; ?></h3>
                        <p>Testimonials</p>
                        <small style="color: var(--success-color); font-size: 12px;"><?php echo $testimonials_active; ?> Active</small>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                        <i class="fas fa-images"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo $sliders_count; ?></h3>
                        <p>Hero Sliders</p>
                        <small style="color: var(--success-color); font-size: 12px;"><?php echo $sliders_active; ?> Active</small>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                        <i class="fas fa-briefcase"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo $careers_count; ?></h3>
                        <p>Career Posts</p>
                        <small style="color: var(--success-color); font-size: 12px;"><?php echo $careers_active; ?> Active</small>
                    </div>
                </div>
            </div>

            <!-- Recent Services -->
            <div class="content-card">
                <div class="card-header">
                    <h2 class="card-title">Recent Services</h2>
                    <a href="services.php" class="btn btn-primary">
                        <i class="fas fa-concierge-bell"></i>
                        View All Services
                    </a>
                </div>
                
                <?php if (empty($recent_services)): ?>
                    <div style="text-align:center;padding:40px;color:var(--text-color)">
                        <i class="fas fa-concierge-bell" style="font-size:64px;color:#ddd;margin-bottom:20px"></i>
                        <p>No services found. <a href="services-add.php">Add your first service</a></p>
                    </div>
                <?php else: ?>
                <table class="services-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Service Name</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent_services as $service): ?>
                        <tr>
                            <td><?php echo $service['id']; ?></td>
                            <td><strong><?php echo htmlspecialchars($service['service_name']); ?></strong></td>
                            <td><?php echo htmlspecialchars(substr($service['short_desc'] ?? '', 0, 50)); ?><?php echo strlen($service['short_desc'] ?? '') > 50 ? '...' : ''; ?></td>
                            <td><span class="status-badge status-<?php echo $service['status']; ?>"><?php echo ucfirst($service['status']); ?></span></td>
                            <td><?php echo date('M d, Y', strtotime($service['created_at'])); ?></td>
                            <td>
                                <a href="services-edit.php?id=<?php echo $service['id']; ?>" class="btn btn-warning" style="padding: 5px 10px; font-size: 12px;">
                                    <i class="fas fa-edit"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php endif; ?>
            </div>

            <!-- Recent Testimonials -->
            <div class="content-card">
                <div class="card-header">
                    <h2 class="card-title">Recent Testimonials</h2>
                    <a href="testimonials.php" class="btn btn-primary">
                        <i class="fas fa-quote-left"></i>
                        View All Testimonials
                    </a>
                </div>
                
                <?php if (empty($recent_testimonials)): ?>
                    <div style="text-align:center;padding:40px;color:var(--text-color)">
                        <i class="fas fa-quote-left" style="font-size:64px;color:#ddd;margin-bottom:20px"></i>
                        <p>No testimonials found. <a href="testimonials-add.php">Add your first testimonial</a></p>
                    </div>
                <?php else: ?>
                <table class="services-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Patient Name</th>
                            <th>Rating</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent_testimonials as $testimonial): ?>
                        <tr>
                            <td><?php echo $testimonial['id']; ?></td>
                            <td><strong><?php echo htmlspecialchars($testimonial['patient_name']); ?></strong></td>
                            <td>
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <span style="color: <?php echo $i <= $testimonial['rating'] ? 'var(--accent-color)' : '#ddd'; ?>;">★</span>
                                <?php endfor; ?>
                            </td>
                            <td><span class="status-badge status-<?php echo $testimonial['status']; ?>"><?php echo ucfirst($testimonial['status']); ?></span></td>
                            <td><?php echo date('M d, Y', strtotime($testimonial['created_at'])); ?></td>
                            <td>
                                <a href="testimonials-edit.php?id=<?php echo $testimonial['id']; ?>" class="btn btn-warning" style="padding: 5px 10px; font-size: 12px;">
                                    <i class="fas fa-edit"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php endif; ?>
            </div>

            <!-- Quick Links -->
            <div class="content-card">
                <div class="card-header">
                    <h2 class="card-title">Quick Actions</h2>
                </div>
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:20px;margin-top:20px">
                    <a href="services-add.php" class="btn btn-primary" style="justify-content:center;padding:20px">
                        <i class="fas fa-plus"></i> Add Service
                    </a>
                    <a href="team-add.php" class="btn btn-primary" style="justify-content:center;padding:20px">
                        <i class="fas fa-user-plus"></i> Add Team Member
                    </a>
                    <a href="slider-add.php" class="btn btn-primary" style="justify-content:center;padding:20px">
                        <i class="fas fa-image"></i> Add Slider
                    </a>
                    <a href="gallery-add.php" class="btn btn-primary" style="justify-content:center;padding:20px">
                        <i class="fas fa-photo-video"></i> Add Gallery Item
                    </a>
                    <a href="careers-add.php" class="btn btn-primary" style="justify-content:center;padding:20px">
                        <i class="fas fa-briefcase"></i> Add Career Post
                    </a>
                    <a href="testimonials-add.php" class="btn btn-primary" style="justify-content:center;padding:20px">
                        <i class="fas fa-comment"></i> Add Testimonial
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Sidebar toggle functionality
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('collapsed');
            
            // Save state to localStorage
            const isCollapsed = sidebar.classList.contains('collapsed');
            localStorage.setItem('sidebarCollapsed', isCollapsed);
        }

        // Load sidebar state on page load
        document.addEventListener('DOMContentLoaded', function() {
            const isCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
            if (isCollapsed) {
                document.getElementById('sidebar').classList.add('collapsed');
            }
        });

        // Mobile sidebar toggle
        function toggleMobileSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('mobile-open');
        }

        // Close mobile sidebar when clicking outside
        document.addEventListener('click', function(e) {
            const sidebar = document.getElementById('sidebar');
            const isMobile = window.innerWidth <= 768;
            
            if (isMobile && !sidebar.contains(e.target) && !e.target.classList.contains('mobile-toggle')) {
                sidebar.classList.remove('mobile-open');
            }
        });

        // Handle window resize
        window.addEventListener('resize', function() {
            const sidebar = document.getElementById('sidebar');
            if (window.innerWidth > 768) {
                sidebar.classList.remove('mobile-open');
            }
        });

        // Add loading states to buttons
        document.querySelectorAll('.btn').forEach(button => {
            button.addEventListener('click', function(e) {
                if (this.classList.contains('btn-primary') && this.textContent.includes('Add')) {
                    e.preventDefault();
                    const originalText = this.innerHTML;
                    this.innerHTML = '<span class="loading"></span> Loading...';
                    this.disabled = true;
                    
                    setTimeout(() => {
                        this.innerHTML = originalText;
                        this.disabled = false;
                    }, 2000);
                }
            });
        });

        // Table row hover effects
        document.querySelectorAll('.services-table tbody tr').forEach(row => {
            row.addEventListener('mouseenter', function() {
                this.style.transform = 'translateX(5px)';
                this.style.transition = 'transform 0.2s ease';
            });
            
            row.addEventListener('mouseleave', function() {
                this.style.transform = 'translateX(0)';
            });
        });

        // Confirmation for delete actions
        document.querySelectorAll('.btn-danger').forEach(button => {
            button.addEventListener('click', function(e) {
                if (!confirm('Are you sure you want to delete this item?')) {
                    e.preventDefault();
                }
            });
        });
    </script>
</body>
</html>
