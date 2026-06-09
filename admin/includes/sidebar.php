<?php
/**
 * Reusable Admin Sidebar Component
 * 
 * This file contains the sidebar HTML and styles that can be included
 * in all admin pages for consistent navigation.
 */

// Get current page name for active state
$current_page = basename($_SERVER['PHP_SELF']);
?>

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
        <a href="dashboard" class="menu-item <?php echo ($current_page === 'dashboard.php') ? 'active' : ''; ?>">
            <i class="fas fa-home"></i>
            <span>Dashboard</span>
            <div class="tooltip">Dashboard</div>
        </a>
        <a href="services" class="menu-item <?php echo ($current_page === 'services.php') ? 'active' : ''; ?>">
            <i class="fas fa-concierge-bell"></i>
            <span>Services</span>
            <div class="tooltip">Services</div>
        </a>
        <a href="team" class="menu-item <?php echo ($current_page === 'team.php') ? 'active' : ''; ?>">
            <i class="fas fa-users"></i>
            <span>Team</span>
            <div class="tooltip">Team</div>
        </a>
        <a href="sliders" class="menu-item <?php echo ($current_page === 'sliders.php') ? 'active' : ''; ?>">
            <i class="fas fa-images"></i>
            <span>Sliders</span>
            <div class="tooltip">Sliders</div>
        </a>
        <a href="gallery" class="menu-item <?php echo ($current_page === 'gallery.php') ? 'active' : ''; ?>">
            <i class="fas fa-photo-video"></i>
            <span>Gallery</span>
            <div class="tooltip">Gallery</div>
        </a>
        <a href="careers" class="menu-item <?php echo ($current_page === 'careers.php') ? 'active' : ''; ?>">
            <i class="fas fa-briefcase"></i>
            <span>Careers</span>
            <div class="tooltip">Careers</div>
        </a>
        <a href="testimonials" class="menu-item <?php echo ($current_page === 'testimonials.php') ? 'active' : ''; ?>">
            <i class="fas fa-quote-left"></i>
            <span>Testimonials</span>
            <div class="tooltip">Testimonials</div>
        </a>
        <a href="blog" class="menu-item <?php echo ($current_page === 'blog.php' || $current_page === 'blog-add.php' || $current_page === 'blog-edit.php') ? 'active' : ''; ?>">
            <i class="fas fa-blog"></i>
            <span>Blog</span>
            <div class="tooltip">Blog</div>
        </a>
    </nav>
</div>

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
    }
</style>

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
</script>
