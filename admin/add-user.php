<?php
// Use common header
require_once '../includes/header.php';

// Check if user is logged in and is admin
$auth->requireRole('admin');

$db = new Database();
$error = '';
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_user'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $role = $_POST['role'];
    
    // Validate inputs
    if (empty($name) || empty($email) || empty($role)) {
        $error = 'All fields are required!';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address!';
    } else {
        // Generate username from name
        $username = generateUsername($name);
        
        // Generate random password
        $password = generatePassword(8);
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
       // Line 36 and surrounding code should be:
        try {
            // Insert user
            $stmt = $db->query("INSERT INTO users (name, email, username, password, role) 
                            VALUES (:name, :email, :username, :password, :role)");
            
            // Use execute() method with parameters array
            $result = $db->execute($stmt, [
                ':name' => $name,
                ':email' => $email,
                ':username' => $username,
                ':password' => $hashedPassword,
                ':role' => $role
            ]);
            
            if ($result) {
                $success = "User added successfully!<br>";
                $success .= "<strong>Username:</strong> $username<br>";
                $success .= "<strong>Password:</strong> $password<br>";
                $success .= "<em>User should change this password after first login.</em>";
                // Clear form fields
                
                //  header('Location: users.php?add_success=1&username=' . urlencode($username));
                // exit();
            }

             // Redirect to users page
                // header('Location: users.php?success=1');
                // exit();
        } catch (Exception $e) {
            $error = "Error adding user: " . $e->getMessage();
            // header('Location: users.php?error=1&error_msg=' . urlencode('Error adding user: ' . $e->getMessage()));
            // exit();
        }
    }
}

// Set page title
$pageTitle = "Add New User";

// Start output buffering for content
ob_start();
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-user-plus me-2"></i> Add New User</h5>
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
                               required placeholder="Enter full name" value="<?php echo $_POST['name'] ?? ''; ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address *</label>
                        <input type="email" class="form-control" id="email" name="email" 
                               required placeholder="Enter email address" value="<?php echo $_POST['email'] ?? ''; ?>">
                        <div class="form-text">User will use this email for password reset.</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="role" class="form-label">User Role *</label>
                        <select class="form-select" id="role" name="role" required>
                            <option value="">Select Role</option>
                            <option value="teacher" <?php echo ($_POST['role'] ?? '') == 'teacher' ? 'selected' : ''; ?>>Teacher</option>
                            <option value="student" <?php echo ($_POST['role'] ?? '') == 'student' ? 'selected' : ''; ?>>Student</option>
                        </select>
                        <div class="form-text">Administrators can only be created manually.</div>
                    </div>
                    
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Note:</strong> Username and password will be automatically generated and displayed after creation.
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="users.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i> Back to Users
                        </a>
                        <button type="submit" name="add_user" class="btn btn-primary-custom">
                            <i class="fas fa-save me-2"></i> Add User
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