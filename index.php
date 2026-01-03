<?php
// Start session
session_start();
// Check for logout message
if (isset($_SESSION['logout_message'])) {
    $logoutMessage = $_SESSION['logout_message'];
    unset($_SESSION['logout_message']); // Clear it after displaying
}
// Include config
require_once 'config/database.php';

// Check if already logged in
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    if ($_SESSION['role'] === 'admin') {
        header('Location: admin/index.php');
    } elseif ($_SESSION['role'] === 'teacher') {
        header('Location: teacher/index.php');
    }
    exit();
}

// Simple login logic
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    // Simple hardcoded check for testing
    if ($username === 'admin' && $password === 'password123') {
        $_SESSION['user_id'] = 1;
        $_SESSION['username'] = 'admin';
        $_SESSION['name'] = 'Administrator';
        $_SESSION['email'] = 'admin@example.com';
        $_SESSION['role'] = 'admin';
        $_SESSION['logged_in'] = true;
        
        header('Location: admin/index.php');
        exit();
    } elseif ($username === 'teacher' && $password === 'teacher123') {
        $_SESSION['user_id'] = 2;
        $_SESSION['username'] = 'teacher';
        $_SESSION['name'] = 'John Teacher';
        $_SESSION['email'] = 'teacher@example.com';
        $_SESSION['role'] = 'teacher';
        $_SESSION['logged_in'] = true;
        
        header('Location: teacher/index.php');
        exit();
    } else {
        $error = 'Invalid username or password';
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - Online Exam System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #FFEBD6 0%, #E6F4EA 100%);
            height: 100vh;
            display: flex;
            align-items: center;
        }
        .login-box {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            max-width: 400px;
            width: 100%;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="login-box">
                    <h2 class="text-center mb-4">Online Exam System</h2>
                    
                    <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST">
                        <div class="mb-3">
                            <label>Username</label>
                            <input type="text" name="username" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <button type="submit" name="login" class="btn btn-primary w-100">Login</button>
                    </form>
                    
                    <div class="mt-3 text-center">
                        <small>Test credentials:</small><br>
                        <small>Admin: admin / password123</small><br>
                        <small>Teacher: teacher / teacher123</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php if (isset($logoutMessage)): ?>
<div class="alert alert-success alert-dismissible fade show">
    <i class="fas fa-check-circle me-2"></i>
    <?php echo $logoutMessage; ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>
</body>
</html>