<?php
require_once '../includes/header.php';
$auth->requireRole('teacher');

$db = new Database();
$userId = $auth->getUserId();

// Get statistics
$stmt = $db->query("SELECT COUNT(*) as total FROM exams WHERE teacher_id = :teacher_id");
$totalExams = $db->fetch($stmt, ['teacher_id' => $userId])['total'];

$stmt = $db->query("SELECT COUNT(*) as active FROM exams 
                   WHERE teacher_id = :teacher_id 
                   AND start_time <= NOW() 
                   AND end_time >= NOW()");
$activeExams = $db->fetch($stmt, ['teacher_id' => $userId])['active'];

$stmt = $db->query("SELECT COUNT(*) as questions FROM questions q 
                   JOIN exams e ON q.exam_id = e.id 
                   WHERE e.teacher_id = :teacher_id");
$totalQuestions = $db->fetch($stmt, ['teacher_id' => $userId])['totalQuestions'] ?? 0;

// Get recent exams
$stmt = $db->query("SELECT * FROM exams 
                   WHERE teacher_id = :teacher_id 
                   ORDER BY created_at DESC LIMIT 5");
$recentExams = $db->fetchAll($stmt, ['teacher_id' => $userId]);

$pageTitle = "Dashboard";
ob_start();
?>

<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h4>Welcome, <?php echo htmlspecialchars($auth->getUserName()); ?>!</h4>
                        <p class="text-muted">Manage your exams and student submissions from here.</p>
                    </div>
                    <div class="col-md-4 text-end">
                        <a href="create-exam.php" class="btn btn-teacher">
                            <i class="fas fa-plus-circle me-2"></i> Create New Exam
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-white bg-primary">
            <div class="card-body text-center">
                <h5><i class="fas fa-file-alt"></i> Total Exams</h5>
                <h2><?php echo $totalExams; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success">
            <div class="card-body text-center">
                <h5><i class="fas fa-play-circle"></i> Active Exams</h5>
                <h2><?php echo $activeExams; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-info">
            <div class="card-body text-center">
                <h5><i class="fas fa-question-circle"></i> Total Questions</h5>
                <h2><?php echo $totalQuestions; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-warning">
            <div class="card-body text-center">
                <h5><i class="fas fa-user-graduate"></i> Students</h5>
                <h2><?php 
                    $stmt = $db->query("SELECT COUNT(DISTINCT student_id) as students 
                                       FROM answers a 
                                       JOIN questions q ON a.question_id = q.id 
                                       JOIN exams e ON q.exam_id = e.id 
                                       WHERE e.teacher_id = :teacher_id");
                    $students = $db->fetch($stmt, ['teacher_id' => $userId]);
                    echo $students['students'] ?? 0;
                ?></h2>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-clock me-2"></i> Recent Exams</h5>
            </div>
            <div class="card-body">
                <?php if (count($recentExams) > 0): ?>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Start Time</th>
                                <th>End Time</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentExams as $exam): 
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
                            ?>
                            <tr>
                                <td><?php echo sanitize($exam['title']); ?></td>
                                <td><?php echo formatDate($exam['start_time'], 'M d, Y H:i'); ?></td>
                                <td><?php echo formatDate($exam['end_time'], 'M d, Y H:i'); ?></td>
                                <td>
                                    <span class="badge bg-<?php echo $badge; ?>"><?php echo $status; ?></span>
                                </td>
                                <td>
                                    <a href="questions.php?exam_id=<?php echo $exam['id']; ?>" 
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="text-center py-4">
                    <i class="fas fa-file-alt fa-3x text-muted mb-3"></i>
                    <p class="text-muted">No exams created yet</p>
                    <a href="create-exam.php" class="btn btn-teacher">
                        <i class="fas fa-plus-circle me-2"></i> Create Your First Exam
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-bolt me-2"></i> Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="create-exam.php" class="btn btn-teacher">
                        <i class="fas fa-plus-circle me-2"></i> Create New Exam
                    </a>
                    <a href="exams.php" class="btn btn-outline-primary">
                        <i class="fas fa-list me-2"></i> View All Exams
                    </a>
                    <a href="submissions.php" class="btn btn-outline-success">
                        <i class="fas fa-clipboard-check me-2"></i> Check Submissions
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
include 'template.php';
?>