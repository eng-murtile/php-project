<?php
require_once '../includes/header.php';
$auth->requireRole('teacher');

$db = new Database();
$userId = $auth->getUserId();

// Get exam filter
$examFilter = isset($_GET['exam_id']) && is_numeric($_GET['exam_id']) ? (int)$_GET['exam_id'] : null;

// Get teacher's exams for filter dropdown
$stmt = $db->query("SELECT id, title FROM exams WHERE teacher_id = :teacher_id ORDER BY created_at DESC");
$exams = $db->fetchAll($stmt, ['teacher_id' => $userId]);

// Build query based on filters
$queryParams = ['teacher_id' => $userId];
$whereClause = "e.teacher_id = :teacher_id";

if ($examFilter) {
    $whereClause .= " AND e.id = :exam_id";
    $queryParams['exam_id'] = $examFilter;
}

// Get submissions with student info
$sql = "SELECT 
        a.id as answer_id,
        a.answer_text,
        a.submitted_at,
        a.score,
        q.question_text,
        q.question_type,
        q.points,
        e.title as exam_title,
        e.id as exam_id,
        u.name as student_name,
        u.username as student_username
    FROM answers a
    JOIN questions q ON a.question_id = q.id
    JOIN exams e ON q.exam_id = e.id
    JOIN users u ON a.student_id = u.id
    WHERE $whereClause
    ORDER BY a.submitted_at DESC";

$stmt = $db->query($sql);
$submissions = $db->fetchAll($stmt, $queryParams);

// Count statistics
$totalSubmissions = count($submissions);
$gradedCount = 0;
$ungradedCount = 0;

foreach ($submissions as $sub) {
    if ($sub['score'] !== null) {
        $gradedCount++;
    } else {
        $ungradedCount++;
    }
}

