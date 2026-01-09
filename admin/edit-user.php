<?php
// Use common header
require_once '../includes/header.php';

// Check if user is logged in and is admin
$auth->requireRole('admin');

// Check if user ID is provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: users.php');
    exit();
}

$userId = $_GET['id'];
$db = new Database();
$error = '';
$success = '';

// Get user data
$stmt = $db->query("SELECT * FROM users WHERE id = :id");
$user = $db->fetch($stmt, ['id' => $userId]);

if (!$user) {
    header('Location: users.php');
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_user'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $role = $_POST['role'];
    $resetPassword = isset($_POST['reset_password']);
    
    // Validate inputs
    if (empty($name) || empty($email) || empty($role)) {
        $error = 'All fields are required!';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address!';
    } else {
        // Check if email already exists for another user
        $stmt = $db->query("SELECT id FROM users WHERE email = :email AND id != :id");
        $existingUser = $db->fetch($stmt, [
            ':email' => $email,
            ':id' => $userId
        ]);
        
        if ($existingUser) {
            $error = "This email is already registered to another user!";
        } else {
            try {
                // Update user
                $stmt = $db->query("UPDATE users SET name = :name, email = :email, role = :role WHERE id = :id");
                
                $result = $db->execute($stmt, [
                    ':name' => $name,
                    ':email' => $email,
                    ':role' => $role,
                    ':id' => $userId
                ]);
                
                if ($result) {
                    // Reset password if requested
                    if ($resetPassword) {
                        $newPassword = generatePassword(8);
                        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
                        
                        $stmt = $db->query("UPDATE users SET password = :password WHERE id = :id");
                        $db->execute($stmt, [
                            ':password' => $hashedPassword,
                            ':id' => $userId
                        ]);
                        
                        $success = "User updated successfully!<br>";
                        $success .= "<strong>New Password:</strong> $newPassword<br>";
                        $success .= "<em>User should change this password after next login.</em>";
                    } else {
                        $success = "User updated successfully!";
                    }
                    
                    // Refresh user data
                    $stmt = $db->query("SELECT * FROM users WHERE id = :id");
                    $user = $db->fetch($stmt, ['id' => $userId]);
    //                 header('Location: users.php?edit_success=1&username=' . urlencode($name));
    // exit();
                }
            } catch (Exception $e) {
                $error = "Error updating user: " . $e->getMessage();
                // header('Location: users.php?error=1&error_msg=' . urlencode('Error updating user: ' . $e->getMessage()));
                // exit();
            }
        }
    }
}

$pageTitle = "Edit User";
ob_start();
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-edit me-2"></i> Edit User: <?php echo htmlspecialchars($user['name']); ?></h5>
            </div>
            <div class="card-body">
                <?php if ($error): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <?php echo $error; ?>
                </div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle me-2"></i>
                    <?php echo nl2br($success); ?>
                </div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="mb-3">
                        <label for="name" class="form-label">Full Name *</label>
                        <input type="text" class="form-control" id="name" name="name" 
                               required placeholder="Enter full name" 
                               value="<?php echo htmlspecialchars($_POST['name'] ?? $user['name']); ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address *</label>
                        <input type="email" class="form-control" id="email" name="email" 
                               required placeholder="Enter email address" 
                               value="<?php echo htmlspecialchars($_POST['email'] ?? $user['email']); ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username" 
                               value="<?php echo htmlspecialchars($user['username']); ?>" readonly>
                        <div class="form-text">Username cannot be changed.</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="role" class="form-label">User Role *</label>
                        <select class="form-select" id="role" name="role" required>
                            <option value="admin" <?php echo ($_POST['role'] ?? $user['role']) == 'admin' ? 'selected' : ''; ?>>Administrator</option>
                            <option value="teacher" <?php echo ($_POST['role'] ?? $user['role']) == 'teacher' ? 'selected' : ''; ?>>Teacher</option>
                            <option value="student" <?php echo ($_POST['role'] ?? $user['role']) == 'student' ? 'selected' : ''; ?>>Student</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="reset_password" name="reset_password">
                            <label class="form-check-label" for="reset_password">
                                Reset Password
                            </label>
                        </div>
                        <div class="form-text">
                            Check this to generate a new random password for the user.
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="users.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i> Back to Users
                        </a>
                        <button type="submit" name="update_user" class="btn btn-primary-custom">
                            <i class="fas fa-save me-2"></i> Update User
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
// Get buffered content
$content = ob_get_clean();

// Include template
include 'template.php';
?>