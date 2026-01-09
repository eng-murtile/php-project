<?php
require_once '../includes/header.php';
$auth->requireRole('teacher');

$db = new Database();
$success = '';
$error = '';

// Handle password change
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
        $error = 'All password fields are required!';
    } elseif ($new_password !== $confirm_password) {
        $error = 'New passwords do not match!';
    } elseif (strlen($new_password) < 6) {
        $error = 'New password must be at least 6 characters!';
    } else {
        // Verify current password
        $stmt = $db->query("SELECT password FROM users WHERE id = :id");
        $user = $db->fetch($stmt, [':id' => $auth->getUserId()]);
        
        if ($user && password_verify($current_password, $user['password'])) {
            // Update password
            $hashedPassword = password_hash($new_password, PASSWORD_DEFAULT);
            $stmt = $db->query("UPDATE users SET password = :password WHERE id = :id");
            $db->execute($stmt, [
                ':password' => $hashedPassword,
                ':id' => $auth->getUserId()
            ]);
            
            $success = 'Password changed successfully!';
            
            // Clear form
            $_POST = [];
        } else {
            $error = 'Current password is incorrect!';
        }
    }
}

$pageTitle = "Teacher Settings";
ob_start();
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <!-- Password Change Card -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-key me-2"></i> Change Password</h5>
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
                    <?php echo $success; ?>
                </div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="mb-3">
                        <label for="current_password" class="form-label">Current Password *</label>
                        <input type="password" class="form-control" id="current_password" 
                               name="current_password" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="new_password" class="form-label">New Password *</label>
                        <input type="password" class="form-control" id="new_password" 
                               name="new_password" required minlength="6">
                        <div class="form-text">Minimum 6 characters</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="confirm_password" class="form-label">Confirm New Password *</label>
                        <input type="password" class="form-control" id="confirm_password" 
                               name="confirm_password" required>
                    </div>
                    
                    <button type="submit" name="change_password" class="btn btn-teacher">
                        <i class="fas fa-save me-2"></i> Change Password
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Profile Info Card -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-user me-2"></i> Profile Information</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Account Details</h6>
                        <table class="table table-sm">
                            <?php
                            // Get teacher details
                            $stmt = $db->query("SELECT * FROM users WHERE id = :id");
                            $teacher = $db->fetch($stmt, [':id' => $auth->getUserId()]);
                            ?>
                            <tr>
                                <td><strong>Name:</strong></td>
                                <td><?php echo htmlspecialchars($teacher['name']); ?></td>
                            </tr>
                            <tr>
                                <td><strong>Email:</strong></td>
                                <td><?php echo htmlspecialchars($teacher['email']); ?></td>
                            </tr>
                            <tr>
                                <td><strong>Username:</strong></td>
                                <td><code><?php echo htmlspecialchars($teacher['username']); ?></code></td>
                            </tr>
                            <tr>
                                <td><strong>Role:</strong></td>
                                <td><span class="badge bg-success">Teacher</span></td>
                            </tr>
                        </table>
                    </div>
                    
                    <div class="col-md-6">
                        <h6>Teacher Statistics</h6>
                        <table class="table table-sm">
                            <?php
                            // Get teacher stats
                            $stmt = $db->query("SELECT 
                                COUNT(*) as exam_count,
                                COUNT(q.id) as question_count
                                FROM exams e
                                LEFT JOIN questions q ON e.id = q.exam_id
                                WHERE e.teacher_id = :teacher_id");
                            $stats = $db->fetch($stmt, [':teacher_id' => $auth->getUserId()]);
                            ?>
                            <tr>
                                <td><strong>Exams Created:</strong></td>
                                <td><span class="badge bg-primary"><?php echo $stats['exam_count'] ?? 0; ?></span></td>
                            </tr>
                            <tr>
                                <td><strong>Questions Created:</strong></td>
                                <td><span class="badge bg-info"><?php echo $stats['question_count'] ?? 0; ?></span></td>
                            </tr>
                            <tr>
                                <td><strong>Account Created:</strong></td>
                                <td><?php echo formatDate($teacher['created_at']); ?></td>
                            </tr>
                        </table>
                    </div>
                </div>
                
                <div class="alert alert-info mt-3">
                    <i class="fas fa-info-circle me-2"></i>
                    Contact administrator to update your email or other profile information.
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
include 'template.php';
?>