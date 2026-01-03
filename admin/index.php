<?php
// Start session and include auth
require_once '../includes/header.php';

// Check if admin
$auth->requireRole('admin');

// Set page title
$pageTitle = "Dashboard";

// Start content buffer
ob_start();
?>

<div class="card">
    <div class="card-body">
        <h4 class="card-title">Welcome to Admin Dashboard!</h4>
        <p class="card-text">You are logged in as <strong><?php echo $auth->getUserName(); ?></strong></p>
        
        <div class="row mt-4">
            <div class="col-md-3">
                <div class="card text-white bg-primary">
                    <div class="card-body text-center">
                        <h5>Users</h5>
                        <h2>0</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-success">
                    <div class="card-body text-center">
                        <h5>Teachers</h5>
                        <h2>0</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-info">
                    <div class="card-body text-center">
                        <h5>Students</h5>
                        <h2>0</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-warning">
                    <div class="card-body text-center">
                        <h5>Exams</h5>
                        <h2>0</h2>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="mt-4">
            <h5>Quick Actions:</h5>
            <a href="users.php" class="btn btn-primary me-2">
                <i class="fas fa-users me-1"></i> Manage Users
            </a>
            <a href="add-user.php" class="btn btn-success">
                <i class="fas fa-user-plus me-1"></i> Add User
            </a>
        </div>
    </div>
</div>

<?php
// Get content and include template
$content = ob_get_clean();
include 'template.php';
?>