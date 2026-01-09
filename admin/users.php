<?php
require_once '../includes/header.php';
$auth->requireRole('admin');

// Get database instance
$db = new Database();

// Handle user deletion
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $userId = $_GET['delete'];
    
    if ($userId != $auth->getUserId()) {
        $stmt = $db->query("DELETE FROM users WHERE id = :id AND role != 'admin'");
        if ($db->execute($stmt, ['id' => $userId])) {
            $success = "User deleted successfully!";
            header('Location: users.php?delete_success=1');
            exit();
        } else {
            $error = "Failed to delete user!";
            header('Location: users.php?error=1&error_msg=' . urlencode('Failed to delete user!'));
            exit();
        }
    } else {
        $error = "You cannot delete your own account!";
        header('Location: users.php?error=1&error_msg=' . urlencode('You cannot delete your own account!'));
        exit();
    }
}

// Get pagination parameters
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

// Get total users count
$stmt = $db->query("SELECT COUNT(*) as total FROM users");
$totalUsers = $db->fetch($stmt)['total'];
$totalPages = ceil($totalUsers / $limit);

// Get users for current page WITHOUT LIMIT parameters
$sql = "SELECT * FROM users ORDER BY created_at DESC";
$users = $db->paginate($sql, [], $limit, $offset);

// Count users by role (simple query)
$stmt = $db->query("SELECT role, COUNT(*) as count FROM users GROUP BY role");
$roleCounts = $db->fetchAll($stmt);
$counts = [];
foreach ($roleCounts as $rc) {
    $counts[$rc['role']] = $rc['count'];
}

$pageTitle = "User Management";
ob_start();
?>

<div class="row mb-4">
    <div class="col-md-3 col-sm-6">
        <div class="card border-primary">
            <div class="card-body text-center">
                <h3 class="text-primary"><?php echo $totalUsers; ?></h3>
                <p class="text-muted mb-0">Total Users</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card border-danger">
            <div class="card-body text-center">
                <h3 class="text-danger"><?php echo $counts['admin'] ?? 0; ?></h3>
                <p class="text-muted mb-0">Administrators</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card border-success">
            <div class="card-body text-center">
                <h3 class="text-success"><?php echo $counts['teacher'] ?? 0; ?></h3>
                <p class="text-muted mb-0">Teachers</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card border-info">
            <div class="card-body text-center">
                <h3 class="text-info"><?php echo $counts['student'] ?? 0; ?></h3>
                <p class="text-muted mb-0">Students</p>
            </div>
        </div>
    </div>
</div>

<?php if (isset($success)): ?>
<div class="alert alert-success alert-dismissible fade show">
    <i class="fas fa-check-circle me-2"></i><?php echo $success; ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<?php if (isset($error)): ?>
<div class="alert alert-danger alert-dismissible fade show">
    <i class="fas fa-exclamation-circle me-2"></i><?php echo $error; ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="fas fa-users me-2"></i> All Users</h5>
        <div>
            <span class="text-muted me-3">Showing <?php echo count($users); ?> of <?php echo $totalUsers; ?> users</span>
            <a href="add-user.php" class="btn btn-primary btn-sm">
                <i class="fas fa-user-plus me-1"></i> Add New User
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($users) > 0): ?>
                        <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?php echo $user['id']; ?></td>
                            <td><strong><?php echo sanitize($user['name']); ?></strong></td>
                            <td><?php echo sanitize($user['email']); ?></td>
                            <td><code><?php echo sanitize($user['username']); ?></code></td>
                            <td>
                                <?php 
                                $badgeClass = match($user['role']) {
                                    'admin' => 'danger',
                                    'teacher' => 'success',
                                    'student' => 'info',
                                    default => 'secondary'
                                };
                                ?>
                                <span class="badge bg-<?php echo $badgeClass; ?>">
                                    <?php echo getRoleDisplay($user['role']); ?>
                                </span>
                            </td>
                            <td><?php echo formatDate($user['created_at']); ?></td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="edit-user.php?id=<?php echo $user['id']; ?>" 
                                       class="btn btn-outline-primary">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <?php if ($user['role'] != 'admin' || $user['id'] != $auth->getUserId()): ?>
                                    <a href="users.php?delete=<?php echo $user['id']; ?>&page=<?php echo $page; ?>" 
                                       class="btn btn-outline-danger" 
                                       onclick="return confirm('Delete this user?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                    <?php else: ?>
                                    <button class="btn btn-outline-secondary" disabled>
                                        <i class="fas fa-trash"></i>
                                    </button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center py-4">
                            <i class="fas fa-users fa-3x text-muted mb-3"></i>
                            <p class="text-muted">No users found</p>
                            <a href="add-user.php" class="btn btn-primary">
                                <i class="fas fa-user-plus me-1"></i> Add First User
                            </a>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
        <nav aria-label="Page navigation">
            <ul class="pagination justify-content-center">
                <!-- Previous Button -->
                <li class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
                    <a class="page-link" href="?page=<?php echo $page - 1; ?>">
                        <i class="fas fa-chevron-left"></i> Previous
                    </a>
                </li>
                
                <!-- Page Numbers -->
                <?php 
                // Show limited page numbers
                $startPage = max(1, $page - 2);
                $endPage = min($totalPages, $page + 2);
                
                for ($i = $startPage; $i <= $endPage; $i++): 
                ?>
                <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                    <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                </li>
                <?php endfor; ?>
                
                <!-- Next Button -->
                <li class="page-item <?php echo $page >= $totalPages ? 'disabled' : ''; ?>">
                    <a class="page-link" href="?page=<?php echo $page + 1; ?>">
                        Next <i class="fas fa-chevron-right"></i>
                    </a>
                </li>
            </ul>
            
            <!-- Page Info -->
            <div class="text-center text-muted mt-2">
                Page <?php echo $page; ?> of <?php echo $totalPages; ?> 
                (<?php echo $totalUsers; ?> total users)
            </div>
        </nav>
        <?php endif; ?>
    </div>
</div>

<?php
$content = ob_get_clean();
include 'template.php';
?>