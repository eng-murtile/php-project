<?php
require_once '../includes/header.php';
$auth->requireRole('teacher');

$db = new Database();
$userId = $auth->getUserId();

$error = '';
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_exam'])) {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $start_time = $_POST['start_time'];
    $end_time = $_POST['end_time'];
    
    // Validation
    if (empty($title) || empty($start_time) || empty($end_time)) {
        $error = 'Title, start time and end time are required!';
    } elseif (strtotime($start_time) >= strtotime($end_time)) {
        $error = 'End time must be after start time!';
    } elseif (strtotime($start_time) < time()) {
        $error = 'Start time cannot be in the past!';
    } else {
        try {
            $stmt = $db->query("INSERT INTO exams (title, description, teacher_id, start_time, end_time) 
                              VALUES (:title, :description, :teacher_id, :start_time, :end_time)");
            
            $result = $db->execute($stmt, [
                'title' => $title,
                'description' => $description,
                'teacher_id' => $userId,
                'start_time' => $start_time,
                'end_time' => $end_time
            ]);
            
            if ($result) {
                $examId = $db->lastInsertId();
                $success = "Exam created successfully! <a href='questions.php?exam_id=$examId' class='alert-link'>Add questions now</a>";
            }
        } catch (Exception $e) {
            $error = "Error creating exam: " . $e->getMessage();
        }
    }
}

$pageTitle = "Create New Exam";
ob_start();
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-plus-circle me-2"></i> Create New Exam</h5>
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
                               required placeholder="Enter exam title"
                               value="<?php echo $_POST['title'] ?? ''; ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" 
                                  rows="3" placeholder="Enter exam description"><?php echo $_POST['description'] ?? ''; ?></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="start_time" class="form-label">Start Date & Time *</label>
                            <input type="datetime-local" class="form-control" id="start_time" 
                                   name="start_time" required
                                   value="<?php echo $_POST['start_time'] ?? date('Y-m-d\TH:i'); ?>">
                            <div class="form-text">Exam will be available from this time</div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="end_time" class="form-label">End Date & Time *</label>
                            <input type="datetime-local" class="form-control" id="end_time" 
                                   name="end_time" required
                                   value="<?php echo $_POST['end_time'] ?? date('Y-m-d\TH:i', strtotime('+2 hours')); ?>">
                            <div class="form-text">Exam will close at this time</div>
                        </div>
                    </div>
                    
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Note:</strong> You can add questions to the exam after creating it.
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="exams.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i> Back to Exams
                        </a>
                        <button type="submit" name="create_exam" class="btn btn-teacher">
                            <i class="fas fa-save me-2"></i> Create Exam
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Set min datetime to current time
document.addEventListener('DOMContentLoaded', function() {
    const now = new Date();
    const timezoneOffset = now.getTimezoneOffset() * 60000; // Offset in milliseconds
    const localISOTime = new Date(now - timezoneOffset).toISOString().slice(0, 16);
    
    document.getElementById('start_time').min = localISOTime;
    document.getElementById('start_time').addEventListener('change', function() {
        document.getElementById('end_time').min = this.value;
    });
});
</script>

<?php
$content = ob_get_clean();
include 'template.php';
?>