<?php
require_once '../includes/header.php';
$auth->requireRole('teacher');

$pageTitle = "Teacher Settings";
ob_start();
?>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-cog me-2"></i> Teacher Settings</h5>
    </div>
    <div class="card-body">
        <div class="text-center py-5">
            <i class="fas fa-cog fa-4x text-muted mb-4"></i>
            <h4 class="text-muted">Teacher Settings</h4>
            <p class="text-muted">This feature will be available in the next update.</p>
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i>
                <strong>Planned features:</strong> Profile settings, notification preferences, grading defaults.
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
include 'template.php';
?>