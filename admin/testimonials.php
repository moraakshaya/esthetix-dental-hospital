<?php
session_start();

// Include authentication functions
require_once __DIR__ . '/../includes/auth.php';

// Check if user is logged in
requireAdminLogin();

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: login.php?logout=1');
    exit();
}

// Database connection
require_once __DIR__ . '/../config/database.php';

// Initialize messages
$success_message = isset($_SESSION['success_message']) ? $_SESSION['success_message'] : '';
$error_message = isset($_SESSION['error_message']) ? $_SESSION['error_message'] : '';
unset($_SESSION['success_message']);
unset($_SESSION['error_message']);

try {
    // Fetch all testimonials from database
    $sql = "SELECT testimonial_id as id, patient_name, patient_age, treatment, rating, 
            testimonial_text, image, status, created_at
            FROM testimonials 
            ORDER BY created_at DESC";
    $testimonials = fetchAll($sql);
    if ($testimonials === false) {
        $testimonials = [];
    }
} catch (Exception $e) {
    $error_message = 'Failed to load testimonials: ' . $e->getMessage();
    $testimonials = [];
}

$treatments = ['Teeth Whitening', 'Dental Implants', 'Orthodontics', 'Root Canal', 'Cosmetic Dentistry', 'Periodontal Treatment', 'General Dentistry'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Testimonials Management - Esthetix Dental</title>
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

        /* Testimonials Grid */
        .testimonials-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 25px;
            margin-top: 20px;
        }

        .testimonial-card {
            background: var(--white-color);
            border-radius: 12px;
            box-shadow: var(--shadow);
            padding: 25px;
            transition: all 0.3s ease;
            border: 1px solid var(--border-color);
            position: relative;
        }

        .testimonial-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }

        .testimonial-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 15px;
        }

        .patient-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--accent-color);
        }

        .patient-info h4 {
            font-size: 16px;
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: 2px;
        }

        .patient-meta {
            font-size: 12px;
            color: var(--text-color);
        }

        .rating {
            display: flex;
            gap: 2px;
            margin-bottom: 10px;
        }

        .star {
            color: var(--accent-color);
            font-size: 14px;
        }

        .star.empty {
            color: #ddd;
        }

        .treatment-badge {
            display: inline-block;
            background: var(--accent-color);
            color: var(--primary-color);
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 15px;
        }

        .testimonial-text {
            font-size: 14px;
            line-height: 1.6;
            color: var(--text-color);
            margin-bottom: 15px;
            font-style: italic;
        }

        .testimonial-date {
            font-size: 12px;
            color: var(--text-color);
            margin-bottom: 15px;
        }

        .testimonial-actions {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }

        .status-badge {
            position: absolute;
            top: 15px;
            right: 15px;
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

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 2000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(5px);
        }

        .modal-content {
            background-color: var(--white-color);
            margin: 3% auto;
            padding: 0;
            border-radius: 12px;
            width: 90%;
            max-width: 600px;
            box-shadow: var(--shadow-lg);
            animation: modalSlideIn 0.3s ease;
        }

        @keyframes modalSlideIn {
            from {
                opacity: 0;
                transform: translateY(-50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .modal-header {
            padding: 20px 30px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-title {
            font-size: 20px;
            font-weight: 600;
            color: var(--primary-color);
        }

        .close {
            color: var(--text-color);
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
            transition: color 0.3s ease;
        }

        .close:hover {
            color: var(--danger-color);
        }

        .modal-body {
            padding: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: 8px;
            font-size: 14px;
        }

        .form-input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid var(--border-color);
            border-radius: 8px;
            font-size: 14px;
            font-family: 'Onest', sans-serif;
            transition: border-color 0.3s ease;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--accent-color);
        }

        .form-textarea {
            min-height: 120px;
            resize: vertical;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .rating-input {
            display: flex;
            gap: 5px;
            margin-top: 10px;
        }

        .rating-input input[type="radio"] {
            display: none;
        }

        .rating-input label {
            font-size: 20px;
            color: #ddd;
            cursor: pointer;
            transition: color 0.3s ease;
        }

        .rating-input label:hover,
        .rating-input input:checked ~ label,
        .rating-input label:hover ~ label {
            color: var(--accent-color);
        }

        .modal-footer {
            padding: 20px 30px;
            border-top: 1px solid var(--border-color);
            display: flex;
            justify-content: flex-end;
            gap: 10px;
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

            .testimonials-grid {
                grid-template-columns: 1fr;
            }

            .user-details {
                display: none;
            }

            .modal-content {
                width: 95%;
                margin: 5% auto;
            }

            .form-row {
                grid-template-columns: 1fr;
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
            <h1 class="page-title">Testimonials Management</h1>
            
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
                    <h2 class="card-title">Patient Testimonials</h2>
                    <a href="testimonials-add.php" class="btn btn-primary">
                        <i class="fas fa-plus"></i>
                        Add New Testimonial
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
                
                <?php if (empty($testimonials)): ?>
                    <div style="text-align:center;padding:40px;color:var(--text-color)">
                        <i class="fas fa-quote-left" style="font-size:64px;color:#ddd;margin-bottom:20px"></i>
                        <p>No testimonials found. Click "Add New Testimonial" to create your first testimonial.</p>
                    </div>
                <?php else: ?>
                <div class="testimonials-grid">
                    <?php foreach ($testimonials as $testimonial): ?>
                    <div class="testimonial-card" id="testimonial-<?php echo $testimonial['id']; ?>">
                        <span class="status-badge status-<?php echo $testimonial['status']; ?>">
                            <?php echo ucfirst($testimonial['status']); ?>
                        </span>
                        
                        <div class="testimonial-header">
                            <?php if (!empty($testimonial['image'])): ?>
                                <img src="<?php echo htmlspecialchars('../' . $testimonial['image']); ?>" alt="<?php echo htmlspecialchars($testimonial['patient_name']); ?>" class="patient-avatar" onerror="this.src='../images/author-1.jpg'">
                            <?php else: ?>
                                <img src="../images/author-1.jpg" alt="<?php echo htmlspecialchars($testimonial['patient_name']); ?>" class="patient-avatar">
                            <?php endif; ?>
                            <div class="patient-info">
                                <h4><?php echo htmlspecialchars($testimonial['patient_name']); ?></h4>
                                <div class="patient-meta">Age: <?php echo htmlspecialchars($testimonial['patient_age'] ?? 'N/A'); ?></div>
                            </div>
                        </div>
                        
                        <div class="rating">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <span class="star <?php echo $i <= $testimonial['rating'] ? '' : 'empty'; ?>">★</span>
                            <?php endfor; ?>
                        </div>
                        
                        <span class="treatment-badge"><?php echo htmlspecialchars($testimonial['treatment']); ?></span>
                        
                        <p class="testimonial-text">"<?php echo htmlspecialchars($testimonial['testimonial_text']); ?>"</p>
                        
                        <div class="testimonial-date">Posted: <?php echo date('M d, Y', strtotime($testimonial['created_at'])); ?></div>
                        
                        <div class="testimonial-actions">
                            <a href="testimonials-edit.php?id=<?php echo $testimonial['id']; ?>" class="btn btn-warning" style="padding: 5px 10px; font-size: 12px;">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button class="btn btn-danger" onclick="deleteTestimonial(<?php echo $testimonial['id']; ?>)" style="padding: 5px 10px; font-size: 12px;">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Modals Removed -->
    <div id="testimonialModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="modalTitle">Add New Testimonial</h3>
                <span class="close" onclick="closeModal()">&times;</span>
            </div>
            <div class="modal-body">
                <form id="testimonialForm">
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Patient Name</label>
                            <input type="text" class="form-input" name="patient_name" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Patient Age</label>
                            <input type="number" class="form-input" name="patient_age" min="1" max="120" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Treatment Received</label>
                        <select class="form-input" name="treatment" required>
                            <option value="">Select Treatment</option>
                            <?php foreach ($treatments as $treatment): ?>
                                <option value="<?php echo $treatment; ?>"><?php echo $treatment; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Rating</label>
                        <div class="rating-input">
                            <input type="radio" name="rating" value="1" id="star1">
                            <label for="star1">★</label>
                            <input type="radio" name="rating" value="2" id="star2">
                            <label for="star2">★</label>
                            <input type="radio" name="rating" value="3" id="star3">
                            <label for="star3">★</label>
                            <input type="radio" name="rating" value="4" id="star4">
                            <label for="star4">★</label>
                            <input type="radio" name="rating" value="5" id="star5">
                            <label for="star5">★</label>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Testimonial Text</label>
                        <textarea class="form-input form-textarea" name="testimonial_text" required placeholder="Enter the patient's testimonial..."></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Patient Photo</label>
                        <input type="file" class="form-input" name="image" accept="image/*">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Status</label>
                        <select class="form-input" name="status" required>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" onclick="saveTestimonial()">
                    <i class="fas fa-save"></i>
                    Save Testimonial
                </button>
                <button type="button" class="btn" onclick="closeModal()" style="background: #6c757d; color: white;">
                    Cancel
                </button>
            </div>
        </div>
    </div>

    <script>

        // Modal functions
        function openAddModal() {
            document.getElementById('modalTitle').textContent = 'Add New Testimonial';
            document.getElementById('testimonialForm').reset();
            document.getElementById('testimonialModal').style.display = 'block';
        }

        function editTestimonial(id) {
            document.getElementById('modalTitle').textContent = 'Edit Testimonial';
            // In real app, load testimonial data from database
            document.getElementById('testimonialModal').style.display = 'block';
        }

        function viewTestimonial(id) {
            // In real app, show testimonial details
            alert('View testimonial details for ID: ' + id);
        }

        function deleteTestimonial(id) {
            if (confirm('Are you sure you want to delete this testimonial? This action cannot be undone.')) {
                // Create form data
                const formData = new FormData();
                formData.append('id', id);
                
                // Send AJAX request to delete
                fetch('testimonials-delete.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Remove the testimonial card from DOM
                        const testimonialCard = document.getElementById('testimonial-' + id);
                        if (testimonialCard) {
                            testimonialCard.style.transition = 'all 0.3s ease';
                            testimonialCard.style.opacity = '0';
                            testimonialCard.style.transform = 'scale(0.8)';
                            setTimeout(() => {
                                testimonialCard.remove();
                                // Check if no more testimonials
                                const testimonialGrid = document.querySelector('.testimonials-grid');
                                if (testimonialGrid && testimonialGrid.children.length === 0) {
                                    location.reload();
                                }
                            }, 300);
                        }
                        alert(data.message || 'Testimonial deleted successfully!');
                    } else {
                        alert('Error: ' + (data.message || 'Failed to delete testimonial.'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred while deleting the testimonial. Please try again.');
                });
            }
        }

        function closeModal() {
            document.getElementById('testimonialModal').style.display = 'none';
        }

        function saveTestimonial() {
            // In real app, save to database
            alert('Testimonial saved successfully!');
            closeModal();
            location.reload();
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('testimonialModal');
            if (event.target == modal) {
                closeModal();
            }
        }

        // Form validation
        document.getElementById('testimonialForm').addEventListener('submit', function(e) {
            e.preventDefault();
            saveTestimonial();
        });

        // Rating input functionality
        document.querySelectorAll('input[name="rating"]').forEach(input => {
            input.addEventListener('change', function() {
                const rating = this.value;
                const labels = document.querySelectorAll('.rating-input label');
                labels.forEach((label, index) => {
                    if (index < rating) {
                        label.style.color = 'var(--accent-color)';
                    } else {
                        label.style.color = '#ddd';
                    }
                });
            });
        });
    </script>
</body>
</html>
