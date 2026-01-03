<?php
require_once '../includes/header.php';
$auth->requireRole('teacher');

// Check if question ID is provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: exams.php');
    exit();
}

$questionId = $_GET['id'];
$db = new Database();
$userId = $auth->getUserId();

// Get question data and verify ownership through exam
$stmt = $db->query("SELECT q.*, e.teacher_id, e.title as exam_title 
                   FROM questions q 
                   JOIN exams e ON q.exam_id = e.id 
                   WHERE q.id = :id AND e.teacher_id = :teacher_id");
$question = $db->fetch($stmt, ['id' => $questionId, 'teacher_id' => $userId]);

if (!$question) {
    header('Location: exams.php');
    exit();
}

$examId = $question['exam_id'];
$error = '';
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_question'])) {
    $question_text = trim($_POST['question_text']);
    $question_type = $_POST['question_type'];
    $points = (int)$_POST['points'];
    $correct_answer = trim($_POST['correct_answer'] ?? '');
    
    // Validation
    if (empty($question_text)) {
        $error = 'Question text is required!';
    } elseif ($points < 1) {
        $error = 'Points must be at least 1!';
    } else {
        try {
            $stmt = $db->query("UPDATE questions SET 
                              question_text = :question_text, 
                              question_type = :question_type, 
                              points = :points, 
                              correct_answer = :correct_answer 
                              WHERE id = :id");
            
            $result = $db->execute($stmt, [
                'question_text' => $question_text,
                'question_type' => $question_type,
                'points' => $points,
                'correct_answer' => $correct_answer,
                'id' => $questionId
            ]);
            
            if ($result) {
                $success = "Question updated successfully!";
                // Refresh question data
                $stmt = $db->query("SELECT * FROM questions WHERE id = :id");
                $question = $db->fetch($stmt, ['id' => $questionId]);
            }
        } catch (Exception $e) {
            $error = "Error updating question: " . $e->getMessage();
        }
    }
}

$pageTitle = "Edit Question";
ob_start();
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-edit me-2"></i> 
                    Edit Question (Exam: <?php echo sanitize($question['exam_title']); ?>)
                </h5>
            </div>
            <div class="card-body">
                <?php if ($error): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle me-2"></i><?php echo $error; ?>
                </div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle me-2"></i><?php echo $success; ?>
                </div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="mb-3">
                        <label for="question_type" class="form-label">Question Type</label>
                        <select class="form-select" id="question_type" name="question_type" required>
                            <option value="true_false" <?php echo $question['question_type'] == 'true_false' ? 'selected' : ''; ?>>True/False</option>
                            <option value="fill_blank" <?php echo $question['question_type'] == 'fill_blank' ? 'selected' : ''; ?>>Fill in the Blank</option>
                            <option value="short_answer" <?php echo $question['question_type'] == 'short_answer' ? 'selected' : ''; ?>>Short Answer</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="question_text" class="form-label">Question Text *</label>
                        <textarea class="form-control" id="question_text" name="question_text" 
                                  rows="4" required><?php echo sanitize($question['question_text']); ?></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="points" class="form-label">Points *</label>
                            <input type="number" class="form-control" id="points" name="points" 
                                   min="1" max="100" value="<?php echo $question['points'] ?? 1; ?>" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="correct_answer" class="form-label">Correct Answer</label>
                            <input type="text" class="form-control" id="correct_answer" 
                                   name="correct_answer" 
                                   value="<?php echo sanitize($question['correct_answer'] ?? ''); ?>">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Question Info</label>
                        <div class="form-control bg-light">
                            <small>
                                Created: <?php echo formatDate($question['created_at']); ?> | 
                                Exam ID: <?php echo $examId; ?> | 
                                Question ID: <?php echo $questionId; ?>
                            </small>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <div>
                            <a href="questions.php?exam_id=<?php echo $examId; ?>" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-2"></i> Back to Questions
                            </a>
                        </div>
                        <div>
                            <button type="submit" name="update_question" class="btn btn-teacher">
                                <i class="fas fa-save me-2"></i> Update Question
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
include 'template.php';
?>