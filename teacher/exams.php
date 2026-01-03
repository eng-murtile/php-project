<?php
require_once '../includes/header.php';
$auth->requireRole('teacher');

$db = new Database();
$userId = $auth->getUserId();

// Handle exam deletion
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $examId = $_GET['delete'];
    
    // Verify the exam belongs to this teacher
    $stmt = $db->query("SELECT id FROM exams WHERE id = :id AND teacher_id = :teacher_id");
    $exam = $db->fetch($stmt, ['id' => $examId, 'teacher_id' => $userId]);
    
    if ($exam) {
        $stmt = $db->query("DELETE FROM exams WHERE id = :id");
        if ($db->execute($stmt, ['id' => $examId])) {
            $success = "Exam deleted successfully!";
        } else {
            $error = "Failed to delete exam!";
        }
    } else {
        $error = "Exam not found or you don't have permission!";
    }
}

// Get pagination
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

// Get total exams count
$stmt = $db->query("SELECT COUNT(*) as total FROM exams WHERE teacher_id = :teacher_id");
$totalExams = $db->fetch($stmt, ['teacher_id' => $userId])['total'];
$totalPages = ceil($totalExams / $limit);

// Get exams for current page
$sql = "SELECT * FROM exams WHERE teacher_id = :teacher_id ORDER BY created_at DESC LIMIT $limit OFFSET $offset";
$stmt = $db->query($sql);
$exams = $db->fetchAll($stmt, ['teacher_id' => $userId]);

$pageTitle = "My Exams";
ob_start();
?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="fas fa-file-alt me-2"></i> My Exams</h5>
        <div>
            <span class="text-muted me-3">Showing <?php echo count($exams); ?> of <?php echo $totalExams; ?> exams</span>
            <a href="create-exam.php" class="btn btn-teacher">
                <i class="fas fa-plus-circle me-1"></i> Create New Exam
            </a>
        </div>
    </div>
    
    <?php if (isset($success)): ?>
    <div class="alert alert-success m-3">
        <i class="fas fa-check-circle me-2"></i><?php echo $success; ?>
    </div>
    <?php endif; ?>
    
    <?php if (isset($error)): ?>
    <div class="alert alert-danger m-3">
        <i class="fas fa-exclamation-circle me-2"></i><?php echo $error; ?>
    </div>
    <?php endif; ?>
    
    <div class="card-body">
        <?php if (count($exams) > 0): ?>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Start Time</th>
                        <th>End Time</th>
                        <th>Status</th>
                        <th>Questions</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($exams as $exam): 
                        $now = date('Y-m-d H:i:s');
                        $status = '';
                        $badge = '';
                        
                        if ($now < $exam['start_time']) {
                            $status = 'Upcoming';
                            $badge = 'warning';
                        } elseif ($now > $exam['end_time']) {
                            $status = 'Ended';
                            $badge = 'secondary';
                        } else {
                            $status = 'Active';
                            $badge = 'success';
                        }
                        
                        // Count questions for this exam
                        $stmt = $db->query("SELECT COUNT(*) as count FROM questions WHERE exam_id = :exam_id");
                        $questionCount = $db->fetch($stmt, ['exam_id' => $exam['id']])['count'];
                    ?>
                    <tr>
                        <td><?php echo $exam['id']; ?></td>
                        <td><strong><?php echo sanitize($exam['title']); ?></strong></td>
                        <td><?php echo sanitize(substr($exam['description'] ?? 'No description', 0, 50)); ?>...</td>
                        <td><?php echo formatDate($exam['start_time'], 'M d, Y H:i'); ?></td>
                        <td><?php echo formatDate($exam['end_time'], 'M d, Y H:i'); ?></td>
                        <td>
                            <span class="badge bg-<?php echo $badge; ?>"><?php echo $status; ?></span>
                        </td>
                        <td>
                            <span class="badge bg-info"><?php echo $questionCount; ?> questions</span>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="questions.php?exam_id=<?php echo $exam['id']; ?>" 
                                   class="btn btn-outline-primary" title="Manage Questions">
                                    <i class="fas fa-question-circle"></i>
                                </a>
                                <a href="edit-exam.php?id=<?php echo $exam['id']; ?>" 
                                   class="btn btn-outline-success" title="Edit Exam">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="exams.php?delete=<?php echo $exam['id']; ?>&page=<?php echo $page; ?>" 
                                   class="btn btn-outline-danger" 
                                   onclick="return confirm('Delete this exam and all its questions?')"
                                   title="Delete Exam">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
        <nav aria-label="Page navigation" class="mt-4">
            <ul class="pagination justify-content-center">
                <li class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
                    <a class="page-link" href="?page=<?php echo $page - 1; ?>">
                        <i class="fas fa-chevron-left"></i> Previous
                    </a>
                </li>
                
                <?php 
                $startPage = max(1, $page - 2);
                $endPage = min($totalPages, $page + 2);
                
                for ($i = $startPage; $i <= $endPage; $i++): 
                ?>
                <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                    <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                </li>
                <?php endfor; ?>
                
                <li class="page-item <?php echo $page >= $totalPages ? 'disabled' : ''; ?>">
                    <a class="page-link" href="?page=<?php echo $page + 1; ?>">
                        Next <i class="fas fa-chevron-right"></i>
                    </a>
                </li>
            </ul>
        </nav>
        <?php endif; ?>
        
        <?php else: ?>
        <div class="text-center py-5">
            <i class="fas fa-file-alt fa-4x text-muted mb-4"></i>
            <h4 class="text-muted">No Exams Created Yet</h4>
            <p class="text-muted mb-4">Create your first exam to get started</p>
            <a href="create-exam.php" class="btn btn-teacher btn-lg">
                <i class="fas fa-plus-circle me-2"></i> Create Your First Exam
            </a>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php
$content = ob_get_clean();
include 'template.php';
?>