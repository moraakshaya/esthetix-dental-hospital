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

// Fetch careers from database
try {
    $sql = "SELECT career_id as id, title, department, job_type as type, location, experience, 
            salary, description, status, created_at as posted_date
            FROM careers 
            ORDER BY created_at DESC";
    $job_postings = fetchAll($sql);
    
    if (!$job_postings) {
        $job_postings = [];
    }
} catch (Exception $e) {
    $error_message = 'Failed to load job postings: ' . $e->getMessage();
    $job_postings = [];
}

$departments = ['Clinical', 'Administrative', 'Management', 'Support'];
$job_types = ['Full-time', 'Part-time', 'Contract', 'Internship'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Careers Management - Esthetix Dental</title>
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

        /* Jobs Table */
        .jobs-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .jobs-table th,
        .jobs-table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
        }

        .jobs-table th {
            background: #f8f9fa;
            font-weight: 600;
            color: var(--primary-color);
        }

        .jobs-table tr:hover {
            background: #f8f9fa;
        }

        .job-title {
            font-weight: 600;
            color: var(--primary-color);
        }

        .job-meta {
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
            margin: 2% auto;
            padding: 0;
            border-radius: 12px;
            width: 90%;
            max-width: 800px;
            box-shadow: var(--shadow-lg);
            animation: modalSlideIn 0.3s ease;
            max-height: 90vh;
            overflow-y: auto;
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

            .jobs-table {
                font-size: 14px;
            }

            .jobs-table th,
            .jobs-table td {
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
            <h1 class="page-title">Careers Management</h1>
            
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
                    <h2 class="card-title">Job Postings</h2>
                    <a href="careers-add.php" class="btn btn-primary">
                        <i class="fas fa-plus"></i>
                        Add New Job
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
                
                <?php if (empty($job_postings)): ?>
                    <div style="text-align:center;padding:40px;color:var(--text-color)">
                        <i class="fas fa-briefcase" style="font-size:64px;color:#ddd;margin-bottom:20px"></i>
                        <p>No job postings found. Click "Add New Job" to create your first job posting.</p>
                    </div>
                <?php else: ?>
                <table class="jobs-table">
                    <thead>
                        <tr>
                            <th>Job Title</th>
                            <th>Department</th>
                            <th>Location</th>
                            <th>Type</th>
                            <th>Salary</th>
                            <th>Status</th>
                            <th>Posted</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($job_postings as $job): ?>
                        <tr id="job-<?php echo $job['id']; ?>">
                            <td>
                                <div class="job-title"><?php echo htmlspecialchars($job['title']); ?></div>
                                <div class="job-meta"><?php echo htmlspecialchars($job['experience'] ?? 'N/A'); ?></div>
                            </td>
                            <td><?php echo htmlspecialchars($job['department'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($job['location'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($job['type'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($job['salary'] ?? 'N/A'); ?></td>
                            <td><span class="status-badge status-<?php echo $job['status']; ?>"><?php echo ucfirst($job['status']); ?></span></td>
                            <td><?php echo date('M d, Y', strtotime($job['posted_date'])); ?></td>
                            <td>
                                <a href="careers-edit.php?id=<?php echo $job['id']; ?>" class="btn btn-warning" style="padding: 5px 10px; font-size: 12px;">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button class="btn btn-danger" onclick="deleteJob(<?php echo $job['id']; ?>)" style="padding: 5px 10px; font-size: 12px;">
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

    <!-- Modals Removed -->
    <div id="jobModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="modalTitle">Add New Job Posting</h3>
                <span class="close" onclick="closeModal()">&times;</span>
            </div>
            <div class="modal-body">
                <form id="jobForm">
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Job Title</label>
                            <input type="text" class="form-input" name="title" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Department</label>
                            <select class="form-input" name="department" required>
                                <option value="">Select Department</option>
                                <?php foreach ($departments as $dept): ?>
                                    <option value="<?php echo $dept; ?>"><?php echo $dept; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Location</label>
                            <input type="text" class="form-input" name="location" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Job Type</label>
                            <select class="form-input" name="type" required>
                                <option value="">Select Type</option>
                                <?php foreach ($job_types as $type): ?>
                                    <option value="<?php echo $type; ?>"><?php echo $type; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Experience Required</label>
                            <input type="text" class="form-input" name="experience" placeholder="e.g., 3-5 years" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Salary Range</label>
                            <input type="text" class="form-input" name="salary" placeholder="e.g., $50,000 - $60,000" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Job Description</label>
                        <textarea class="form-input form-textarea" name="description" required></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Requirements</label>
                        <textarea class="form-input form-textarea" name="requirements" required></textarea>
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
                <button type="button" class="btn btn-primary" onclick="saveJob()">
                    <i class="fas fa-save"></i>
                    Save Job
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
            document.getElementById('modalTitle').textContent = 'Add New Job Posting';
            document.getElementById('jobForm').reset();
            document.getElementById('jobModal').style.display = 'block';
        }

        function editJob(id) {
            document.getElementById('modalTitle').textContent = 'Edit Job Posting';
            // In real app, load job data from database
            document.getElementById('jobModal').style.display = 'block';
        }

        function viewJob(id) {
            // In real app, show job details
            alert('View job details for ID: ' + id);
        }

        function deleteJob(id) {
            if (confirm('Are you sure you want to delete this job posting? This action cannot be undone.')) {
                // Create form data
                const formData = new FormData();
                formData.append('id', id);
                
                // Send AJAX request to delete
                fetch('careers-delete.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Remove the job row from DOM
                        const jobRow = document.getElementById('job-' + id);
                        if (jobRow) {
                            jobRow.style.transition = 'all 0.3s ease';
                            jobRow.style.opacity = '0';
                            setTimeout(() => {
                                jobRow.remove();
                                // Check if no more jobs
                                const tableBody = document.querySelector('.jobs-table tbody');
                                if (tableBody && tableBody.children.length === 0) {
                                    location.reload();
                                }
                            }, 300);
                        }
                        alert(data.message || 'Job posting deleted successfully!');
                    } else {
                        alert('Error: ' + (data.message || 'Failed to delete job posting.'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred while deleting the job posting. Please try again.');
                });
            }
        }

        function closeModal() {
            document.getElementById('jobModal').style.display = 'none';
        }

        function saveJob() {
            // In real app, save to database
            alert('Job posting saved successfully!');
            closeModal();
            location.reload();
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('jobModal');
            if (event.target == modal) {
                closeModal();
            }
        }

        // Form validation
        document.getElementById('jobForm').addEventListener('submit', function(e) {
            e.preventDefault();
            saveJob();
        });
    </script>
</body>
</html>
