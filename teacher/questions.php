<?php
require_once '../includes/header.php';
$auth->requireRole('teacher');

// Check if exam ID is provided
if (!isset($_GET['exam_id']) || !is_numeric($_GET['exam_id'])) {
    header('Location: exams.php');
    exit();
}

$examId = $_GET['exam_id'];
$db = new Database();
$userId = $auth->getUserId();

// Verify exam ownership
$stmt = $db->query("SELECT * FROM exams WHERE id = :id AND teacher_id = :teacher_id");
$exam = $db->fetch($stmt, ['id' => $examId, 'teacher_id' => $userId]);

if (!$exam) {
    header('Location: exams.php');
    exit();
}

// Handle question deletion
if (isset($_GET['delete_question']) && is_numeric($_GET['delete_question'])) {
    $questionId = $_GET['delete_question'];
    
    // Verify question belongs to this exam
    $stmt = $db->query("SELECT id FROM questions WHERE id = :id AND exam_id = :exam_id");
    $question = $db->fetch($stmt, ['id' => $questionId, 'exam_id' => $examId]);
    
    if ($question) {
        $stmt = $db->query("DELETE FROM questions WHERE id = :id");
        if ($db->execute($stmt, ['id' => $questionId])) {
            $success = "Question deleted successfully!";
        } else {
            $error = "Failed to delete question!";
        }
    } else {
        $error = "Question not found!";
    }
}

// Get all questions for this exam
$stmt = $db->query("SELECT * FROM questions WHERE exam_id = :exam_id ORDER BY id ASC");
$questions = $db->fetchAll($stmt, ['exam_id' => $examId]);

// Count questions by type
$questionCount = count($questions);

$pageTitle = "Manage Questions: " . sanitize($exam['title']);
ob_start();
?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <h5 class="mb-0"><i class="fas fa-question-circle me-2"></i> 
                Questions for: <?php echo sanitize($exam['title']); ?>
            </h5>
            <small class="text-muted">
                <?php echo $questionCount; ?> question(s) | 
                Exam: <?php echo formatDate($exam['start_time'], 'M d, Y H:i'); ?> - 
                <?php echo formatDate($exam['end_time'], 'M d, Y H:i'); ?>
            </small>
        </div>
        <div>
            <a href="exams.php" class="btn btn-outline-secondary btn-sm me-2">
                <i class="fas fa-arrow-left me-1"></i> Back to Exams
            </a>
            <a href="add-question.php?exam_id=<?php echo $examId; ?>" class="btn btn-teacher btn-sm">
                <i class="fas fa-plus-circle me-1"></i> Add Question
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
        <?php if ($questionCount > 0): ?>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th style="width: 5%">#</th>
                        <th style="width: 45%">Question</th>
                        <th style="width: 15%">Type</th>
                        <th style="width: 10%">Points</th>
                        <th style="width: 15%">Correct Answer</th>
                        <th style="width: 10%">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($questions as $index => $question): 
                        $questionNumber = $index + 1;
                        $typeDisplay = match($question['question_type']) {
                            'true_false' => 'True/False',
                            'fill_blank' => 'Fill in Blank',
                            'short_answer' => 'Short Answer',
                            default => ucfirst(str_replace('_', ' ', $question['question_type']))
                        };
                        
                        $typeBadge = match($question['question_type']) {
                            'true_false' => 'primary',
                            'fill_blank' => 'success',
                            'short_answer' => 'info',
                            default => 'secondary'
                        };
                    ?>
                    <tr>
                        <td><strong><?php echo $questionNumber; ?></strong></td>
                        <td>
                            <div class="question-text">
                                <?php echo nl2br(sanitize($question['question_text'])); ?>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-<?php echo $typeBadge; ?>"><?php echo $typeDisplay; ?></span>
                        </td>
                        <td>
                            <span class="badge bg-warning"><?php echo $question['points'] ?? 1; ?> pt</span>
                        </td>
                        <td>
                            <?php if ($question['correct_answer']): ?>
                                <small class="text-success"><?php echo sanitize(substr($question['correct_answer'], 0, 30)); ?><?php echo strlen($question['correct_answer']) > 30 ? '...' : ''; ?></small>
                            <?php else: ?>
                                <small class="text-muted">Not set</small>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="edit-question.php?id=<?php echo $question['id']; ?>&exam_id=<?php echo $examId; ?>" 
                                   class="btn btn-outline-primary" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="questions.php?exam_id=<?php echo $examId; ?>&delete_question=<?php echo $question['id']; ?>" 
                                   class="btn btn-outline-danger" 
                                   onclick="return confirm('Delete this question?')"
                                   title="Delete">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Question Statistics -->
        <div class="row mt-4">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body text-center">
                        <h6>Total Questions</h6>
                        <h3 class="text-primary"><?php echo $questionCount; ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body text-center">
                        <h6>Total Points</h6>
                        <h3 class="text-success">
                            <?php 
                            $totalPoints = 0;
                            foreach ($questions as $q) {
                                $totalPoints += $q['points'] ?? 1;
                            }
                            echo $totalPoints;
                            ?>
                        </h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body text-center">
                        <h6>Exam Status</h6>
                        <h3>
                            <?php 
                            $now = date('Y-m-d H:i:s');
                            $status = '';
                            $color = '';
                            
                            if ($now < $exam['start_time']) {
                                $status = 'Upcoming';
                                $color = 'warning';
                            } elseif ($now > $exam['end_time']) {
                                $status = 'Ended';
                                $color = 'secondary';
                            } else {
                                $status = 'Active';
                                $color = 'success';
                            }
                            ?>
                            <span class="text-<?php echo $color; ?>"><?php echo $status; ?></span>
                        </h3>
                    </div>
                </div>
            </div>
        </div>
        
        <?php else: ?>
        <div class="text-center py-5">
            <i class="fas fa-question-circle fa-4x text-muted mb-4"></i>
            <h4 class="text-muted">No Questions Added Yet</h4>
            <p class="text-muted mb-4">Add questions to your exam to make it ready for students</p>
            <a href="add-question.php?exam_id=<?php echo $examId; ?>" class="btn btn-teacher btn-lg">
                <i class="fas fa-plus-circle me-2"></i> Add First Question
            </a>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php
$content = ob_get_clean();
include 'template.php';
?>