<?php
require_once '../includes/header.php';
$auth->requireRole('teacher');

// Check if exam ID is provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: exams.php');
    exit();
}

$examId = $_GET['id'];
$db = new Database();
$userId = $auth->getUserId();

// Get exam data and verify ownership
$stmt = $db->query("SELECT * FROM exams WHERE id = :id AND teacher_id = :teacher_id");
$exam = $db->fetch($stmt, ['id' => $examId, 'teacher_id' => $userId]);

if (!$exam) {
    header('Location: exams.php');
    exit();
}

$error = '';
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_exam'])) {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $start_time = $_POST['start_time'];
    $end_time = $_POST['end_time'];
    
    // Validation
    if (empty($title) || empty($start_time) || empty($end_time)) {
        $error = 'Title, start time and end time are required!';
    } elseif (strtotime($start_time) >= strtotime($end_time)) {
        $error = 'End time must be after start time!';
    } else {
        try {
            $stmt = $db->query("UPDATE exams SET title = :title, description = :description, 
                              start_time = :start_time, end_time = :end_time 
                              WHERE id = :id AND teacher_id = :teacher_id");
            
            $result = $db->execute($stmt, [
                'title' => $title,
                'description' => $description,
                'start_time' => $start_time,
                'end_time' => $end_time,
                'id' => $examId,
                'teacher_id' => $userId
            ]);
            
            if ($result) {
                $success = "Exam updated successfully!";
                // Refresh exam data
                $stmt = $db->query("SELECT * FROM exams WHERE id = :id");
                $exam = $db->fetch($stmt, ['id' => $examId]);
            }
        } catch (Exception $e) {
            $error = "Error updating exam: " . $e->getMessage();
        }
    }
}

$pageTitle = "Edit Exam";
ob_start();
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-edit me-2"></i> Edit Exam: <?php echo sanitize($exam['title']); ?></h5>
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
                        <label for="title" class="form-label">Exam Title *</label>
                        <input type="text" class="form-control" id="title" name="title" 
                               required value="<?php echo sanitize($exam['title']); ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" 
                                  rows="3"><?php echo sanitize($exam['description'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="start_time" class="form-label">Start Date & Time *</label>
                            <input type="datetime-local" class="form-control" id="start_time" 
                                   name="start_time" required
                                   value="<?php echo date('Y-m-d\TH:i', strtotime($exam['start_time'])); ?>">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="end_time" class="form-label">End Date & Time *</label>
                            <input type="datetime-local" class="form-control" id="end_time" 
                                   name="end_time" required
                                   value="<?php echo date('Y-m-d\TH:i', strtotime($exam['end_time'])); ?>">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Created</label>
                        <input type="text" class="form-control" 
                               value="<?php echo formatDate($exam['created_at'], 'F j, Y, g:i a'); ?>" 
                               readonly>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <div>
                            <a href="exams.php" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-2"></i> Back to Exams
                            </a>
                            <a href="questions.php?exam_id=<?php echo $examId; ?>" class="btn btn-outline-primary ms-2">
                                <i class="fas fa-question-circle me-2"></i> Manage Questions
                            </a>
                        </div>
                        <button type="submit" name="update_exam" class="btn btn-teacher">
                            <i class="fas fa-save me-2"></i> Update Exam
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Ensure end time is after start time
    document.getElementById('start_time').addEventListener('change', function() {
        const endTime = document.getElementById('end_time');
        if (endTime.value && endTime.value <= this.value) {
            endTime.value = this.value;
        }
        endTime.min = this.value;
    });
});
</script>

<?php
$content = ob_get_clean();
include 'template.php';
?>