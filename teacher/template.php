<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher - <?php echo $pageTitle ?? 'Dashboard'; ?> | Online Exam</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary: #0D8C4B;
            --secondary: #FD8807;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8f9fa;
        }
        
        .sidebar {
            width: 250px;
            background: linear-gradient(180deg, #1e5631 0%, #0D8C4B 100%);
            color: white;
            position: fixed;
            height: 100vh;
            left: 0;
            top: 0;
        }
        
        .sidebar-header {
            padding: 25px 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 12px 20px;
            border-left: 4px solid transparent;
        }
        
        .nav-link:hover, .nav-link.active {
            color: white;
            background: rgba(255,255,255,0.1);
            border-left-color: var(--secondary);
        }
        
        .main-content {
            margin-left: 250px;
            min-height: 100vh;
        }
        
        .top-nav {
            background: white;
            padding: 15px 30px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .content-area {
            padding: 30px;
        }
        
        .btn-teacher {
            background: var(--primary);
            border-color: var(--primary);
            color: white;
        }
        
        .btn-teacher:hover {
            background: #0b7a3f;
            border-color: #0b7a3f;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h4><i class="fas fa-chalkboard-teacher"></i> Teacher Panel</h4>
            <small>Exam Management</small>
        </div>
        
        <div class="sidebar-menu mt-3">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link <?php echo $currentPage == 'index.php' ? 'active' : ''; ?>" 
                       href="index.php">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $currentPage == 'exams.php' ? 'active' : ''; ?>" 
                       href="exams.php">
                        <i class="fas fa-file-alt"></i> My Exams
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $currentPage == 'create-exam.php' ? 'active' : ''; ?>" 
                       href="create-exam.php">
                        <i class="fas fa-plus-circle"></i> Create Exam
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $currentPage == 'submissions.php' ? 'active' : ''; ?>" 
                       href="submissions.php">
                        <i class="fas fa-clipboard-check"></i> Submissions
                    </a>
                </li>
                <li class="nav-item">
    <a class="nav-link <?php echo $currentPage == 'settings.php' ? 'active' : ''; ?>" 
       href="settings.php">
        <i class="fas fa-cog"></i> Settings
    </a>
</li>
                <li class="nav-item mt-4">
    <a class="nav-link logout-link" href="#" 
       onclick="confirmLogout('<?php echo SITE_URL; ?>')">
        <i class="fas fa-sign-out-alt"></i> Logout
    </a>
</li>
            </ul>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Navigation -->
        <nav class="top-nav">
            <div class="d-flex justify-content-between align-items-center">
                <h4 class="mb-0"><?php echo $pageTitle ?? 'Teacher Dashboard'; ?></h4>
                <div>
                    <span class="me-3">Welcome, <?php echo htmlspecialchars($auth->getUserName()); ?></span>
                    <a href="#"
                    onclick="confirmLogout('<?php echo SITE_URL; ?>')"
                    class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-sign-out-alt me-1"></i> Logout
                    </a>
                    
                </div>
            </div>
        </nav>
        






        <!-- Dynamic Content -->
        <div class="content-area">
            <?php echo $content ?? 'No content provided'; ?>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Logout Confirmation Function
function confirmLogout(baseUrl) {
    // Create custom modal for logout confirmation
    const modalHTML = `
        <div class="modal fade" id="logoutModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-sign-out-alt text-warning me-2"></i>
                            Confirm Logout
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="text-center mb-3">
                            <i class="fas fa-question-circle fa-3x text-warning mb-3"></i>
                            <h5>Are you sure you want to logout?</h5>
                            <p class="text-muted">You will need to login again to access the system.</p>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times me-2"></i> Cancel
                        </button>
                        <a href="${baseUrl}logout.php" class="btn btn-warning">
                            <i class="fas fa-sign-out-alt me-2"></i> Yes, Logout
                        </a>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    // Add modal to body if not already exists
    if (!document.getElementById('logoutModal')) {
        document.body.insertAdjacentHTML('beforeend', modalHTML);
    }
    
    // Show the modal
    const logoutModal = new bootstrap.Modal(document.getElementById('logoutModal'));
    logoutModal.show();
    
    // Clean up modal after it's hidden
    document.getElementById('logoutModal').addEventListener('hidden.bs.modal', function() {
        this.remove();
    });
    
    return false;
}
    </script>
</body>
</html>