$pageTitle = "Student Submissions";
ob_start();
?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="fas fa-clipboard-check me-2"></i> Student Submissions</h5>
        
        <!-- Exam Filter -->
        <div>
            <form method="GET" class="d-flex">
                <select name="exam_id" class="form-select me-2" onchange="this.form.submit()">
                    <option value="">All Exams</option>
                    <?php foreach ($exams as $exam): ?>
                    <option value="<?php echo $exam['id']; ?>" 
                            <?php echo $examFilter == $exam['id'] ? 'selected' : ''; ?>>
                        <?php echo sanitize($exam['title']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
                <?php if ($examFilter): ?>
                <a href="submissions.php" class="btn btn-outline-secondary">Clear Filter</a>
                <?php endif; ?>
            </form>
        </div>
    </div>
    
    <div class="card-body">
        <!-- Statistics -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card border-primary">
                    <div class="card-body text-center">
                        <h3 class="text-primary"><?php echo $totalSubmissions; ?></h3>
                        <p class="text-muted mb-0">Total Submissions</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-success">
                    <div class="card-body text-center">
                        <h3 class="text-success"><?php echo $gradedCount; ?></h3>
                        <p class="text-muted mb-0">Graded</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-warning">
                    <div class="card-body text-center">
                        <h3 class="text-warning"><?php echo $ungradedCount; ?></h3>
                        <p class="text-muted mb-0">Pending Grading</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-info">
                    <div class="card-body text-center">
                        <h3 class="text-info"><?php echo count($exams); ?></h3>
                        <p class="text-muted mb-0">Total Exams</p>
                    </div>
                </div>
            </div>
        </div>
        
        <?php if ($totalSubmissions > 0): ?>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Exam</th>
                        <th>Question</th>
                        <th>Answer</th>
                        <th>Type</th>
                        <th>Score</th>
                        <th>Submitted</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($submissions as $sub): 
                        $scorePercent = $sub['points'] > 0 ? ($sub['score'] ?? 0) / $sub['points'] * 100 : 0;
                        $scoreClass = $sub['score'] === null ? 'warning' : ($scorePercent >= 80 ? 'success' : ($scorePercent >= 50 ? 'warning' : 'danger'));
                    ?>
                    <tr>
                        <td>
                            <strong><?php echo sanitize($sub['student_name']); ?></strong><br>
                            <small class="text-muted">@<?php echo sanitize($sub['student_username']); ?></small>
                        </td>
                        <td>
                            <a href="questions.php?exam_id=<?php echo $sub['exam_id']; ?>" 
                               class="text-decoration-none">
                                <?php echo sanitize($sub['exam_title']); ?>
                            </a>
                        </td>
                        <td>
                            <small><?php echo sanitize(substr($sub['question_text'], 0, 50)); ?>...</small>
                        </td>
                        <td>
                            <small><?php echo sanitize(substr($sub['answer_text'], 0, 50)); ?>...</small>
                        </td>
                        <td>
                            <?php 
                            $typeBadge = match($sub['question_type']) {
                                'true_false' => 'primary',
                                'fill_blank' => 'success',
                                'short_answer' => 'info',
                                default => 'secondary'
                            };
                            ?>
                            <span class="badge bg-<?php echo $typeBadge; ?>">
                                <?php echo ucfirst(str_replace('_', ' ', $sub['question_type'])); ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($sub['score'] === null): ?>
                                <span class="badge bg-warning">Pending</span>
                            <?php else: ?>
                                <span class="badge bg-<?php echo $scoreClass; ?>">
                                    <?php echo $sub['score']; ?>/<?php echo $sub['points']; ?>
                                </span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <small class="text-muted">
                                <?php echo formatDate($sub['submitted_at'], 'M d, H:i'); ?>
                            </small>
                        </td>
                        <td>
                            <button type="button" class="btn btn-sm btn-outline-primary" 
                                    data-bs-toggle="modal" data-bs-target="#gradeModal<?php echo $sub['answer_id']; ?>">
                                <i class="fas fa-edit"></i>
                            </button>
                            
                            <!-- Grade Modal -->
                            <div class="modal fade" id="gradeModal<?php echo $sub['answer_id']; ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Grade Submission</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p><strong>Student:</strong> <?php echo sanitize($sub['student_name']); ?></p>
                                            <p><strong>Exam:</strong> <?php echo sanitize($sub['exam_title']); ?></p>
                                            <hr>
                                            <p><strong>Question:</strong></p>
                                            <p><?php echo nl2br(sanitize($sub['question_text'])); ?></p>
                                            <p><strong>Student's Answer:</strong></p>
                                            <div class="alert alert-light">
                                                <?php echo nl2br(sanitize($sub['answer_text'])); ?>
                                            </div>
                                            
                                            <?php if ($sub['question_type'] == 'true_false'): ?>
                                            <p><strong>Correct Answer:</strong> 
                                                <?php 
                                                $stmt = $db->query("SELECT correct_answer FROM questions WHERE id = (SELECT question_id FROM answers WHERE id = :answer_id)");
                                                $correct = $db->fetch($stmt, ['answer_id' => $sub['answer_id']]);
                                                echo $correct['correct_answer'] ?? 'Not set';
                                                ?>
                                            </p>
                                            <?php endif; ?>
                                            
                                            <form method="POST" action="grade-submission.php">
                                                <input type="hidden" name="answer_id" value="<?php echo $sub['answer_id']; ?>">
                                                <div class="mb-3">
                                                    <label class="form-label">Score (Max: <?php echo $sub['points']; ?> points)</label>
                                                    <input type="number" name="score" class="form-control" 
                                                           min="0" max="<?php echo $sub['points']; ?>" 
                                                           step="0.5" value="<?php echo $sub['score'] ?? ''; ?>"
                                                           placeholder="Enter score">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Feedback (Optional)</label>
                                                    <textarea name="feedback" class="form-control" rows="3" 
                                                              placeholder="Enter feedback for student"></textarea>
                                                </div>
                                                <div class="text-end">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                    <button type="submit" class="btn btn-teacher">Save Grade</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <?php else: ?>
        <div class="text-center py-5">
            <i class="fas fa-clipboard-check fa-4x text-muted mb-4"></i>
            <h4 class="text-muted">No Submissions Yet</h4>
            <p class="text-muted mb-4">Student submissions will appear here once they take your exams</p>
            <a href="exams.php" class="btn btn-teacher">
                <i class="fas fa-file-alt me-2"></i> View Your Exams
            </a>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php
$content = ob_get_clean();
include 'template.php';
?>