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

$error = '';
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_question'])) {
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
            $stmt = $db->query("INSERT INTO questions (exam_id, question_text, question_type, points, correct_answer) 
                              VALUES (:exam_id, :question_text, :question_type, :points, :correct_answer)");
            
            $result = $db->execute($stmt, [
                'exam_id' => $examId,
                'question_text' => $question_text,
                'question_type' => $question_type,
                'points' => $points,
                'correct_answer' => $correct_answer
            ]);
            
            if ($result) {
                $success = "Question added successfully!";
                
                // Clear form if not staying
                if (!isset($_POST['add_another'])) {
                    $_POST = [];
                }
            }
        } catch (Exception $e) {
            $error = "Error adding question: " . $e->getMessage();
        }
    }
}

$pageTitle = "Add Question";
ob_start();
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-plus-circle me-2"></i> 
                    Add Question to: <?php echo sanitize($exam['title']); ?>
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
                    <div class="mt-2">
                        <a href="questions.php?exam_id=<?php echo $examId; ?>" class="btn btn-sm btn-outline-primary me-2">
                            View All Questions
                        </a>
                        <a href="add-question.php?exam_id=<?php echo $examId; ?>" class="btn btn-sm btn-teacher">
                            Add Another Question
                        </a>
                    </div>
                </div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="mb-3">
                        <label for="question_type" class="form-label">Question Type *</label>
                        <select class="form-select" id="question_type" name="question_type" required 
                                onchange="toggleAnswerField()">
                            <option value="">Select Type</option>
                            <option value="true_false" <?php echo ($_POST['question_type'] ?? '') == 'true_false' ? 'selected' : ''; ?>>True/False</option>
                            <option value="fill_blank" <?php echo ($_POST['question_type'] ?? '') == 'fill_blank' ? 'selected' : ''; ?>>Fill in the Blank</option>
                            <option value="short_answer" <?php echo ($_POST['question_type'] ?? '') == 'short_answer' ? 'selected' : ''; ?>>Short Answer</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="question_text" class="form-label">Question Text *</label>
                        <textarea class="form-control" id="question_text" name="question_text" 
                                  rows="4" required placeholder="Enter your question"><?php echo $_POST['question_text'] ?? ''; ?></textarea>
                        <div class="form-text">
                            For fill-in-the-blank questions, use underscores ___ for blanks
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="points" class="form-label">Points *</label>
                            <input type="number" class="form-control" id="points" name="points" 
                                   min="1" max="100" value="<?php echo $_POST['points'] ?? 1; ?>" required>
                            <div class="form-text">Score for this question</div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="correct_answer" class="form-label" id="correct_answer_label">
                                Correct Answer
                            </label>
                            <input type="text" class="form-control" id="correct_answer" 
                                   name="correct_answer" 
                                   value="<?php echo $_POST['correct_answer'] ?? ''; ?>"
                                   placeholder="Enter correct answer">
                            <div class="form-text" id="answer_help">
                                Optional: For auto-grading
                            </div>
                        </div>
                    </div>
                    
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Note:</strong> For True/False questions, enter "true" or "false" as correct answer.
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <div>
                            <a href="questions.php?exam_id=<?php echo $examId; ?>" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-2"></i> Back to Questions
                            </a>
                            <a href="exams.php" class="btn btn-outline-secondary ms-2">
                                <i class="fas fa-list me-2"></i> All Exams
                            </a>
                        </div>
                        <div>
                            <button type="submit" name="add_question" class="btn btn-teacher me-2">
                                <i class="fas fa-save me-2"></i> Save Question
                            </button>
                            <button type="submit" name="add_another" class="btn btn-outline-teacher">
                                <i class="fas fa-plus me-2"></i> Save & Add Another
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function toggleAnswerField() {
    const type = document.getElementById('question_type').value;
    const label = document.getElementById('correct_answer_label');
    const help = document.getElementById('answer_help');
    
    switch(type) {
        case 'true_false':
            label.innerHTML = 'Correct Answer *';
            help.innerHTML = 'Enter "true" or "false" (lowercase)';
            break;
        case 'fill_blank':
            label.innerHTML = 'Correct Answer *';
            help.innerHTML = 'Enter the correct word/phrase for the blank';
            break;
        case 'short_answer':
            label.innerHTML = 'Model Answer (Optional)';
            help.innerHTML = 'Optional: For reference grading';
            break;
        default:
            label.innerHTML = 'Correct Answer';
            help.innerHTML = 'Optional: For auto-grading';
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    toggleAnswerField();
});
</script>

<?php
$content = ob_get_clean();
include 'template.php';
?>