<?php
/**
 * Admin Template - Fresh for Localhost
 */
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - <?php echo $pageTitle ?? 'Dashboard'; ?> | Online Exam</title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary: #FD8807;
            --secondary: #0D8C4B;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
        }
        
        /* Sidebar */
        .sidebar {
            width: 250px;
            background: #2c3e50;
            color: white;
            position: fixed;
            height: 100vh;
            left: 0;
            top: 0;
            transition: all 0.3s;
        }
        
        .sidebar-header {
            background: var(--primary);
            padding: 20px;
            text-align: center;
        }
        
        .nav-link {
            color: #bdc3c7;
            padding: 12px 20px;
            border-left: 4px solid transparent;
        }
        
        .nav-link:hover, .nav-link.active {
            color: white;
            background: rgba(255,255,255,0.1);
            border-left-color: var(--primary);
        }
        
        /* Main Content */
        .main-content {
            margin-left: 250px;
            min-height: 100vh;
        }
        
        .top-nav {
            background: white;
            padding: 15px 30px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .content-area {
            padding: 30px;
        }
        
        /* Test Banner */
        .test-banner {
            background: red;
            color: white;
            padding: 10px;
            text-align: center;
            font-weight: bold;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <!-- TEST BANNER -->
    <div class="test-banner">
        🆕 LOCALHOST TEMPLATE LOADED - <?php echo date('H:i:s'); ?>
    </div>
    
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h4><i class="fas fa-graduation-cap"></i> Exam System</h4>
            <small>Admin Panel</small>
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
                    <a class="nav-link <?php echo $currentPage == 'users.php' ? 'active' : ''; ?>" 
                       href="users.php">
                        <i class="fas fa-users"></i> Users
                    </a>
                </li>
               <li class="nav-item">
    <a class="nav-link <?php echo $currentPage == 'reports.php' ? 'active' : ''; ?>" 
       href="reports.php">
        <i class="fas fa-chart-bar"></i> Reports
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
                <h4 class="mb-0"><?php echo $pageTitle ?? 'Dashboard'; ?></h4>
                <div class="dropdown">
                    <button class="btn btn-outline-secondary dropdown-toggle" type="button" 
                            data-bs-toggle="dropdown">
                        <i class="fas fa-user me-2"></i>
                        <?php echo htmlspecialchars($auth->getUserName() ?? 'Admin'); ?>
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i> Profile</a></li>
                        <li><a class="dropdown-item" href="#"><i class="fas fa-cog me-2"></i> Settings</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="#" onclick="confirmLogout('<?php echo SITE_URL; ?>')"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
                    </ul>
                </div>
            </div>
        </nav>
        <!-- After the top-navbar section, add this: -->
<!-- Toast Notification Container -->
<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 9999;">
    <div id="successToast" class="toast align-items-center text-white bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body">
                <i class="fas fa-check-circle me-2"></i>
                <span id="toastMessage"></span>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
    
    <div id="errorToast" class="toast align-items-center text-white bg-danger border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body">
                <i class="fas fa-exclamation-circle me-2"></i>
                <span id="errorToastMessage"></span>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
    
    <div id="infoToast" class="toast align-items-center text-white bg-info border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body">
                <i class="fas fa-info-circle me-2"></i>
                <span id="infoToastMessage"></span>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>
        <!-- Dynamic Content -->
        <div class="content-area">
            <?php echo $content ?? 'No content provided'; ?>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
// Toast Notification Functions
function showSuccessToast(message) {
    const toastEl = document.getElementById('successToast');
    const toastBody = toastEl.querySelector('.toast-body span');
    toastBody.textContent = message;
    
    const toast = new bootstrap.Toast(toastEl, {
        autohide: true,
        delay: 4000
    });
    toast.show();
}

function showErrorToast(message) {
    const toastEl = document.getElementById('errorToast');
    const toastBody = toastEl.querySelector('.toast-body span');
    toastBody.textContent = message;
    
    const toast = new bootstrap.Toast(toastEl, {
        autohide: true,
        delay: 5000
    });
    toast.show();
}

function showInfoToast(message) {
    const toastEl = document.getElementById('infoToast');
    const toastBody = toastEl.querySelector('.toast-body span');
    toastBody.textContent = message;
    
    const toast = new bootstrap.Toast(toastEl, {
        autohide: true,
        delay: 3000
    });
    toast.show();
}

// Check URL for success/error parameters and show toasts
document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    
    // Check for user add success
    if (urlParams.has('add_success')) {
        const username = urlParams.get('username') || 'User';
        showSuccessToast(`User "${username}" added successfully!`);
        // Clean URL
        window.history.replaceState({}, document.title, window.location.pathname);
    }
    
    // Check for user edit success
    if (urlParams.has('edit_success')) {
        const username = urlParams.get('username') || 'User';
        showSuccessToast(`User "${username}" updated successfully!`);
        window.history.replaceState({}, document.title, window.location.pathname);
    }
    
    // Check for user delete success
    if (urlParams.has('delete_success')) {
        showSuccessToast('User deleted successfully!');
        window.history.replaceState({}, document.title, window.location.pathname);
    }
    
    // Check for any error
    if (urlParams.has('error')) {
        const errorMsg = urlParams.get('error_msg') || 'An error occurred';
        showErrorToast(errorMsg);
        window.history.replaceState({}, document.title, window.location.pathname);
    }
});

// Function to show toast before redirect
function showToastAndRedirect(message, redirectUrl, type = 'success') {
    if (type === 'success') {
        showSuccessToast(message);
    } else if (type === 'error') {
        showErrorToast(message);
    } else {
        showInfoToast(message);
    }
    
    // Redirect after toast animation
    setTimeout(() => {
        window.location.href = redirectUrl;
    }, 1500);
}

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